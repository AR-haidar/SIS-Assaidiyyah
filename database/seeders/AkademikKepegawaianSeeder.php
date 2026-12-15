<?php

namespace Database\Seeders;

use App\Enums\JenisAkun;
use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\ProfilGuruPublik;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\Semester;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AkademikKepegawaianSeeder extends Seeder
{
    public function run(): void
    {
        $peranMap = Peran::query()->pluck('id', 'kode');
        $refId = fn (string $kelompok, string $kode) => Referensi::query()
            ->where('kelompok', $kelompok)
            ->where('kode', $kode)
            ->value('id');

        $taLalu = TahunAjaran::query()->updateOrCreate(
            ['kode' => '2025/2026'],
            ['tanggal_mulai' => '2025-07-14', 'tanggal_selesai' => '2026-06-20', 'aktif' => false]
        );
        $taAktif = TahunAjaran::query()->updateOrCreate(
            ['kode' => '2026/2027'],
            ['tanggal_mulai' => '2026-07-13', 'tanggal_selesai' => '2027-06-19', 'aktif' => true]
        );

        Semester::query()->updateOrCreate(
            ['tahun_ajaran_id' => $taLalu->id, 'nama' => 'ganjil'],
            ['tanggal_mulai' => '2025-07-14', 'tanggal_selesai' => '2025-12-20', 'aktif' => false]
        );
        Semester::query()->updateOrCreate(
            ['tahun_ajaran_id' => $taLalu->id, 'nama' => 'genap'],
            ['tanggal_mulai' => '2026-01-05', 'tanggal_selesai' => '2026-06-20', 'aktif' => false]
        );
        Semester::query()->updateOrCreate(
            ['tahun_ajaran_id' => $taAktif->id, 'nama' => 'ganjil'],
            ['tanggal_mulai' => '2026-07-13', 'tanggal_selesai' => '2026-12-19', 'aktif' => true]
        );
        Semester::query()->updateOrCreate(
            ['tahun_ajaran_id' => $taAktif->id, 'nama' => 'genap'],
            ['tanggal_mulai' => '2027-01-04', 'tanggal_selesai' => '2027-06-19', 'aktif' => false]
        );

        $sandi = Hash::make('password');
        $stafList = [
            ['username' => 'operator1', 'nama_lengkap' => 'Operator Tata Usaha', 'peran' => 'operator'],
            ['username' => 'keuangan1', 'nama_lengkap' => 'Bendahara / Keuangan', 'peran' => 'keuangan'],
            ['username' => 'pustakawan1', 'nama_lengkap' => 'Pustakawan Madrasah', 'peran' => 'pustakawan'],
            ['username' => 'kepala1', 'nama_lengkap' => 'H. Abdul Ghani, M.Pd', 'peran' => 'kepala'],
            ['username' => 'humas1', 'nama_lengkap' => 'Humas Madrasah', 'peran' => 'humas'],
            ['username' => 'guru1', 'nama_lengkap' => 'Ustadz Ahmad Fauzi, S.Pd.I', 'peran' => 'guru'],
            ['username' => 'guru2', 'nama_lengkap' => 'Ustadzah Nurul Hidayah, S.Pd', 'peran' => 'guru'],
            ['username' => 'guru3', 'nama_lengkap' => 'Ustadz Ridwan Kamil, S.Pd', 'peran' => 'guru'],
            ['username' => 'walikelas1', 'nama_lengkap' => 'Ustadzah Siti Aminah, S.Pd', 'peran' => 'wali_kelas'],
            ['username' => 'walikelas2', 'nama_lengkap' => 'Ustadz Hendra Wijaya, S.Pd', 'peran' => 'wali_kelas'],
            ['username' => 'walikelas3', 'nama_lengkap' => 'Ustadzah Fatimah Az-Zahra, S.Pd', 'peran' => 'wali_kelas'],
            ['username' => 'walikelas4', 'nama_lengkap' => 'Ustadz Zainal Arifin, S.Pd.I', 'peran' => 'wali_kelas'],
        ];

        $penggunaMap = [];
        foreach ($stafList as $acc) {
            $user = Pengguna::withTrashed()->updateOrCreate(
                ['username' => $acc['username']],
                [
                    'password_hash' => $sandi,
                    'jenis_akun' => JenisAkun::Staf,
                    'nama_lengkap' => $acc['nama_lengkap'],
                    'aktif' => true,
                    'terakhir_login' => now()->subHours(2),
                    'dihapus_pada' => null,
                ]
            );
            if ($peranMap->has($acc['peran'])) {
                $user->peran()->sync([$peranMap->get($acc['peran'])]);
            }
            $penggunaMap[$acc['username']] = $user;
        }

        $pegawaiList = [
            ['guru1', '198501012010011001', '3457763664110012', '3203011501850001', 'Ustadz Ahmad Fauzi, S.Pd.I', 'Cianjur', '1985-01-15', 's1', 'PAI', '081220110001', 'ahmad.fauzi@miassaidiyyah.sch.id', 'gty', 'guru_mapel', 'Fiqih, Al-Qur’an Hadits & Bahasa Arab', 'SK/YAY/014/VII/2020', 'Guru Fiqih & Tahfidz', 'Pembina tahfidz dan pengajar mata pelajaran keagamaan.'],
            ['guru2', '198903122014022002', '6743767668210015', '3203015203890002', 'Ustadzah Nurul Hidayah, S.Pd', 'Cianjur', '1989-03-12', 's1', 'Bahasa Inggris', '081220110004', 'nurul.hidayah@miassaidiyyah.sch.id', 'gty', 'guru_mapel', 'Bahasa Inggris & Seni Budaya', 'SK/YAY/018/VII/2020', 'Guru Bahasa & Literasi', 'Pengampu pembelajaran bahasa dan pembina tim literasi.'],
            ['guru3', '198707202015011004', '2348765666110019', '3203012007870003', 'Ustadz Ridwan Kamil, S.Pd', 'Bogor', '1987-07-20', 's1', 'Pendidikan Jasmani', '081220110005', 'ridwan.kamil@miassaidiyyah.sch.id', 'pns', 'guru_mapel', 'PJOK & Kepramukaan', 'SK/YAY/019/VII/2020', 'Guru PJOK & Pembina Pramuka', 'Pembina kegiatan kebugaran jasmani dan kepramukaan siswa.'],
            ['walikelas1', '199002022015022001', '8854768669210023', '3203014202900004', 'Ustadzah Siti Aminah, S.Pd', 'Cianjur', '1990-02-02', 's1', 'PGMI', '081220110002', 'siti.aminah@miassaidiyyah.sch.id', 'gty', 'guru_kelas', 'Tematik Kelas 5A, Bahasa Indonesia & Matematika', 'SK/YAY/021/VII/2021', 'Wali Kelas 5A', 'Wali kelas 5A dengan fokus pada literasi dan pembiasaan karakter.'],
            ['walikelas2', '198805102016031003', '5542766667110034', '3203011005880005', 'Ustadz Hendra Wijaya, S.Pd', 'Sukabumi', '1988-05-10', 's2', 'Manajemen Pendidikan Islam', '081220110003', 'hendra.wijaya@miassaidiyyah.sch.id', 'gty', 'guru_kelas', 'Tematik Kelas 4B & IPAS', 'SK/YAY/029/VII/2022', 'Wali Kelas 4B', 'Wali kelas 4B dan pembina kegiatan sains sederhana.'],
            ['walikelas3', '199209142018022005', '9123770671210041', '3203015409920006', 'Ustadzah Fatimah Az-Zahra, S.Pd', 'Cianjur', '1992-09-14', 's1', 'PGMI', '081220110006', 'fatimah.zahra@miassaidiyyah.sch.id', 'gty', 'guru_kelas', 'Tematik Kelas 3A & Tahfidz Juz 30', 'SK/YAY/034/VII/2022', 'Wali Kelas 3A', 'Wali kelas 3A dan pendamping tahfidz harian.'],
            ['walikelas4', '198611252013011006', '7841764665110052', '3203012511860007', 'Ustadz Zainal Arifin, S.Pd.I', 'Cianjur', '1986-11-25', 's1', 'PAI', '081220110007', 'zainal.arifin@miassaidiyyah.sch.id', 'pns', 'guru_kelas', 'Tematik Kelas 6A & Fiqih', 'SK/YAY/012/VII/2019', 'Wali Kelas 6A', 'Wali kelas 6A dan pembimbing persiapan ujian akhir madrasah.'],
        ];

        $hasPasfotoPegawai = Schema::hasTable('pegawai') && Schema::hasColumn('pegawai', 'pasfoto_berkas_id');
        $hasFotoProfilPublik = Schema::hasTable('profil_guru_publik') && Schema::hasColumn('profil_guru_publik', 'foto_berkas_id');

        $pegawaiMap = [];
        foreach ($pegawaiList as $idx => [$uname, $nip, $nuptk, $nik, $nama, $tmpt, $tgl, $pend, $prodi, $hp, $email, $statKep, $jGtk, $mapel, $sk, $jabPub, $bio]) {
            $dataPegawai = [
                'nip' => $nip,
                'nuptk' => $nuptk,
                'nik' => $nik,
                'nama_lengkap' => $nama,
                'tempat_lahir' => $tmpt,
                'tanggal_lahir' => $tgl,
                'pendidikan_terakhir_id' => $refId('pendidikan_terakhir', $pend),
                'program_studi' => $prodi,
                'no_hp_wa' => $hp,
                'email' => $email,
                'alamat_domisili' => 'Kec. Cipanas, Kab. Cianjur, Jawa Barat',
                'status_kepegawaian_id' => $refId('status_kepegawaian', $statKep),
                'jenis_gtk_id' => $refId('jenis_gtk', $jGtk),
                'mata_pelajaran_diampu' => $mapel,
                'nomor_sk_pengangkatan' => $sk,
                'dihapus_pada' => null,
            ];

            if ($hasPasfotoPegawai) {
                $dataPegawai['pasfoto_berkas_id'] = null;
            }

            $pegawai = Pegawai::withTrashed()->updateOrCreate(
                ['pengguna_id' => $penggunaMap[$uname]->id],
                $dataPegawai
            );
            $pegawaiMap[$uname] = $pegawai;

            if (Schema::hasTable('profil_guru_publik')) {
                $profil = [
                    'pegawai_id' => $pegawai->id,
                    'jabatan_tampil' => $jabPub,
                    'bio_singkat' => $bio,
                    'urutan' => $idx + 1,
                ];
                if ($hasFotoProfilPublik) {
                    $profil['foto_berkas_id'] = null;
                }
                if (Schema::hasColumn('profil_guru_publik', 'nama_tampil')) {
                    $profil['nama_tampil'] = $nama;
                }
                if (Schema::hasColumn('profil_guru_publik', 'aktif')) {
                    $profil['aktif'] = true;
                }
                if (Schema::hasColumn('profil_guru_publik', 'tampil')) {
                    $profil['tampil'] = true;
                }
                ProfilGuruPublik::query()->updateOrCreate(['pegawai_id' => $pegawai->id], $profil);
            }
        }

        $rombels = [
            ['3A', 3, $pegawaiMap['walikelas3']->id],
            ['4B', 4, $pegawaiMap['walikelas2']->id],
            ['5A', 5, $pegawaiMap['walikelas1']->id],
            ['6A', 6, $pegawaiMap['walikelas4']->id],
        ];
        foreach ($rombels as [$namaRombel, $tingkat, $waliId]) {
            Rombel::query()->updateOrCreate(
                ['tahun_ajaran_id' => $taAktif->id, 'nama' => $namaRombel],
                ['tingkat' => $tingkat, 'wali_kelas_id' => $waliId]
            );
        }
    }
}
