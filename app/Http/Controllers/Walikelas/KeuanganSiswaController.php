<?php

namespace App\Http\Controllers\WaliKelas;

use App\Http\Controllers\Controller;
use App\Models\JenisTagihan;
use App\Models\Pengguna;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class KeuanganSiswaController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Pengguna|null $pengguna */
        $pengguna = $request->user();
        $pegawai = $pengguna?->pegawai;

        $rombelDiampu = $pengguna
            ? Rombel::query()
                ->with(['tahunAjaran', 'waliKelas'])
                ->whereHas('waliKelas', fn ($q) => $q->where('pengguna_id', $pengguna->getKey()))
                ->orderByDesc('id')
                ->first()
            : null;

        $daftarTahunAjaran = TahunAjaran::query()
            ->orderByDesc('aktif')
            ->orderByDesc('id')
            ->get();

        $taAktif = $daftarTahunAjaran->firstWhere('aktif', true);
        $tahunAjaranId = $request->query('tahun_ajaran_id', $taAktif?->id);

        $daftarJenisTagihan = JenisTagihan::query()
            ->when(
                Schema::hasColumn('jenis_tagihan', 'aktif'),
                fn ($q) => $q->where('aktif', true)
            )
            ->orderBy('nama')
            ->get();

        $cari = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));

        $semuaSiswaRombel = collect();
        if ($rombelDiampu instanceof Rombel) {
            $querySiswa = Siswa::query()
                ->whereHas('keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombelDiampu->getKey()))
                ->when($cari !== '', function ($q) use ($cari): void {
                    $pola = '%'.mb_strtolower($cari).'%';
                    $q->where(function ($sub) use ($pola): void {
                        $sub->whereRaw('LOWER(nama_lengkap) LIKE ?', [$pola])
                            ->orWhereRaw("LOWER(COALESCE(nisn, '')) LIKE ?", [$pola]);
                    });
                })
                ->orderBy('nama_lengkap');

            if (method_exists(Siswa::class, 'tagihan')) {
                $querySiswa->with(['tagihan' => function ($q) use ($tahunAjaranId): void {
                    $modelTagihan = $q->getModel();
                    if (is_numeric($tahunAjaranId) && (int) $tahunAjaranId > 0 && Schema::hasColumn($modelTagihan->getTable(), 'tahun_ajaran_id')) {
                        $q->where('tahun_ajaran_id', (int) $tahunAjaranId);
                    }
                    if (method_exists($modelTagihan, 'jenisTagihan')) {
                        $q->with('jenisTagihan');
                    }
                    if (method_exists($modelTagihan, 'pembayaran')) {
                        $q->with(['pembayaran' => function ($qp): void {
                            if (method_exists($qp->getModel(), 'metodePembayaran')) {
                                $qp->with('metodePembayaran');
                            }
                            $qp->orderByDesc('id');
                        }]);
                    }
                    $q->orderByDesc('id');
                }]);
            }

            $semuaSiswaRombel = $querySiswa->get();
        }

        $siswaDenganRingkasan = $semuaSiswaRombel->map(function (Siswa $siswa) {
            $tagihanKoleksi = $siswa->relationLoaded('tagihan') ? ($siswa->tagihan ?? collect()) : collect();
            $totalNominal = (float) $tagihanKoleksi->sum('nominal');

            $rincianTagihan = $tagihanKoleksi->map(function ($t): array {
                $pembayaran = $t->relationLoaded('pembayaran') ? ($t->pembayaran ?? collect()) : collect();
                $bayarTerbaru = $pembayaran instanceof Collection
                    ? $pembayaran->first()
                    : $pembayaran;

                $statusTagihan = strtolower((string) ($t->status?->value ?? $t->status ?? ''));
                $verif = strtolower((string) ($bayarTerbaru?->status_verifikasi?->value ?? $bayarTerbaru?->status_verifikasi ?? $bayarTerbaru?->status ?? ''));

                $statusKode = 'unpaid';
                $statusTeks = 'Belum Lunas';

                if (in_array($statusTagihan, ['lunas', 'paid', 'valid'], true) || in_array($verif, ['disetujui', 'valid', 'lunas', 'verified'], true)) {
                    $statusKode = 'verified';
                    $statusTeks = 'Lunas';
                } elseif ($statusTagihan === 'menunggu_verifikasi' || in_array($verif, ['menunggu', 'menunggu_verifikasi', 'pending'], true)) {
                    $statusKode = 'pending';
                    $statusTeks = 'Menunggu Verifikasi';
                } elseif (in_array($verif, ['ditolak', 'rejected'], true)) {
                    $statusKode = 'rejected';
                    $statusTeks = 'Ditolak (Perlu Pengajuan Ulang)';
                }

                $tanggalBayarRaw = $bayarTerbaru?->tanggal_bayar ?? $bayarTerbaru?->created_at ?? null;
                $tanggalBayar = $tanggalBayarRaw
                    ? (is_object($tanggalBayarRaw) && method_exists($tanggalBayarRaw, 'translatedFormat')
                        ? $tanggalBayarRaw->translatedFormat('d M Y')
                        : Carbon::parse($tanggalBayarRaw)->translatedFormat('d M Y'))
                    : '-';

                $jatuhTempoRaw = $t->jatuh_tempo ?? null;
                $jatuhTempo = $jatuhTempoRaw
                    ? (is_object($jatuhTempoRaw) && method_exists($jatuhTempoRaw, 'translatedFormat')
                        ? $jatuhTempoRaw->translatedFormat('d M Y')
                        : Carbon::parse($jatuhTempoRaw)->translatedFormat('d M Y'))
                    : '-';

                return [
                    'jenis' => $t->jenisTagihan?->nama ?? ($t->nama ?? 'Tagihan'),
                    'periode' => $t->periode_bulan ?? ($t->periode ?? '-'),
                    'nominal' => (float) ($t->nominal ?? 0),
                    'jatuh_tempo' => $jatuhTempo,
                    'status_kode' => $statusKode,
                    'status_teks' => $statusTeks,
                    'tanggal_bayar' => $tanggalBayar,
                    'metode' => $bayarTerbaru?->metodePembayaran?->nama ?? ($bayarTerbaru?->metode_pembayaran ?? '-'),
                    'alasan_penolakan' => $bayarTerbaru?->alasan_penolakan ?? ($bayarTerbaru?->keterangan ?? null),
                ];
            })->values();

            $totalTerbayar = (float) $rincianTagihan->where('status_kode', 'verified')->sum('nominal');
            $sisaTunggakan = max(0.0, $totalNominal - $totalTerbayar);

            $adaMenunggu = $rincianTagihan->contains('status_kode', 'pending');
            $semuaLunas = $rincianTagihan->isNotEmpty() && $rincianTagihan->every(fn (array $item) => $item['status_kode'] === 'verified');

            $statusKategori = 'unpaid';
            if ($semuaLunas) {
                $statusKategori = 'verified';
            } elseif ($adaMenunggu) {
                $statusKategori = 'pending';
            }

            $siswa->total_nominal_tagihan = $totalNominal;
            $siswa->total_terbayar_tagihan = $totalTerbayar;
            $siswa->sisa_tunggakan_tagihan = $sisaTunggakan;
            $siswa->status_pembayaran_kategori = $statusKategori;
            $siswa->rincian_tagihan_json = $rincianTagihan->all();

            return $siswa;
        });

        $totalLunas = $siswaDenganRingkasan->where('status_pembayaran_kategori', 'verified')->count();
        $totalMenunggak = $siswaDenganRingkasan->where('status_pembayaran_kategori', '!=', 'verified')->count();

        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $siswaDenganRingkasan = $siswaDenganRingkasan
                ->where('status_pembayaran_kategori', $statusFilter)
                ->values();
        }

        return view('wali-kelas.keuangan-spp', [
            'pegawai' => $pegawai,
            'rombelDiampu' => $rombelDiampu,
            'rombelLabel' => $rombelDiampu?->nama ?? '-',
            'daftarSiswa' => $siswaDenganRingkasan,
            'daftarTahunAjaran' => $daftarTahunAjaran,
            'daftarJenisTagihan' => $daftarJenisTagihan,
            'statistik' => [
                'total_siswa' => $semuaSiswaRombel->count(),
                'lunas' => $totalLunas,
                'menunggak' => $totalMenunggak,
            ],
        ]);
    }
}
