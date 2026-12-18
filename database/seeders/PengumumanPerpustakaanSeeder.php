<?php

namespace Database\Seeders;

use App\Models\Berkas;
use App\Models\LogAktivitas;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use App\Models\PesanKontak;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PengumumanPerpustakaanSeeder extends Seeder
{
    public function run(): void
    {
        $humasId = Pengguna::query()
            ->where('username', 'humas1')
            ->value('id')
            ?? Pengguna::query()->value('id');

        $pustakawanId = Pengguna::query()
            ->where('username', 'pustakawan1')
            ->value('id')
            ?? $humasId;

        $operatorId = Pengguna::query()
            ->where('username', 'operator1')
            ->value('id')
            ?? $humasId;

        if ($humasId === null) {
            return;
        }

        // ==========================================
        // REFERENSI KATEGORI PENGUMUMAN
        // ==========================================

        $kategori = Referensi::query()
            ->kelompok('kategori_pengumuman')
            ->pluck('id', 'kode');

        $katPengumumanId = $kategori->get('pengumuman');
        $katSuratEdaranId = $kategori->get('surat_edaran');
        $katBeritaId = $kategori->get('berita');
        $katAgendaId = $kategori->get('agenda');

        if (
            ! $katPengumumanId ||
            ! $katSuratEdaranId ||
            ! $katBeritaId ||
            ! $katAgendaId
        ) {
            throw new \RuntimeException(
                'Referensi kategori pengumuman belum lengkap.'
            );
        }

        $rombel5AId = Rombel::query()
            ->where('nama', '5A')
            ->value('id');

        // ==========================================
        // BERKAS LAMPIRAN PENGUMUMAN
        // ==========================================

        $berkasLampiran = Berkas::query()->updateOrCreate(
            [
                'path' => 'dummy/pengumuman/edaran-semester-ganjil.pdf',
            ],
            [
                'nama_asli' => 'edaran-semester-ganjil.pdf',
                'mime' => 'application/pdf',
                'ukuran_byte' => 520000,
                'diunggah_oleh' => $humasId,
            ]
        );

        // ==========================================
        // DATA PENGUMUMAN
        // ==========================================

        $pengumumanList = [
            [
                '005/MI-ASS/XII/2026',
                'Jadwal Penilaian Akhir Semester & Libur Semester Ganjil',
                'Diberitahukan kepada seluruh wali murid dan warga madrasah bahwa pelaksanaan Penilaian Akhir Semester (PAS) Ganjil TA 2026/2027 dimulai pekan depan sesuai jadwal kelas.',
                $katAgendaId,
                'terbit',
                true,
                'publik',
                null,
            ],
            [
                '006/MI-ASS/XII/2026',
                'Pembiasaan Shalat Dhuha & Murajaah Pagi',
                'Seluruh peserta didik diimbau hadir tepat waktu pukul 07.00 WIB untuk mengikuti pembiasaan shalat dhuha berjamaah dan murajaah hafalan.',
                $katPengumumanId,
                'terbit',
                false,
                'publik',
                null,
            ],
            [
                '007/MI-ASS/XII/2026',
                'Informasi Pembayaran SPP & Administrasi Semester Ganjil',
                'Wali murid dapat memantau status tagihan dan mengunggah bukti pembayaran melalui portal akun siswa masing-masing.',
                $katSuratEdaranId,
                'terbit',
                false,
                'publik',
                null,
            ],
            [
                '008/MI-ASS/XII/2026',
                'Rapat Koordinasi Wali Kelas 5A & Orang Tua Siswa',
                'Draf undangan pertemuan silaturahmi serta evaluasi capaian belajar peserta didik kelas 5A.',
                $katAgendaId,
                'draft',
                false,
                'rombel',
                $rombel5AId,
            ],
            [
                '002/MI-ASS/VIII/2026',
                'Arsip Edaran Kegiatan Peringatan Hari Santri',
                'Arsip dokumentasi edaran kegiatan lomba dan apel peringatan Hari Santri Nasional.',
                $katSuratEdaranId,
                'arsip',
                false,
                'publik',
                null,
            ],
        ];

        foreach ($pengumumanList as [
            $noSurat,
            $judul,
            $isi,
            $katId,
            $status,
            $disematkan,
            $jenisSasaran,
            $rombelId
        ]) {

            $p = Pengumuman::query()->updateOrCreate(
                [
                    'nomor_surat' => $noSurat,
                ],
                [
                    'judul' => $judul,
                    'isi' => $isi,
                    'kategori_id' => $katId,
                    'status' => $status,
                    'disematkan' => $disematkan,
                    'tanggal_terbit' => $status === 'terbit'
                        ? now()->subDays(2)
                        : null,
                    'tayang_selesai' => $status === 'terbit'
                        ? now()->addDays(21)
                        : null,
                    'dibuat_oleh' => $humasId,
                ]
            );

            // ==========================================
            // SASARAN PENGUMUMAN
            // ==========================================

            if (Schema::hasTable('pengumuman_sasaran')) {

                DB::table('pengumuman_sasaran')
                    ->where('pengumuman_id', $p->id)
                    ->delete();

                DB::table('pengumuman_sasaran')->insert([
                    'pengumuman_id' => $p->id,

                    'jenis_sasaran' => (
                        $jenisSasaran === 'rombel'
                        && $rombelId !== null
                    )
                        ? 'rombel'
                        : 'publik',

                    'peran_id' => null,

                    'rombel_id' => (
                        $jenisSasaran === 'rombel'
                        && $rombelId !== null
                    )
                        ? $rombelId
                        : null,
                ]);
            }

            // ==========================================
            // LAMPIRAN PENGUMUMAN
            // ==========================================

            if (
                Schema::hasTable('pengumuman_lampiran')
                && $status === 'terbit'
            ) {

                DB::table('pengumuman_lampiran')
                    ->updateOrInsert(
                        [
                            'pengumuman_id' => $p->id,
                            'berkas_id' => $berkasLampiran->id,
                        ],
                        []
                    );
            }
        }

        // ==========================================
        // KATEGORI DAN BUKU PERPUSTAKAAN
        // ==========================================

        $this->call(PerpustakaanSeeder::class);

        // ==========================================
        // PESAN KONTAK
        // ==========================================

        if (Schema::hasTable('pesan_kontak')) {

            $pesans = [
                [
                    'H. Mansur',
                    '081586001122',
                    'Assalamu’alaikum, mohon informasi alur pendaftaran peserta didik baru tahun ajaran mendatang.',
                ],
                [
                    'Ibu Suryani',
                    '085720003344',
                    'Selamat pagi, apakah jadwal kunjungan perpustakaan untuk wali murid tersedia pada hari Sabtu?',
                ],
                [
                    'Pak Rahmat',
                    '081911005566',
                    'Mohon informasi jadwal pengambilan rapor semester ganjil untuk kelas 5A.',
                ],
            ];

            foreach ($pesans as [
                $pengirim,
                $kontak,
                $isiPesan
            ]) {

                PesanKontak::query()->firstOrCreate(
                    [
                        'nama_pengirim' => $pengirim,
                        'kontak' => $kontak,
                    ],
                    [
                        'isi_pesan' => $isiPesan,
                        'dikirim_pada' => now()->subDays(1),
                    ]
                );
            }
        }

        // ==========================================
        // LOG AKTIVITAS
        // ==========================================

        if (Schema::hasTable('log_aktivitas')) {

            $siswaId = Siswa::query()->value('id');

            $keuanganId = Pengguna::query()
                ->where('username', 'keuangan1')
                ->value('id')
                ?? $operatorId;

            $logs = [
                [
                    $operatorId,
                    'siswa',
                    'tambah_siswa',
                    'siswa',
                    $siswaId,
                    'Menambahkan dan memverifikasi data pokok siswa kelas binaan.',
                ],
                [
                    $operatorId,
                    'akademik',
                    'atur_rombel',
                    'rombel',
                    $rombel5AId,
                    'Menetapkan wali kelas dan penempatan rombongan belajar tahun ajaran aktif.',
                ],
                [
                    $keuanganId,
                    'keuangan',
                    'verifikasi_pembayaran',
                    'pembayaran',
                    null,
                    'Memverifikasi pembayaran SPP bulanan peserta didik.',
                ],
                [
                    $humasId,
                    'pengumuman',
                    'terbit_pengumuman',
                    'pengumuman',
                    null,
                    'Menerbitkan pengumuman jadwal penilaian akhir semester ganjil.',
                ],
                [
                    $pustakawanId,
                    'perpustakaan',
                    'tambah_buku',
                    'buku',
                    null,
                    'Menambahkan koleksi buku bacaan baru ke katalog perpustakaan digital.',
                ],
            ];

            foreach ($logs as [
                $uid,
                $modul,
                $aksi,
                $objek,
                $objId,
                $ringkasan
            ]) {

                LogAktivitas::query()->firstOrCreate(
                    [
                        'modul' => $modul,
                        'aksi' => $aksi,
                        'ringkasan' => $ringkasan,
                    ],
                    [
                        'pengguna_id' => $uid,
                        'objek' => $objek,
                        'objek_id' => $objId,
                        'waktu' => now()->subHours(2),
                    ]
                );
            }
        }
    }
}