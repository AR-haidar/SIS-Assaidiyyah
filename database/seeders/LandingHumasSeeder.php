<?php

namespace Database\Seeders;

use App\Models\Berkas;
use App\Models\FasilitasSekolah;
use App\Models\MisiSekolah;
use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\PrestasiSekolah;
use App\Models\ProfilGuruPublik;
use App\Models\ProgramUnggulan;
use App\Models\Sekolah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class LandingHumasSeeder extends Seeder
{
    public function run(): void
    {
        DatabaseSeeder::requireDemoRun();

        $operatorId = Pengguna::query()->where('username', 'operator1')->value('id');

        if (Schema::hasTable('peran')) {
            $daftarPeran = [
                ['kode' => 'operator', 'nama' => 'Operator'],
                ['kode' => 'guru', 'nama' => 'Guru'],
                ['kode' => 'wali_kelas', 'nama' => 'Wali Kelas'],
                ['kode' => 'kepala', 'nama' => 'Kepala Sekolah'],
                ['kode' => 'keuangan', 'nama' => 'Keuangan'],
                ['kode' => 'pustakawan', 'nama' => 'Pustakawan'],
                ['kode' => 'humas', 'nama' => 'Humas'],
                ['kode' => 'siswa', 'nama' => 'Siswa'],
            ];

            foreach ($daftarPeran as $peran) {
                Peran::query()->updateOrCreate(
                    ['kode' => $peran['kode']],
                    ['nama' => $peran['nama']]
                );
            }
        }

        $berkas = [];
        if (Schema::hasTable('berkas')) {
            $itemsBerkas = [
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

            foreach ($itemsBerkas as $key => [$path, $namaAsli, $mime, $ukuran]) {
                $payloadBerkas = [
                    'nama_asli' => $namaAsli,
                    'mime' => $mime,
                    'ukuran_byte' => $ukuran,
                    'diunggah_oleh' => $operatorId,
                ];
                if (Schema::hasColumn('berkas', 'disk')) {
                    $payloadBerkas['disk'] = 'local';
                }

                $berkas[$key] = Berkas::query()->updateOrCreate(
                    ['path' => $path],
                    $payloadBerkas
                );
            }
        }

        if (Schema::hasTable('sekolah')) {
            $payloadSekolah = [
                'nama' => "MI Assa'idiyyah",
                'deskripsi_singkat' => 'Madrasah Ibtidaiyah unggulan yang memadukan nilai keislaman, akhlakul karimah, dan literasi modern di Cipanas, Cianjur.',
                'visi' => 'Terwujudnya peserta didik yang beriman, bertakwa, berakhlak mulia, cerdas, kreatif, dan mandiri.',
                'jenjang' => 'MI',
                'status_akreditasi' => 'A (Unggul)',
                'alamat' => 'Jl. Raya Cipanas KM. 7, Kec. Cipanas, Kab. Cianjur, Jawa Barat 43253',
                'telepon' => '(0263) 512345',
                'email' => 'info@miassaidiyyah.sch.id',
                'foto_gedung_berkas_id' => $berkas['gedung']->id ?? null,
                'target_kehadiran_pegawai' => 95.00,
            ];

            $sekolah = Sekolah::query()->first();
            if ($sekolah) {
                $sekolah->update($payloadSekolah);
            } else {
                Sekolah::query()->create($payloadSekolah);
            }
        }

        if (Schema::hasTable('misi_sekolah')) {
            $misiList = [
                [1, 'Menanamkan pembiasaan ibadah, tilawah Al-Qur’an, shalat berjamaah, dan akhlak terpuji dalam keseharian.'],
                [2, 'Menyelenggarakan pembelajaran aktif, kontekstual, dan adaptif terhadap perkembangan ilmu pengetahuan.'],
                [3, 'Mengembangkan budaya literasi, numerasi, serta keterampilan digital dasar secara sehat dan terarah.'],
                [4, 'Membina bakat, minat, dan prestasi akademik maupun non-akademik peserta didik melalui kegiatan terprogram.'],
            ];

            foreach ($misiList as [$urutan, $isi]) {
                MisiSekolah::query()->firstOrCreate(
                    ['urutan' => $urutan],
                    ['isi' => $isi]
                );
            }
        }

        if (Schema::hasTable('program_unggulan')) {
            $programs = [
                ['Program Tahfidz Juz 30', 'Pembinaan hafalan Juz 30, surat pilihan, dan murajaah harian terukur.', $berkas['tahfidz']->id ?? null, 1],
                ['Gerakan Literasi & Numerasi Pagi', 'Pembiasaan membaca buku cerita, hadits pendek, dan latihan numerasi 20 menit sebelum KBM.', $berkas['literasi']->id ?? null, 2],
                ['Bimbingan Ibadah & Praktik Amaliyah', 'Latihan wudhu, shalat dhuha berjamaah, adab harian, dan doa-doa pilihan.', $berkas['masjid']->id ?? null, 3],
                ['Ekstrakurikuler Pramuka & Sains Cilik', 'Pengembangan kepemimpinan, kemandirian, dan eksperimen sains sederhana.', $berkas['pramuka']->id ?? null, 4],
            ];

            foreach ($programs as [$nama, $deskripsi, $fotoId, $urutan]) {
                ProgramUnggulan::query()->updateOrCreate(
                    ['nama' => $nama],
                    [
                        'deskripsi' => $deskripsi,
                        'foto_berkas_id' => $fotoId,
                        'urutan' => $urutan,
                        'aktif' => true,
                    ]
                );
            }
        }

        if (Schema::hasTable('fasilitas_sekolah')) {
            $fasilitas = [
                ['Ruang Kelas Nyaman & Terang', 'Ruang belajar bersih dengan pencahayaan baik, sirkulasi udara lancar, dan papan tulis memadai.', $berkas['gedung_2']->id ?? null, 1],
                ['Perpustakaan Digital & Pojok Baca', 'Koleksi buku pelajaran, kisah teladan, ensiklopedia anak, serta bacaan digital.', $berkas['perpustakaan']->id ?? null, 2],
                ['Laboratorium Komputer & Multimedia', 'Sarana pengenalan literasi digital, praktik dasar, dan media pembelajaran interaktif.', $berkas['lab_komputer']->id ?? null, 3],
                ['Masjid / Ruang Ibadah Madrasah', 'Fasilitas ibadah utama untuk shalat dhuha, dzuhur berjamaah, dan pesantren kilat.', $berkas['masjid']->id ?? null, 4],
                ['Unit Kesehatan Sekolah (UKS)', 'Ruang perawatan ringan, P3K, dan pemantauan kesehatan rutin siswa.', $berkas['uks']->id ?? null, 5],
            ];

            foreach ($fasilitas as [$nama, $deskripsi, $fotoId, $urutan]) {
                FasilitasSekolah::query()->updateOrCreate(
                    ['nama' => $nama],
                    [
                        'deskripsi' => $deskripsi,
                        'foto_berkas_id' => $fotoId,
                        'urutan' => $urutan,
                        'aktif' => true,
                    ]
                );
            }
        }

        if (Schema::hasTable('prestasi_sekolah')) {
            $prestasiItems = [
                [
                    'judul' => 'Juara 1 Lomba Tahfidz Juz 30 Tingkat Kecamatan',
                    'deskripsi' => 'Diraih oleh siswa kelas binaan pada kompetisi tahfidz antar-MI se-Kecamatan Cipanas.',
                    'tingkat' => 'Kecamatan',
                    'kategori' => 'Tahfidz & Keagamaan',
                    'tahun' => 2026,
                    'tanggal' => '2026-09-18',
                    'foto_berkas_id' => $berkas['tahfidz']->id ?? null,
                    'urutan' => 1,
                ],
                [
                    'judul' => 'Juara 2 Olimpiade Matematika & Sains MI Tingkat Kabupaten',
                    'deskripsi' => 'Prestasi bidang numerasi dan sains dasar pada ajang lomba madrasah tingkat Kabupaten Cianjur.',
                    'tingkat' => 'Kabupaten',
                    'kategori' => 'Akademik',
                    'tahun' => 2026,
                    'tanggal' => '2026-10-12',
                    'foto_berkas_id' => $berkas['literasi']->id ?? null,
                    'urutan' => 2,
                ],
                [
                    'judul' => 'Juara 1 Pidato Bahasa Arab & Kaligrafi Tingkat Kecamatan',
                    'deskripsi' => 'Penghargaan seni Islam dan keterampilan berbahasa Arab tingkat kecamatan.',
                    'tingkat' => 'Kecamatan',
                    'kategori' => 'Seni',
                    'tahun' => 2025,
                    'tanggal' => '2025-11-20',
                    'foto_berkas_id' => $berkas['pramuka']->id ?? null,
                    'urutan' => 3,
                ],
            ];

            foreach ($prestasiItems as $item) {
                $payloadPrestasi = [
                    'deskripsi' => $item['deskripsi'],
                    'tingkat' => $item['tingkat'],
                    'tahun' => $item['tahun'],
                    'tanggal' => $item['tanggal'],
                    'foto_berkas_id' => $item['foto_berkas_id'],
                    'urutan' => $item['urutan'],
                    'aktif' => true,
                ];
                if (Schema::hasColumn('prestasi_sekolah', 'kategori')) {
                    $payloadPrestasi['kategori'] = $item['kategori'];
                }

                PrestasiSekolah::query()->updateOrCreate(
                    ['judul' => $item['judul']],
                    $payloadPrestasi
                );
            }
        }

        if (Schema::hasTable('profil_guru_publik')) {
            $pegawaiIds = Schema::hasTable('pegawai')
                ? Pegawai::query()->orderBy('id')->pluck('id')->all()
                : [];

            $guruItems = [
                [
                    'nama_tampil' => 'Ustadz Ahmad Fauzi, S.Pd.I.',
                    'jabatan_tampil' => 'Guru Kelas & Pembina Tahfidz',
                    'bio_singkat' => 'Mendampingi pembelajaran kelas atas serta pembinaan hafalan Juz 30 siswa.',
                    'foto_berkas_id' => $berkas['tahfidz']->id ?? null,
                    'urutan' => 1,
                ],
                [
                    'nama_tampil' => 'Ibu Nurhayati, S.Pd.',
                    'jabatan_tampil' => 'Guru Kelas & Literasi',
                    'bio_singkat' => 'Mengelola gerakan literasi pagi dan pembelajaran aktif di kelas.',
                    'foto_berkas_id' => $berkas['literasi']->id ?? null,
                    'urutan' => 2,
                ],
                [
                    'nama_tampil' => 'Bapak Ridwan Kamil, S.Kom.',
                    'jabatan_tampil' => 'Pembina Literasi Digital & Pramuka',
                    'bio_singkat' => 'Membimbing pengenalan teknologi dasar dan kegiatan kepramukaan madrasah.',
                    'foto_berkas_id' => $berkas['pramuka']->id ?? null,
                    'urutan' => 3,
                ],
            ];

            foreach ($guruItems as $idx => $guru) {
                $pegawaiId = $pegawaiIds[$idx] ?? null;
                $payloadGuru = [
                    'jabatan_tampil' => $guru['jabatan_tampil'],
                    'bio_singkat' => $guru['bio_singkat'],
                    'foto_berkas_id' => $guru['foto_berkas_id'],
                    'urutan' => $guru['urutan'],
                ];

                if (Schema::hasColumn('profil_guru_publik', 'nama_tampil')) {
                    $payloadGuru['nama_tampil'] = $guru['nama_tampil'];
                }
                if (Schema::hasColumn('profil_guru_publik', 'pegawai_id') && $pegawaiId !== null) {
                    $payloadGuru['pegawai_id'] = $pegawaiId;
                }
                if (Schema::hasColumn('profil_guru_publik', 'aktif')) {
                    $payloadGuru['aktif'] = true;
                } elseif (Schema::hasColumn('profil_guru_publik', 'tampil')) {
                    $payloadGuru['tampil'] = true;
                }

                $whereKey = Schema::hasColumn('profil_guru_publik', 'nama_tampil')
                    ? ['nama_tampil' => $guru['nama_tampil']]
                    : ['urutan' => $guru['urutan']];

                ProfilGuruPublik::query()->updateOrCreate($whereKey, $payloadGuru);
            }
        }
    }
}
