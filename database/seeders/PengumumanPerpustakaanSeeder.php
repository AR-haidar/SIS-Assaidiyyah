<?php

namespace Database\Seeders;

use App\Models\Berkas;
use App\Models\Buku;
use App\Models\KategoriBuku;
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
        $humasId = Pengguna::query()->where('username', 'humas1')->value('id') ?? Pengguna::query()->value('id');
        $pustakawanId = Pengguna::query()->where('username', 'pustakawan1')->value('id') ?? $humasId;
        $operatorId = Pengguna::query()->where('username', 'operator1')->value('id') ?? $humasId;

        if ($humasId === null) {
            return;
        }

        $katAkademikId = Referensi::query()->where('kelompok', 'kategori_pengumuman')->where('kode', 'akademik')->value('id');
        $katKesiswaanId = Referensi::query()->where('kelompok', 'kategori_pengumuman')->where('kode', 'kesiswaan')->value('id');
        $katUmumId = Referensi::query()->where('kelompok', 'kategori_pengumuman')->where('kode', 'umum')->value('id');
        $rombel5AId = Rombel::query()->where('nama', '5A')->value('id');

        $berkasLampiran = Berkas::query()->updateOrCreate(
            ['path' => 'dummy/pengumuman/edaran-semester-ganjil.pdf'],
            [
                'nama_asli' => 'edaran-semester-ganjil.pdf',
                'mime' => 'application/pdf',
                'ukuran_byte' => 520000,
                'diunggah_oleh' => $humasId,
            ]
        );

        $pengumumanList = [
            ['005/MI-ASS/XII/2026', 'Jadwal Penilaian Akhir Semester & Libur Semester Ganjil', 'Diberitahukan kepada seluruh wali murid dan warga madrasah bahwa pelaksanaan Penilaian Akhir Semester (PAS) Ganjil TA 2026/2027 dimulai pekan depan sesuai jadwal kelas.', $katAkademikId, 'terbit', true, 'publik', null],
            ['006/MI-ASS/XII/2026', 'Pembiasaan Shalat Dhuha & Murajaah Pagi', 'Seluruh peserta didik diimbau hadir tepat waktu pukul 07.00 WIB untuk mengikuti pembiasaan shalat dhuha berjamaah dan murajaah hafalan.', $katKesiswaanId, 'terbit', false, 'publik', null],
            ['007/MI-ASS/XII/2026', 'Informasi Pembayaran SPP & Administrasi Semester Ganjil', 'Wali murid dapat memantau status tagihan dan mengunggah bukti pembayaran melalui portal akun siswa masing-masing.', $katUmumId, 'terbit', false, 'publik', null],
            ['008/MI-ASS/XII/2026', 'Rapat Koordinasi Wali Kelas 5A & Orang Tua Siswa', 'Draf undangan pertemuan silaturahmi serta evaluasi capaian belajar peserta didik kelas 5A.', $katKesiswaanId, 'draft', false, 'rombel', $rombel5AId],
            ['002/MI-ASS/VIII/2026', 'Arsip Edaran Kegiatan Peringatan Hari Santri', 'Arsip dokumentasi edaran kegiatan lomba dan apel peringatan Hari Santri Nasional.', $katUmumId, 'arsip', false, 'publik', null],
        ];

        foreach ($pengumumanList as [$noSurat, $judul, $isi, $katId, $status, $disematkan, $jenisSasaran, $rombelId]) {
            $p = Pengumuman::query()->updateOrCreate(
                ['nomor_surat' => $noSurat],
                [
                    'judul' => $judul,
                    'isi' => $isi,
                    'kategori_id' => $katId,
                    'status' => $status,
                    'disematkan' => $disematkan,
                    'tanggal_terbit' => $status === 'terbit' ? now()->subDays(2) : null,
                    'tayang_selesai' => $status === 'terbit' ? now()->addDays(21) : null,
                    'dibuat_oleh' => $humasId,
                ]
            );

            if (Schema::hasTable('pengumuman_sasaran')) {
                DB::table('pengumuman_sasaran')->where('pengumuman_id', $p->id)->delete();
                DB::table('pengumuman_sasaran')->insert([
                    'pengumuman_id' => $p->id,
                    'jenis_sasaran' => ($jenisSasaran === 'rombel' && $rombelId !== null) ? 'rombel' : 'publik',
                    'peran_id' => null,
                    'rombel_id' => ($jenisSasaran === 'rombel' && $rombelId !== null) ? $rombelId : null,
                ]);
            }

            if (Schema::hasTable('pengumuman_lampiran') && $status === 'terbit') {
                DB::table('pengumuman_lampiran')->updateOrInsert(
                    ['pengumuman_id' => $p->id, 'berkas_id' => $berkasLampiran->id],
                    []
                );
            }
        }

        // Kategori & Buku Perpustakaan
        $katFiqih = KategoriBuku::query()->updateOrCreate(['nama' => 'Fiqih & Ibadah'], ['deskripsi' => 'Panduan ibadah harian dan fiqih dasar.', 'aktif' => true]);
        $katSains = KategoriBuku::query()->updateOrCreate(['nama' => 'Sains & Pengetahuan Alam'], ['deskripsi' => 'Bacaan sains dan pengamatan alam sekitar.', 'aktif' => true]);
        $katSastra = KategoriBuku::query()->updateOrCreate(['nama' => 'Kisah Teladan & Literasi'], ['deskripsi' => 'Cerita teladan Islam, sejarah, dan bacaan literasi.', 'aktif' => true]);
        $katBahasa = KategoriBuku::query()->updateOrCreate(['nama' => 'Bahasa Arab & Kosakata'], ['deskripsi' => 'Latihan kosakata dan percakapan dasar bahasa Arab.', 'aktif' => true]);

        $berkasSampul = Berkas::query()->updateOrCreate(
            ['path' => 'dummy/perpustakaan/sampul-buku-mi.jpg'],
            ['nama_asli' => 'sampul-buku-mi.jpg', 'mime' => 'image/jpeg', 'ukuran_byte' => 154000, 'diunggah_oleh' => $pustakawanId]
        );
        $berkasNaskah = Berkas::query()->updateOrCreate(
            ['path' => 'dummy/perpustakaan/naskah-buku-mi.pdf'],
            ['nama_asli' => 'naskah-buku-mi.pdf', 'mime' => 'application/pdf', 'ukuran_byte' => 1480000, 'diunggah_oleh' => $pustakawanId]
        );

        $bukuSeeds = [
            ['Fiqih Ibadah Praktis untuk Madrasah Ibtidaiyah', 'Ustadz Ahmad Fauzi', 'Pustaka Assaidiyyah', 2025, 'Panduan praktis tata cara bersuci, shalat, dan ibadah harian bagi siswa MI.', [$katFiqih->id]],
            ['Kisah Teladan Sahabat & Ilmuwan Muslim', 'Ustadzah Siti Aminah', 'Pustaka Assaidiyyah', 2026, 'Kumpulan kisah inspiratif tokoh Islam yang menumbuhkan semangat belajar dan akhlak mulia.', [$katSastra->id, $katSains->id]],
            ['Kamus Bergambar Kosakata Bahasa Arab Sehari-hari', 'Ustadz Zainal Arifin', 'Pustaka Assaidiyyah', 2025, 'Belajar mufradat benda di rumah, sekolah, dan masjid dengan ilustrasi menarik.', [$katBahasa->id]],
            ['Eksperimen Sains Sederhana di Sekitar Kita', 'Ustadz Hendra Wijaya', 'Pustaka Assaidiyyah', 2026, 'Aktivitas pengamatan air, cahaya, dan tumbuhan yang aman untuk siswa madrasah.', [$katSains->id]],
            ['Adab Menuntut Ilmu & Menghormati Guru', 'Ustadzah Nurul Hidayah', 'Pustaka Assaidiyyah', 2024, 'Bacaan pembiasaan adab dan akhlak terpuji dalam kegiatan belajar.', [$katSastra->id, $katFiqih->id]],
            ['Tuntunan Doa & Dzikir Harian Anak Shalih', 'Ustadzah Fatimah Az-Zahra', 'Pustaka Assaidiyyah', 2025, 'Kumpulan doa harian pagi-petang, belajar, dan perjalanan.', [$katFiqih->id, $katBahasa->id]],
        ];

        foreach ($bukuSeeds as [$judul, $penulis, $penerbit, $tahun, $sinopsis, $katIds]) {
            $buku = Buku::query()->updateOrCreate(
                ['judul' => $judul],
                [
                    'penulis' => $penulis,
                    'penerbit' => $penerbit,
                    'tahun_terbit' => $tahun,
                    'sinopsis' => $sinopsis,
                    'sampul_berkas_id' => $berkasSampul->id,
                    'naskah_berkas_id' => $berkasNaskah->id,
                    'status_publikasi' => 'aktif',
                    'dibuat_oleh' => $pustakawanId,
                ]
            );
            if (Schema::hasTable('buku_kategori')) {
                foreach ($katIds as $kid) {
                    DB::table('buku_kategori')->updateOrInsert(['buku_id' => $buku->id, 'kategori_buku_id' => $kid], []);
                }
            }
        }

        // Pesan Kontak
        if (Schema::hasTable('pesan_kontak')) {
            $pesans = [
                ['H. Mansur', '081586001122', 'Assalamu’alaikum, mohon informasi alur pendaftaran peserta didik baru tahun ajaran mendatang.'],
                ['Ibu Suryani', '085720003344', 'Selamat pagi, apakah jadwal kunjungan perpustakaan untuk wali murid tersedia pada hari Sabtu?'],
                ['Pak Rahmat', '081911005566', 'Mohon informasi jadwal pengambilan rapor semester ganjil untuk kelas 5A.'],
            ];
            foreach ($pesans as [$pengirim, $kontak, $isiPesan]) {
                PesanKontak::query()->firstOrCreate(
                    ['nama_pengirim' => $pengirim, 'kontak' => $kontak],
                    ['isi_pesan' => $isiPesan, 'dikirim_pada' => now()->subDays(1)]
                );
            }
        }

        // Log Aktivitas
        if (Schema::hasTable('log_aktivitas')) {
            $siswaId = Siswa::query()->value('id');
            $logs = [
                [$operatorId, 'siswa', 'tambah_siswa', 'siswa', $siswaId, 'Menambahkan dan memverifikasi data pokok siswa kelas binaan.'],
                [$operatorId, 'akademik', 'atur_rombel', 'rombel', $rombel5AId, 'Menetapkan wali kelas dan penempatan rombongan belajar tahun ajaran aktif.'],
                [$keuanganId = Pengguna::query()->where('username', 'keuangan1')->value('id') ?? $operatorId, 'keuangan', 'verifikasi_pembayaran', 'pembayaran', null, 'Memverifikasi pembayaran SPP bulanan peserta didik.'],
                [$humasId, 'pengumuman', 'terbit_pengumuman', 'pengumuman', null, 'Menerbitkan pengumuman jadwal penilaian akhir semester ganjil.'],
                [$pustakawanId, 'perpustakaan', 'tambah_buku', 'buku', null, 'Menambahkan koleksi buku bacaan baru ke katalog perpustakaan digital.'],
            ];
            foreach ($logs as [$uid, $modul, $aksi, $objek, $objId, $ringkasan]) {
                LogAktivitas::query()->firstOrCreate(
                    ['modul' => $modul, 'aksi' => $aksi, 'ringkasan' => $ringkasan],
                    ['pengguna_id' => $uid, 'objek' => $objek, 'objek_id' => $objId, 'waktu' => now()->subHours(2)]
                );
            }
        }
    }
}
