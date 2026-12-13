<?php

namespace Database\Seeders;

use App\Models\Berkas;
use App\Models\JenisTagihan;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Referensi;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class KeuanganSeeder extends Seeder
{
    public function run(): void
    {
        DatabaseSeeder::requireDemoRun();

        $taAktifId = TahunAjaran::query()->where('aktif', true)->value('id');
        $keuanganUserId = Pengguna::query()->where('username', 'keuangan1')->value('id');
        $metodeTransferId = Referensi::query()->where('kelompok', 'metode_pembayaran')->where('kode', 'transfer_bank')->value('id');
        $metodeQrisId = Referensi::query()->where('kelompok', 'metode_pembayaran')->where('kode', 'qris')->value('id') ?? $metodeTransferId;

        if ($taAktifId === null || $metodeTransferId === null) {
            return;
        }

        $jenisSpp = JenisTagihan::query()->updateOrCreate(['nama' => 'SPP Bulanan'], ['bulanan' => true, 'aktif' => true]);
        $jenisDu = JenisTagihan::query()->updateOrCreate(['nama' => 'Daftar Ulang & Seragam'], ['bulanan' => false, 'aktif' => true]);
        $jenisKegiatan = JenisTagihan::query()->updateOrCreate(['nama' => 'Kegiatan Semester & Evaluasi'], ['bulanan' => false, 'aktif' => true]);

        $buktiBerkas = Berkas::query()->updateOrCreate(
            ['path' => 'dummy/keuangan/bukti-pembayaran-spp.jpg'],
            [
                'nama_asli' => 'bukti-pembayaran-spp.jpg',
                'mime' => 'image/jpeg',
                'ukuran_byte' => 182000,
                'diunggah_oleh' => $keuanganUserId,
            ]
        );

        $bulanSpp = ['2026-09-01', '2026-10-01', '2026-11-01', '2026-12-01'];

        foreach (Siswa::query()->orderBy('id')->get() as $idx => $siswa) {
            foreach ($bulanSpp as $bIdx => $periodeBulan) {
                $tagihan = Tagihan::query()->updateOrCreate(
                    [
                        'siswa_id' => $siswa->id,
                        'jenis_tagihan_id' => $jenisSpp->id,
                        'tahun_ajaran_id' => $taAktifId,
                        'periode_bulan' => $periodeBulan,
                    ],
                    [
                        'nominal' => 150000,
                        'jatuh_tempo' => substr($periodeBulan, 0, 7).'-10',
                    ]
                );

                // Bulan lama cenderung lunas, bulan terbaru bervariasi (disetujui / menunggu / belum bayar)
                if ($bIdx < 2 || ($idx % 3 === 0 && $bIdx === 2)) {
                    Pembayaran::query()->firstOrCreate(
                        ['tagihan_id' => $tagihan->id],
                        [
                            'nominal' => 150000,
                            'metode_pembayaran_id' => $bIdx % 2 === 0 ? $metodeTransferId : $metodeQrisId,
                            'tanggal_pengajuan' => now()->subDays(10 - $bIdx),
                            'tanggal_pembayaran' => now()->subDays(10 - $bIdx)->toDateString(),
                            'sumber' => 'input_petugas',
                            'bukti_berkas_id' => $buktiBerkas->id,
                            'status_verifikasi' => 'disetujui',
                            'diverifikasi_oleh' => $keuanganUserId,
                            'diverifikasi_pada' => now()->subDays(8 - $bIdx),
                        ]
                    );
                } elseif ($bIdx === 3 && $idx % 2 === 1) {
                    Pembayaran::query()->firstOrCreate(
                        ['tagihan_id' => $tagihan->id],
                        [
                            'nominal' => 150000,
                            'metode_pembayaran_id' => $metodeTransferId,
                            'tanggal_pengajuan' => now()->subDay(),
                            'tanggal_pembayaran' => now()->subDay()->toDateString(),
                            'sumber' => 'pengajuan_wali',
                            'bukti_berkas_id' => $buktiBerkas->id,
                            'status_verifikasi' => 'menunggu',
                        ]
                    );
                }
            }

            $tagihanDu = Tagihan::query()->updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'jenis_tagihan_id' => $jenisDu->id,
                    'tahun_ajaran_id' => $taAktifId,
                    'periode_bulan' => null,
                ],
                [
                    'nominal' => 350000,
                    'jatuh_tempo' => '2026-08-20',
                ]
            );

            $tagihanKeg = Tagihan::query()->updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'jenis_tagihan_id' => $jenisKegiatan->id,
                    'tahun_ajaran_id' => $taAktifId,
                    'periode_bulan' => null,
                ],
                [
                    'nominal' => 125000,
                    'jatuh_tempo' => '2026-11-25',
                ]
            );

            if ($idx % 2 === 0) {
                Pembayaran::query()->firstOrCreate(
                    ['tagihan_id' => $tagihanDu->id],
                    [
                        'nominal' => 350000,
                        'metode_pembayaran_id' => $metodeTransferId,
                        'tanggal_pengajuan' => now()->subMonth(),
                        'tanggal_pembayaran' => now()->subMonth()->toDateString(),
                        'sumber' => 'input_petugas',
                        'bukti_berkas_id' => $buktiBerkas->id,
                        'status_verifikasi' => 'disetujui',
                        'diverifikasi_oleh' => $keuanganUserId,
                        'diverifikasi_pada' => now()->subMonth(),
                    ]
                );
            }

            if ($idx % 4 === 0) {
                Pembayaran::query()->firstOrCreate(
                    ['tagihan_id' => $tagihanKeg->id],
                    [
                        'nominal' => 125000,
                        'metode_pembayaran_id' => $metodeQrisId,
                        'tanggal_pengajuan' => now()->subDays(3),
                        'tanggal_pembayaran' => now()->subDays(3)->toDateString(),
                        'sumber' => 'pengajuan_wali',
                        'bukti_berkas_id' => $buktiBerkas->id,
                        'status_verifikasi' => 'disetujui',
                        'diverifikasi_oleh' => $keuanganUserId,
                        'diverifikasi_pada' => now()->subDays(2),
                    ]
                );
            }
        }
    }
}
