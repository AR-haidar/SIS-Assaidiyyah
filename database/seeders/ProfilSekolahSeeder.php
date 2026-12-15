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
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ProfilSekolahSeeder extends Seeder
{
    public function run(): void
    {
        $operatorId = Pengguna::query()->where('username', 'operator1')->value('id');

        $fotoGedungBerkasId = null;
        if (Schema::hasTable('berkas')) {
            $pathGambarSekolah = 'images/humas/gambar-sekolah.webp';
            $filePublik = public_path($pathGambarSekolah);
            $ukuranByte = File::exists($filePublik) ? (int) File::size($filePublik) : 0;

            $payloadBerkas = [
                'nama_asli' => 'gambar-sekolah.webp',
                'mime' => 'image/webp',
                'ukuran_byte' => $ukuranByte,
                'diunggah_oleh' => $operatorId,
            ];
            if (Schema::hasColumn('berkas', 'disk')) {
                $payloadBerkas['disk'] = 'public';
            }

            $berkasGedung = Berkas::query()->updateOrCreate(
                ['path' => $pathGambarSekolah],
                $payloadBerkas
            );

            $fotoGedungBerkasId = $berkasGedung->id;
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
                'foto_gedung_berkas_id' => $fotoGedungBerkasId,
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
                ['Program Tahfidz Juz 30', 'Pembinaan hafalan Juz 30, surat pilihan, dan murajaah harian terukur.', null, 1],
                ['Gerakan Literasi & Numerasi Pagi', 'Pembiasaan membaca buku cerita, hadits pendek, dan latihan numerasi 20 menit sebelum KBM.', null, 2],
                ['Bimbingan Ibadah & Praktik Amaliyah', 'Latihan wudhu, shalat dhuha berjamaah, adab harian, dan doa-doa pilihan.', null, 3],
                ['Ekstrakurikuler Pramuka & Sains Cilik', 'Pengembangan kepemimpinan, kemandirian, dan eksperimen sains sederhana.', null, 4],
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
                ['Ruang Kelas Nyaman & Terang', 'Ruang belajar bersih dengan pencahayaan baik, sirkulasi udara lancar, dan papan tulis memadai.', null, 1],
                ['Perpustakaan Digital & Pojok Baca', 'Koleksi buku pelajaran, kisah teladan, ensiklopedia anak, serta bacaan digital.', null, 2],
                ['Laboratorium Komputer & Multimedia', 'Sarana pengenalan literasi digital, praktik dasar, dan media pembelajaran interaktif.', null, 3],
                ['Masjid / Ruang Ibadah Madrasah', 'Fasilitas ibadah utama untuk shalat dhuha, dzuhur berjamaah, dan pesantren kilat.', null, 4],
                ['Unit Kesehatan Sekolah (UKS)', 'Ruang perawatan ringan, P3K, dan pemantauan kesehatan rutin siswa.', null, 5],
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
                ['Juara 1 Lomba Tahfidz Juz 30 Tingkat Kecamatan', 'Diraih oleh siswa kelas binaan pada kompetisi tahfidz antar-MI se-Kecamatan Cipanas.', 'Kecamatan', 2026, '2026-09-18', null, 1],
                ['Juara 2 Olimpiade Matematika & Sains MI Tingkat Kabupaten', 'Prestasi bidang numerasi dan sains dasar pada ajang lomba madrasah tingkat Kabupaten Cianjur.', 'Kabupaten', 2026, '2026-10-12', null, 2],
                ['Juara 1 Pidato Bahasa Arab & Kaligrafi Tingkat Kecamatan', 'Penghargaan seni Islam dan keterampilan berbahasa Arab tingkat kecamatan.', 'Kecamatan', 2025, '2025-11-20', null, 3],
                ['Juara Harapan 1 Lomba Literasi Cerita Islami Tingkat Provinsi', 'Apresiasi karya tulis dan pembacaan cerita teladan tingkat Provinsi Jawa Barat.', 'Provinsi', 2025, '2025-08-28', null, 4],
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
