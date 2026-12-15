<?php

namespace Database\Seeders;

use App\Models\Berkas;
use App\Models\FasilitasSekolah;
use App\Models\MisiSekolah;
use App\Models\Pengguna;
use App\Models\PrestasiSekolah;
use App\Models\ProgramUnggulan;
use App\Models\Sekolah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ProfilSekolahSeeder extends Seeder
{
    public function run(): void
    {
        $operatorId = Pengguna::query()->where('username', 'operator1')->value('id');

        $berkasList = [];
        $files = [
            'gedung' => ['dummy/sekolah/gedung-mi-assaidiyyah.jpg', 'gedung-mi-assaidiyyah.jpg', 'image/jpeg', 245000],
            'gedung_2' => ['dummy/sekolah/halaman-madrasah.jpg', 'halaman-madrasah.jpg', 'image/jpeg', 289000],
            'tahfidz' => ['dummy/profil/tahfidz-quran.jpg', 'tahfidz-quran.jpg', 'image/jpeg', 198000],
            'literasi' => ['dummy/profil/literasi-pagi.jpg', 'literasi-pagi.jpg', 'image/jpeg', 204000],
            'pramuka' => ['dummy/profil/pramuka-sdit-mi.jpg', 'pramuka-sdit-mi.jpg', 'image/jpeg', 226000],
            'perpustakaan' => ['dummy/profil/perpustakaan.jpg', 'perpustakaan.jpg', 'image/jpeg', 212000],
            'lab_komputer' => ['dummy/profil/lab-komputer.jpg', 'lab-komputer.jpg', 'image/jpeg', 234000],
            'masjid' => ['dummy/profil/ruang-ibadah.jpg', 'ruang-ibadah.jpg', 'image/jpeg', 251000],
            'uks' => ['dummy/profil/uks-madrasah.jpg', 'uks-madrasah.jpg', 'image/jpeg', 175000],
        ];

        foreach ($files as $key => [$path, $asli, $mime, $size]) {
            $berkasList[$key] = Berkas::query()->updateOrCreate(
                ['path' => $path],
                [
                    'nama_asli' => $asli,
                    'mime' => $mime,
                    'ukuran_byte' => $size,
                    'diunggah_oleh' => $operatorId,
                ]
            );
        }

        if (Schema::hasTable('sekolah')) {
            $payload = [
                'nama' => 'Madrasah Ibtidaiyah Assaidiyyah',
                'npsn' => '20252101',
                'status_sekolah' => 'Swasta Terakreditasi',
                'akreditasi' => 'A (Unggul)',
                'yayasan' => 'Yayasan Pendidikan Assaidiyyah',
                'nomor_sk_operasional' => 'KW.10.2/4/PP.00.4/123/2023',
                'deskripsi_singkat' => 'Madrasah Ibtidaiyah unggulan yang memadukan nilai keislaman, akhlakul karimah, dan literasi modern di Cipanas, Cianjur.',
                'visi' => 'Terwujudnya peserta didik yang beriman, bertakwa, berakhlak mulia, cerdas, kreatif, dan mandiri.',
                'jenjang' => 'MI',
                'status_akreditasi' => 'A (Unggul)',
                'alamat' => 'Jl. Raya Cipanas KM. 7, Kp. Cibodas RT 02 RW 04',
                'kelurahan' => 'Sindanglaya',
                'kecamatan' => 'Cipanas',
                'kota_kabupaten' => 'Kab. Cianjur',
                'provinsi' => 'Jawa Barat',
                'kode_pos' => '43253',
                'telepon' => '(0263) 512345',
                'email' => 'info@miassaidiyyah.sch.id',
                'website' => 'https://miassaidiyyah.sch.id',
                'foto_gedung_berkas_id' => $berkasList['gedung']->id,
                'target_kehadiran_pegawai' => 95.00,
            ];
            $sekolah = Sekolah::query()->first();
            $sekolah ? $sekolah->update($payload) : Sekolah::query()->create($payload);
        }

        if (Schema::hasTable('misi_sekolah')) {
            MisiSekolah::query()->delete();
            $misiItems = [
                [1, 'Menanamkan pembiasaan ibadah, tilawah Al-Qur’an, shalat berjamaah, dan akhlak terpuji dalam keseharian.'],
                [2, 'Menyelenggarakan pembelajaran aktif, kontekstual, dan adaptif terhadap perkembangan ilmu pengetahuan.'],
                [3, 'Mengembangkan budaya literasi, numerasi, serta keterampilan digital dasar secara sehat dan terarah.'],
                [4, 'Membina bakat, minat, dan prestasi akademik maupun non-akademik peserta didik melalui kegiatan terprogram.'],
            ];
            foreach ($misiItems as [$urutan, $isi]) {
                MisiSekolah::query()->create(['urutan' => $urutan, 'isi' => $isi]);
            }
        }

        if (Schema::hasTable('program_unggulan')) {
            $programs = [
                ['Program Tahfidz Juz 30', 'Pembinaan hafalan Juz 30, surat pilihan, dan murajaah harian terukur.', $berkasList['tahfidz']->id, 1],
                ['Gerakan Literasi & Numerasi Pagi', 'Pembiasaan membaca buku cerita, hadits pendek, dan latihan numerasi 20 menit sebelum KBM.', $berkasList['literasi']->id, 2],
                ['Bimbingan Ibadah & Praktik Amaliyah', 'Latihan wudhu, shalat dhuha berjamaah, adab harian, dan doa-doa pilihan.', $berkasList['masjid']->id, 3],
                ['Ekstrakurikuler Pramuka & Sains Cilik', 'Pengembangan kepemimpinan, kemandirian, dan eksperimen sains sederhana.', $berkasList['pramuka']->id, 4],
            ];
            foreach ($programs as [$nama, $deskripsi, $fotoId, $urutan]) {
                ProgramUnggulan::query()->updateOrCreate(
                    ['nama' => $nama],
                    ['deskripsi' => $deskripsi, 'foto_berkas_id' => $fotoId, 'urutan' => $urutan, 'aktif' => true]
                );
            }
        }

        if (Schema::hasTable('fasilitas_sekolah')) {
            $fasilitas = [
                ['Ruang Kelas Nyaman & Terang', 'Ruang belajar bersih dengan pencahayaan baik, sirkulasi udara lancar, dan papan tulis memadai.', $berkasList['gedung_2']->id, 1],
                ['Perpustakaan Digital & Pojok Baca', 'Koleksi buku pelajaran, kisah teladan, ensiklopedia anak, serta bacaan digital.', $berkasList['perpustakaan']->id, 2],
                ['Laboratorium Komputer & Multimedia', 'Sarana pengenalan literasi digital, praktik dasar, dan media pembelajaran interaktif.', $berkasList['lab_komputer']->id, 3],
                ['Masjid / Ruang Ibadah Madrasah', 'Fasilitas ibadah utama untuk shalat dhuha, dzuhur berjamaah, dan pesantren kilat.', $berkasList['masjid']->id, 4],
                ['Unit Kesehatan Sekolah (UKS)', 'Ruang perawatan ringan, P3K, dan pemantauan kesehatan rutin siswa.', $berkasList['uks']->id, 5],
            ];
            foreach ($fasilitas as [$nama, $deskripsi, $fotoId, $urutan]) {
                FasilitasSekolah::query()->updateOrCreate(
                    ['nama' => $nama],
                    ['deskripsi' => $deskripsi, 'foto_berkas_id' => $fotoId, 'urutan' => $urutan, 'aktif' => true]
                );
            }
        }

        if (Schema::hasTable('prestasi_sekolah')) {
            $prestasiList = [
                ['Juara 1 Lomba Tahfidz Juz 30 Tingkat Kecamatan', 'Diraih oleh siswa kelas binaan pada kompetisi tahfidz antar-MI se-Kecamatan Cipanas.', 'Kecamatan', 2026, '2026-09-18', $berkasList['tahfidz']->id, 1],
                ['Juara 2 Olimpiade Matematika & Sains MI Tingkat Kabupaten', 'Prestasi bidang numerasi dan sains dasar pada ajang lomba madrasah tingkat Kabupaten Cianjur.', 'Kabupaten', 2026, '2026-10-12', $berkasList['literasi']->id, 2],
                ['Juara 1 Pidato Bahasa Arab & Kaligrafi Tingkat Kecamatan', 'Penghargaan seni Islam dan keterampilan berbahasa Arab tingkat kecamatan.', 'Kecamatan', 2025, '2025-11-20', $berkasList['pramuka']->id, 3],
                ['Juara Harapan 1 Lomba Literasi Cerita Islami Tingkat Provinsi', 'Apresiasi karya tulis dan pembacaan cerita teladan tingkat Provinsi Jawa Barat.', 'Provinsi', 2025, '2025-08-28', $berkasList['perpustakaan']->id, 4],
            ];
            foreach ($prestasiList as [$judul, $deskripsi, $tingkat, $tahun, $tanggal, $fotoId, $urutan]) {
                PrestasiSekolah::query()->updateOrCreate(
                    ['judul' => $judul],
                    [
                        'deskripsi' => $deskripsi,
                        'tingkat' => $tingkat,
                        'tahun' => $tahun,
                        'tanggal' => $tanggal,
                        'foto_berkas_id' => $fotoId,
                        'urutan' => $urutan,
                        'aktif' => true,
                    ]
                );
            }
        }
    }
}
