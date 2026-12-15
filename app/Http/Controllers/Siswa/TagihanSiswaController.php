<?php

namespace App\Http\Controllers\Siswa;

use App\Actions\Keuangan\CatatPembayaran;
use App\Enums\StatusVerifikasi;
use App\Enums\SumberPembayaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\Keuangan\AjukanPembayaranRequest;
use App\Models\JenisTagihan;
use App\Models\Pengguna;
use App\Models\PengaturanKeuangan;
use App\Models\Referensi;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TagihanSiswaController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();

        $siswa = $pengguna->siswa()->with('keanggotaanRombel.rombel.tahunAjaran')->first();

        $tahunAjaranId = $request->query('tahun_ajaran_id');
        $jenisTagihanId = $request->query('jenis_tagihan_id');
        $status = $request->query('status');
        $statusFilter = in_array($status, ['belum', ...array_keys(StatusVerifikasi::opsi())], true) ? $status : '';

        $tagihanSiswa = Tagihan::query()->where('siswa_id', $siswa?->getKey());
        $semuaTagihanSiswa = (clone $tagihanSiswa)->with('pembayaranTerakhir')->get();
        $tagihanLunas = $semuaTagihanSiswa->filter(
            fn (Tagihan $tagihan) => $tagihan->pembayaranTerakhir?->status_verifikasi === StatusVerifikasi::Disetujui
        );
        $totalKewajiban = (float) $semuaTagihanSiswa->sum('nominal');
        $totalTerbayar = (float) $tagihanLunas->sum('pembayaranTerakhir.nominal');
        $sisaTunggakan = max(0.0, round($totalKewajiban - $totalTerbayar, 2));
        $jumlahBelumLunas = $semuaTagihanSiswa->count() - $tagihanLunas->count();

        $daftarTagihan = $tagihanSiswa
            ->with(['jenisTagihan', 'tahunAjaran', 'pembayaranTerakhir.metodePembayaran'])
            ->when(is_numeric($tahunAjaranId) && (int) $tahunAjaranId > 0, fn ($q) => $q->where('tahun_ajaran_id', (int) $tahunAjaranId))
            ->when(is_numeric($jenisTagihanId) && (int) $jenisTagihanId > 0, fn ($q) => $q->where('jenis_tagihan_id', (int) $jenisTagihanId))
            ->when($statusFilter !== '', function ($q) use ($statusFilter): void {
                if ($statusFilter === 'belum') {
                    $q->whereDoesntHave('pembayaranTerakhir');
                } else {
                    $q->whereHas('pembayaranTerakhir', fn ($sub) => $sub->where('status_verifikasi', $statusFilter));
                }
            })
            ->orderByDesc('jatuh_tempo')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('siswa.tagihan-spp', [
            'siswa' => $siswa,
            'daftarTagihan' => $daftarTagihan,
            'daftarTahunAjaran' => TahunAjaran::query()->orderByDesc('aktif')->orderByDesc('kode')->get(),
            'daftarJenisTagihan' => JenisTagihan::query()->where('aktif', true)->orderBy('nama')->get(),
            'ringkasan' => [
                'total_kewajiban' => $totalKewajiban,
                'terbayar' => $totalTerbayar,
                'sisa_tunggakan' => $sisaTunggakan,
                'jumlah_belum_lunas' => $jumlahBelumLunas,
            ],
            'filter' => [
                'tahun_ajaran_id' => is_numeric($tahunAjaranId) ? (int) $tahunAjaranId : null,
                'jenis_tagihan_id' => is_numeric($jenisTagihanId) ? (int) $jenisTagihanId : null,
                'status' => $statusFilter,
            ],
        ]);
    }

    public function show(Request $request, Tagihan $tagihan): View
    {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $siswa = $pengguna->siswa()->with('keanggotaanRombel.rombel.tahunAjaran')->firstOrFail();
        abort_unless((int) $tagihan->siswa_id === (int) $siswa->getKey(), 403);

        $tagihan->load(['jenisTagihan', 'tahunAjaran', 'pembayaranTerakhir.metodePembayaran']);
        $status = $tagihan->pembayaranTerakhir?->status_verifikasi;
        $bolehBayar = $status === null || $status === StatusVerifikasi::Ditolak;
        $keanggotaan = $siswa->keanggotaanRombel->sortByDesc('id');
        $rombel = ($keanggotaan->first(fn ($anggota) => $anggota->rombel?->tahunAjaran?->aktif)
            ?? $keanggotaan->first())?->rombel;

        return view('siswa.tagihan.detail', [
            'siswa' => $siswa,
            'kelas' => $rombel?->nama,
            'tagihan' => $tagihan,
            'pengaturanKeuangan' => PengaturanKeuangan::query()->first(),
            'bolehBayar' => $bolehBayar,
            'opsiMetodePembayaran' => $bolehBayar
                ? Referensi::query()
                    ->kelompok('metode_pembayaran')
                    ->where('kode', '!=', 'e_wallet')
                    ->get()
                : collect(),
            'daftarUrl' => route('siswa.tagihan.index', $request->only([
                'status', 'jenis_tagihan_id', 'tahun_ajaran_id', 'page',
            ])).'#daftar-tagihan',
        ]);
    }

    public function ajukanPembayaran(
        AjukanPembayaranRequest $request,
        Tagihan $tagihan,
        CatatPembayaran $catatPembayaran,
    ): RedirectResponse {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();

        $siswa = Siswa::query()
            ->where('pengguna_id', $pengguna->getKey())
            ->firstOrFail();

        abort_unless((int) $tagihan->siswa_id === (int) $siswa->getKey(), 403);

        $bukti = $request->file('bukti_berkas');

        // Pengajuan siswa wajib melampirkan bukti.
        if (! $bukti instanceof UploadedFile) {
            throw ValidationException::withMessages([
                'bukti_berkas' => ['Bukti pembayaran wajib diunggah.'],
            ]);
        }

        // Tidak ada cicilan: nominal harus sama dengan nominal tagihan.
        if (round((float) $request->validated('nominal'), 2) !== round((float) $tagihan->nominal, 2)) {
            throw ValidationException::withMessages([
                'nominal' => ['Nominal pembayaran harus sama dengan nominal tagihan (tidak ada cicilan).'],
            ]);
        }

        $catatPembayaran->handle(
            tagihan: $tagihan,
            data: $request->validated(),
            sumber: SumberPembayaran::PengajuanWali,
            pelaku: $pengguna,
            buktiBerkas: $bukti,
            langsungSetujui: false,
        );

        return back()->with('status', 'Pengajuan pembayaran berhasil dikirim dan menunggu verifikasi.');
    }
}
