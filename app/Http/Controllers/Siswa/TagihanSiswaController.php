<?php

namespace App\Http\Controllers\Siswa;

use App\Actions\Keuangan\CatatPembayaran;
use App\Enums\StatusVerifikasi;
use App\Enums\SumberPembayaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\Keuangan\AjukanPembayaranRequest;
use App\Models\JenisTagihan;
use App\Models\PengaturanKeuangan;
use App\Models\Pengguna;
use App\Models\Referensi;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Services\BerkasService;
use App\Services\Keuangan\KwitansiPembayaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class TagihanSiswaController extends Controller
{
    private const FILTER_DAFTAR = ['status', 'jenis_tagihan_id', 'tahun_ajaran_id', 'page'];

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
        $daftarJenisTagihan = JenisTagihan::query()
            ->whereKey($semuaTagihanSiswa->pluck('jenis_tagihan_id')->unique()->all())
            ->orderBy('nama')
            ->get(['id', 'nama']);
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
            'daftarJenisTagihan' => $daftarJenisTagihan,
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

        $tagihan->load(['jenisTagihan', 'tahunAjaran', 'pembayaranTerakhir.metodePembayaran', 'pembayaranTerakhir.buktiBerkas']);
        $pembayaran = $tagihan->pembayaranTerakhir;
        $bukti = $pembayaran?->buktiBerkas;
        $status = $pembayaran?->status_verifikasi;
        $bolehBayar = $status === null || $status === StatusVerifikasi::Ditolak;
        $keanggotaan = $siswa->keanggotaanRombel->sortByDesc('id');
        $rombel = ($keanggotaan->first(fn ($anggota) => $anggota->rombel?->tahunAjaran?->aktif)
            ?? $keanggotaan->first())?->rombel;

        $buktiTersedia = $bukti !== null
            && filled($bukti->path)
            && Storage::disk($bukti->disk ?: BerkasService::DISK_PRIVATE)->exists(ltrim((string) $bukti->path, '/'));
        $pengaturanKeuangan = PengaturanKeuangan::query()->with('qris')->first();
        $berkasQris = $pengaturanKeuangan?->qris;
        $rekeningTersedia = filled($pengaturanKeuangan?->bank_nama)
            && filled($pengaturanKeuangan?->bank_nomor_rekening)
            && filled($pengaturanKeuangan?->bank_pemilik_rekening);
        $qrisTersedia = $berkasQris !== null
            && in_array($berkasQris->mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            && $berkasQris->tersediaDiPenyimpanan();
        if ($qrisTersedia) {
            Referensi::pastikanMetodeQris();
        }
        $opsiMetodePembayaran = $bolehBayar
            ? Referensi::query()
                ->kelompok('metode_pembayaran')
                ->whereIn('kode', Referensi::METODE_PEMBAYARAN_SISWA)
                ->get()
                ->filter(fn (Referensi $metode): bool => match ($metode->kode) {
                    'transfer_bank' => $rekeningTersedia,
                    'qris' => $qrisTersedia,
                    default => false,
                })
                ->values()
            : collect();

        return view('siswa.tagihan.detail', [
            'siswa' => $siswa,
            'kelas' => $rombel?->nama,
            'tagihan' => $tagihan,
            'pembayaran' => $pembayaran,
            'bukti' => $bukti,
            'buktiTersedia' => $buktiTersedia,
            'bolehBayar' => $bolehBayar,
            'opsiMetodePembayaran' => $opsiMetodePembayaran,
            'pengaturanKeuangan' => $pengaturanKeuangan,
            'filterDaftar' => $this->filterDaftar($request),
            'daftarUrl' => route('siswa.tagihan.index', $this->filterDaftar($request)).'#daftar-tagihan',
        ]);
    }

    public function metodePembayaran(Request $request, Tagihan $tagihan): View|RedirectResponse
    {
        $siswa = $request->user()->siswa()->firstOrFail();
        abort_unless((int) $tagihan->siswa_id === (int) $siswa->getKey(), 403);

        $filterDaftar = $this->filterDaftar($request);
        $status = $tagihan->pembayaranTerakhir?->status_verifikasi;
        if ($status !== null && $status !== StatusVerifikasi::Ditolak) {
            return redirect()->route('siswa.tagihan.show', ['tagihan' => $tagihan] + $filterDaftar);
        }

        $kode = $request->query('metode');
        abort_unless(in_array($kode, Referensi::METODE_PEMBAYARAN_SISWA, true), 404);
        if ($kode === 'qris') {
            Referensi::pastikanMetodeQris();
        }
        $metode = Referensi::query()->kelompok('metode_pembayaran')->where('kode', $kode)->firstOrFail();
        $pengaturanKeuangan = PengaturanKeuangan::query()->with('qris')->first();
        $berkasQris = $pengaturanKeuangan?->qris;
        $rekeningTersedia = filled($pengaturanKeuangan?->bank_nama)
            && filled($pengaturanKeuangan?->bank_nomor_rekening)
            && filled($pengaturanKeuangan?->bank_pemilik_rekening);
        $qrisTersedia = $berkasQris !== null
            && in_array($berkasQris->mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            && $berkasQris->tersediaDiPenyimpanan();
        if ($qrisTersedia) {
            Referensi::pastikanMetodeQris();
        }

        if (($kode === 'transfer_bank' && ! $rekeningTersedia) || ($kode === 'qris' && ! $qrisTersedia)) {
            return redirect()
                ->route('siswa.tagihan.show', ['tagihan' => $tagihan] + $filterDaftar)
                ->with('status', $kode === 'qris'
                    ? 'QRIS resmi belum tersedia. Silakan pilih metode lain atau hubungi bagian keuangan.'
                    : 'Rekening transfer resmi belum tersedia. Silakan pilih metode lain atau hubungi bagian keuangan.');
        }

        $tagihan->loadMissing(['jenisTagihan', 'tahunAjaran']);

        return view('siswa.tagihan.metode', [
            'siswa' => $siswa,
            'tagihan' => $tagihan,
            'metode' => $metode,
            'rekening' => [
                'bank' => $pengaturanKeuangan?->bank_nama,
                'nomor' => $pengaturanKeuangan?->bank_nomor_rekening,
                'pemilik' => $pengaturanKeuangan?->bank_pemilik_rekening,
            ],
            'qris' => [
                'penerima' => $pengaturanKeuangan?->bank_pemilik_rekening ?: "MI Assa'idiyyah Cipanas",
                'gambar' => $qrisTersedia ? route('siswa.tagihan.qris') : null,
            ],
            'kembaliUrl' => route('siswa.tagihan.show', ['tagihan' => $tagihan, 'metode' => $kode] + $filterDaftar),
            'konfirmasiUrl' => route('siswa.tagihan.konfirmasi-pembayaran', ['tagihan' => $tagihan, 'metode' => $kode] + $filterDaftar),
        ]);
    }

    public function qris(Request $request, BerkasService $berkasService): Response
    {
        $request->user()->siswa()->firstOrFail();

        $berkas = PengaturanKeuangan::query()->with('qris')->first()?->qris;
        abort_unless(
            $berkas !== null
                && in_array($berkas->mime, ['image/jpeg', 'image/png', 'image/webp'], true)
                && $berkas->tersediaDiPenyimpanan(),
            404,
        );

        $response = $berkasService->respons($berkas, $request);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }

    public function bukti(Request $request, Tagihan $tagihan, int $pembayaran, BerkasService $berkasService): Response
    {
        abort_unless($request->user()->siswa()->whereKey($tagihan->siswa_id)->exists(), 403);

        $bukti = $tagihan->pembayaran()->with('buktiBerkas')->findOrFail($pembayaran)->buktiBerkas;
        abort_if($bukti === null, 404);

        $bisaDilihat = in_array($bukti->mime, ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'], true);
        $response = $berkasService->respons($bukti, $request, unduh: ! $bisaDilihat);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }

    public function kwitansi(
        Request $request,
        Tagihan $tagihan,
        KwitansiPembayaranService $kwitansi,
    ): Response {
        $siswa = $request->user()->siswa()->firstOrFail();
        abort_unless((int) $tagihan->siswa_id === (int) $siswa->getKey(), 403);

        $pembayaran = $tagihan->pembayaranTerakhir;
        abort_unless($pembayaran !== null && $pembayaran->status_verifikasi === StatusVerifikasi::Disetujui, 404);

        return $kwitansi->streamPdf($pembayaran);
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
            buktiBerkas: $request->validated('bukti_berkas'),
            langsungSetujui: false,
        );

        $tujuan = $request->routeIs('siswa.tagihan.konfirmasi-pembayaran')
            ? redirect()->route('siswa.tagihan.show', ['tagihan' => $tagihan] + $this->filterDaftar($request))
            : back();

        return $tujuan->with('status', 'Pengajuan pembayaran berhasil dikirim dan menunggu verifikasi.');
    }

    private function filterDaftar(Request $request): array
    {
        return array_filter($request->only(self::FILTER_DAFTAR), 'is_scalar');
    }
}
