<?php

namespace App\Http\Controllers\Keuangan;

use App\Actions\Keuangan\BuatTagihanMassal;
use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Keuangan\BuatTagihanMassalRequest;
use App\Models\JenisTagihan;
use App\Models\Pembayaran;
use App\Models\PengaturanKeuangan;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TagihanController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->string('q')->trim()->limit(100, '')->value();
        $jenisTagihanId = $request->query('jenis_tagihan_id');
        $tahunAjaranId = $request->query('tahun_ajaran_id');
        $rombelId = $request->query('rombel_id');
        $status = trim((string) $request->query('status', $request->query('status_verifikasi', '')));

        $daftarTagihan = Tagihan::query()
            ->with([
                'siswa.rombel',
                'jenisTagihan',
                'tahunAjaran',
                'pembayaranTerakhir',
            ])
            ->when(is_numeric($jenisTagihanId) && (int) $jenisTagihanId > 0, fn ($q) => $q->where('jenis_tagihan_id', (int) $jenisTagihanId))
            ->when(is_numeric($tahunAjaranId) && (int) $tahunAjaranId > 0, fn ($q) => $q->where('tahun_ajaran_id', (int) $tahunAjaranId))
            ->when(is_numeric($rombelId) && (int) $rombelId > 0, function ($q) use ($rombelId): void {
                $q->whereHas('siswa.rombel', fn ($sub) => $sub->whereKey((int) $rombelId)
                    ->whereColumn('rombel.tahun_ajaran_id', 'tagihan.tahun_ajaran_id'));
            })
            ->when($status !== '', function ($q) use ($status): void {
                if ($status === 'belum_bayar') {
                    $q->whereDoesntHave('pembayaranTerakhir');
                } elseif (in_array($status, [StatusVerifikasi::Menunggu->value, StatusVerifikasi::Disetujui->value, StatusVerifikasi::Ditolak->value], true)) {
                    $q->whereHas('pembayaranTerakhir', fn ($sub) => $sub->where('status_verifikasi', $status));
                }
            })
            ->when($cari !== '', function ($q) use ($cari): void {
                $q->whereHas('siswa', function ($sub) use ($cari): void {
                    $sub->whereLike('nama_lengkap', '%'.$cari.'%')
                        ->orWhereLike('nisn', '%'.$cari.'%');
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $statistik = [
            'semua_pengajuan' => Pembayaran::query()->count(),
            'menunggu' => Pembayaran::query()->where('status_verifikasi', StatusVerifikasi::Menunggu->value)->count(),
            'disetujui' => Pembayaran::query()->where('status_verifikasi', StatusVerifikasi::Disetujui->value)->count(),
        ];

        $pengaturanKeuangan = PengaturanKeuangan::query()->with('qris')->first();
        $berkasQris = $pengaturanKeuangan?->qris;
        $qrisTersedia = $berkasQris !== null
            && Storage::disk($berkasQris->disk ?: 'local')->exists($berkasQris->path);
        $metodeTunaiId = Referensi::query()->kelompok('metode_pembayaran')->where('kode', 'tunai')->value('id');
        $metodeQrisId = Referensi::query()->kelompok('metode_pembayaran')->where('kode', 'qris')->value('id');

        return view('keuangan.pembayaran-siswa', [
            'daftarTagihan' => $daftarTagihan,
            'daftarJenisTagihan' => JenisTagihan::query()->where('aktif', true)->orderBy('nama')->get(),
            'daftarTahunAjaran' => TahunAjaran::query()->orderByDesc('aktif')->orderByDesc('kode')->get(),
            'daftarRombel' => Rombel::query()->with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get(),
            'statistik' => $statistik,
            'metodeTunaiId' => $metodeTunaiId,
            'metodeQrisId' => $metodeQrisId,
            'qrisTersedia' => $qrisTersedia,
            'urlQris' => $qrisTersedia ? route('keuangan.pembayaran.qris') : null,
            'filter' => [
                'q' => $cari,
                'jenis_tagihan_id' => is_numeric($jenisTagihanId) ? (int) $jenisTagihanId : null,
                'tahun_ajaran_id' => is_numeric($tahunAjaranId) ? (int) $tahunAjaranId : null,
                'rombel_id' => is_numeric($rombelId) ? (int) $rombelId : null,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        return view('keuangan.tambah-tagihan', [
            'daftarJenisTagihan' => JenisTagihan::query()->where('aktif', true)->orderBy('nama')->get(),
            'daftarTahunAjaran' => TahunAjaran::query()->orderByDesc('aktif')->orderByDesc('kode')->get(),
            'daftarRombel' => Rombel::query()->with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get(),
            'daftarSiswa' => Siswa::query()->with('keanggotaanRombel.rombel')->orderBy('nama_lengkap')->get(),
        ]);
    }

    public function buatMassal(
        BuatTagihanMassalRequest $request,
        BuatTagihanMassal $buatTagihanMassal,
    ): RedirectResponse {
        $validated = $request->validated();

        /** @var JenisTagihan $jenisTagihan */
        $jenisTagihan = JenisTagihan::query()->findOrFail((int) $validated['jenis_tagihan_id']);

        /** @var TahunAjaran $tahunAjaran */
        $tahunAjaran = TahunAjaran::query()->findOrFail((int) $validated['tahun_ajaran_id']);

        $siswaIds = $validated['siswa_ids'] ?? [];
        if ($siswaIds === [] && isset($validated['rombel_id']) && is_numeric($validated['rombel_id'])) {
            $siswaIds = Siswa::query()
                ->whereHas('keanggotaanRombel', fn ($q) => $q->where('rombel_id', (int) $validated['rombel_id']))
                ->pluck('id')
                ->all();
        }

        $hasil = $buatTagihanMassal->handle(
            jenisTagihan: $jenisTagihan,
            tahunAjaran: $tahunAjaran,
            siswaIds: $siswaIds,
            nominal: (float) $validated['nominal'],
            jatuhTempo: (string) $validated['jatuh_tempo'],
            periodeBulan: $validated['periode_bulan'] ?? null,
        );

        return redirect()
            ->route('keuangan.tagihan.index')
            ->with([
                'status' => "Tagihan berhasil dibuat untuk {$hasil['dibuat']} siswa ({$hasil['dilewati']} dilewati).",
                'status_title' => $hasil['dibuat'] > 0 ? 'Tagihan berhasil dibuat.' : 'Pembuatan tagihan selesai.',
                'status_detail' => "{$hasil['dibuat']} tagihan baru dan {$hasil['dilewati']} dilewati.",
            ]);
    }
}
