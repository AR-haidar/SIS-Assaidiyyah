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
use App\Services\NotifikasiWhatsAppService;
use App\Support\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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

        return view('keuangan.pembayaran-siswa', [
            'daftarTagihan' => $daftarTagihan,
            'daftarJenisTagihan' => JenisTagihan::query()->where('aktif', true)->orderBy('nama')->get(),
            'daftarTahunAjaran' => TahunAjaran::query()->orderByDesc('aktif')->orderByDesc('kode')->get(),
            'daftarRombel' => Rombel::query()->with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get(),
            'statistik' => $statistik,
            'filter' => [
                'q' => $cari,
                'jenis_tagihan_id' => is_numeric($jenisTagihanId) ? (int) $jenisTagihanId : null,
                'tahun_ajaran_id' => is_numeric($tahunAjaranId) ? (int) $tahunAjaranId : null,
                'rombel_id' => is_numeric($rombelId) ? (int) $rombelId : null,
                'status' => $status,
            ],
        ]);
    }

    public function metodePembayaran(Request $request, Tagihan $tagihan, string $metode): View|RedirectResponse
    {
        $tagihan->load(['siswa', 'jenisTagihan', 'tahunAjaran', 'pembayaranTerakhir']);
        $status = $tagihan->pembayaranTerakhir?->status_verifikasi?->value;
        if (in_array($status, [StatusVerifikasi::Menunggu->value, StatusVerifikasi::Disetujui->value], true)) {
            return redirect()
                ->route('keuangan.pembayaran.index', $request->only(['q', 'jenis_tagihan_id', 'tahun_ajaran_id', 'rombel_id', 'status', 'page']))
                ->with('status', 'Tagihan ini sudah memiliki pembayaran yang sedang diproses atau sudah lunas.');
        }

        $pengaturan = PengaturanKeuangan::query()->with('qris')->first();
        $berkasQris = $pengaturan?->qris;
        $qrisTersedia = $berkasQris !== null && $berkasQris->tersediaDiPenyimpanan();
        if ($metode === 'qris' && ! $qrisTersedia) {
            return redirect()->route('keuangan.pembayaran.pengaturan')
                ->with('status', 'Atur QRIS terlebih dahulu sebelum menerima pembayaran QRIS.');
        }

        if ($metode === 'qris') {
            Referensi::pastikanMetodeQris();
        }

        $metodeId = Referensi::query()->kelompok('metode_pembayaran')->where('kode', $metode)->value('id');
        abort_unless($metodeId, 404);

        return view('keuangan.pembayaran-metode', [
            'tagihan' => $tagihan,
            'metode' => $metode,
            'metodeId' => $metodeId,
            'urlQris' => $qrisTersedia ? route('keuangan.pembayaran.qris') : null,
            'parameterDaftar' => $request->only(['q', 'jenis_tagihan_id', 'tahun_ajaran_id', 'rombel_id', 'status', 'page']),
        ]);
    }

    public function pilihMetodePembayaran(Request $request, Tagihan $tagihan): View|RedirectResponse
    {
        $tagihan->load(['siswa.rombel', 'jenisTagihan', 'tahunAjaran', 'pembayaranTerakhir']);
        $status = $tagihan->pembayaranTerakhir?->status_verifikasi?->value;
        if (in_array($status, [StatusVerifikasi::Menunggu->value, StatusVerifikasi::Disetujui->value], true)) {
            return redirect()
                ->route('keuangan.pembayaran.index', $request->only(['q', 'jenis_tagihan_id', 'tahun_ajaran_id', 'rombel_id', 'status', 'page']))
                ->with('status', 'Tagihan ini sudah memiliki pembayaran yang sedang diproses atau sudah lunas.');
        }

        $pengaturan = PengaturanKeuangan::query()->with('qris')->first();
        $berkasQris = $pengaturan?->qris;
        $qrisAdaBerkas = $berkasQris !== null && $berkasQris->tersediaDiPenyimpanan();
        if ($qrisAdaBerkas) {
            Referensi::pastikanMetodeQris();
        }
        $qrisTersedia = $qrisAdaBerkas
            && Referensi::query()->kelompok('metode_pembayaran')->where('kode', 'qris')->exists();
        $rombel = $tagihan->siswa?->rombel->firstWhere('tahun_ajaran_id', $tagihan->tahun_ajaran_id);

        return view('keuangan.pilih-metode-pembayaran', [
            'tagihan' => $tagihan,
            'qrisTersedia' => $qrisTersedia,
            'rombel' => $rombel,
            'parameterDaftar' => $request->only(['q', 'jenis_tagihan_id', 'tahun_ajaran_id', 'rombel_id', 'status', 'page']),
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

        $catatanWa = '';
        if ($hasil['dibuat'] > 0 && ! empty($hasil['tagihan'])) {
            try {
                $wa = app(NotifikasiWhatsAppService::class)->kirimTagihanBaru($hasil['tagihan']);
                if ($wa['terkirim'] > 0) {
                    $mode = $wa['driver'] === 'log' ? ' (simulasi log)' : '';
                    $catatanWa = " Notifikasi WA{$mode} diteruskan ke {$wa['terkirim']} orang tua.";
                }
            } catch (\Throwable) {
                // Pastikan pembuatan tagihan tetap berhasil meski gateway WA bermasalah.
            }
        }

        return redirect()
            ->route('keuangan.tagihan.index')
            ->with([
                'status' => "Tagihan berhasil dibuat untuk {$hasil['dibuat']} siswa ({$hasil['dilewati']} dilewati).",
                'status_title' => $hasil['dibuat'] > 0 ? 'Tagihan berhasil dibuat.' : 'Pembuatan tagihan selesai.',
                'status_detail' => "{$hasil['dibuat']} tagihan baru dan {$hasil['dilewati']} dilewati.{$catatanWa}",
            ]);
    }

    public function update(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $terkunci = $tagihan->pembayaran()
            ->whereIn('status_verifikasi', [StatusVerifikasi::Menunggu->value, StatusVerifikasi::Disetujui->value])
            ->exists();

        if ($terkunci) {
            return back()->with('error', 'Tagihan yang sudah lunas atau sedang menunggu verifikasi tidak dapat diubah.');
        }

        $nominalInput = $request->input('nominal');
        if (is_string($nominalInput)) {
            $bersih = trim($nominalInput);
            if (preg_match('/^(?:Rp\.?\s*)?(\d{1,3}(?:\.\d{3})+)(?:,(\d{1,2}))?$/i', $bersih, $cocok) === 1) {
                $angka = str_replace('.', '', $cocok[1]);
                $request->merge(['nominal' => isset($cocok[2]) ? $angka.'.'.$cocok[2] : $angka]);
            } elseif (preg_match('/^Rp\.?\s*(\d+(?:[.,]\d{1,2})?)$/i', $bersih, $cocok) === 1) {
                $request->merge(['nominal' => str_replace(',', '.', $cocok[1])]);
            }
        }

        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:1', 'max:999999999999.99'],
            'jatuh_tempo' => ['required', 'date'],
        ], [], [
            'nominal' => 'nominal tagihan',
            'jatuh_tempo' => 'tanggal jatuh tempo',
        ]);

        $tagihan->update([
            'nominal' => round((float) $validated['nominal'], 2),
            'jatuh_tempo' => $validated['jatuh_tempo'],
        ]);

        LogAktivitas::catat(
            modul: 'keuangan',
            aksi: 'perbarui_tagihan',
            objek: $tagihan,
            ringkasan: 'Memperbarui nominal/jatuh tempo tagihan #'.$tagihan->getKey(),
        );

        return back()->with('status', 'Rincian tagihan berhasil diperbarui.');
    }

    public function destroy(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $terkunci = $tagihan->pembayaran()
            ->whereIn('status_verifikasi', [StatusVerifikasi::Menunggu->value, StatusVerifikasi::Disetujui->value])
            ->exists();

        if ($terkunci) {
            return back()->with('error', 'Tagihan yang sudah lunas atau sedang menunggu verifikasi tidak dapat dihapus.');
        }

        DB::transaction(function () use ($tagihan): void {
            $tagihan->pembayaran()->delete();
            $tagihan->delete();

            LogAktivitas::catat(
                modul: 'keuangan',
                aksi: 'hapus_tagihan',
                objek: $tagihan,
                ringkasan: 'Menghapus tagihan #'.$tagihan->getKey(),
            );
        });

        return redirect()
            ->route('keuangan.pembayaran.index', $request->only(['q', 'jenis_tagihan_id', 'tahun_ajaran_id', 'rombel_id', 'status', 'page']))
            ->with('status', 'Tagihan berhasil dihapus.');
    }
}
