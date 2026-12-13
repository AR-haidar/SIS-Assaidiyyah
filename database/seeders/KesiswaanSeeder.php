<?php

namespace Database\Seeders;

use App\Enums\JenisAkun;
use App\Enums\JenisKelamin;
use App\Enums\StatusDataSiswa;
use App\Models\Berkas;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\PermohonanPerubahanData;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class KesiswaanSeeder extends Seeder
{
    public function run(): void
    {
        DatabaseSeeder::requireDemoRun();

        $peranSiswaId = Peran::query()->where('kode', 'siswa')->value('id');
        $taAktifId = TahunAjaran::query()->where('aktif', true)->value('id');
        $rombels = Rombel::query()->where('tahun_ajaran_id', $taAktifId)->get()->keyBy('nama');
        $berkasId = Berkas::query()->value('id');

        $refId = fn (string $kelompok, string $kode) => Referensi::query()
            ->where('kelompok', $kelompok)
            ->where('kode', $kode)
            ->value('id');

        $pinSiswa = Hash::make('123456');

        $namaDepanL = ['Muhammad', 'Ahmad', 'Fathan', 'Azka', 'Rayhan', 'Zaki', 'Faris', 'Alif', 'Danish', 'Rafi', 'Naufal', 'Hafiz'];
        $namaBelakangL = ['Pratama', 'Al-Farizi', 'Hakim', 'Saputra', 'Maulana', 'Firdaus', 'Firmansyah', 'Ramadhan', 'Hidayat', 'Nugraha', 'Kurniawan', 'Wijaya'];
        $namaDepanP = ['Aisyah', 'Nayla', 'Zahra', 'Khairunnisa', 'Salma', 'Nabila', 'Salsabila', 'Humaira', 'Afifah', 'Tsabita', 'Jasmine', 'Alisha'];
        $namaBelakangP = ['Ramadhani', 'Putri', 'Sari', 'Lestari', 'Maharani', ' Azzahra', 'Kamila', 'Safitri', 'Ananda', 'Rahmawati', 'Nuraini', 'Fauziah'];

        $urutanRombel = ['5A', '4B', '3A', '6A'];
        $firstEntry = null;
        $secondEntry = null;

        for ($i = 1; $i <= 24; $i++) {
            $isLaki = $i % 2 === 1;
            $nisn = str_pad((string) (12345677 + $i), 10, '0', STR_PAD_LEFT);
            $nis = '2026'.str_pad((string) $i, 3, '0', STR_PAD_LEFT);
            $nik = '320301'.($isLaki ? '12' : '52').'0516'.str_pad((string) $i, 4, '0', STR_PAD_LEFT);

            if ($isLaki) {
                $idxL = intdiv($i - 1, 2);
                $namaLengkap = $namaDepanL[$idxL % count($namaDepanL)].' '.$namaBelakangL[$idxL % count($namaBelakangL)];
                $jk = JenisKelamin::L;
            } else {
                $idxP = intdiv($i - 2, 2);
                $namaLengkap = $namaDepanP[$idxP % count($namaDepanP)].' '.trim($namaBelakangP[$idxP % count($namaBelakangP)]);
                $jk = JenisKelamin::P;
            }

            $kodeRombel = $urutanRombel[($i - 1) % count($urutanRombel)];
            $rombel = $rombels->get($kodeRombel);

            $user = Pengguna::withTrashed()->firstOrCreate(
                ['username' => $nisn],
                [
                    'password_hash' => $pinSiswa,
                    'jenis_akun' => JenisAkun::Siswa,
                    'nama_lengkap' => $namaLengkap,
                    'aktif' => true,
                    'dihapus_pada' => null,
                ]
            );
            if ($user->wasRecentlyCreated && $peranSiswaId !== null) {
                $user->peran()->sync([$peranSiswaId]);
            }

            $siswa = Siswa::withTrashed()->firstOrCreate(
                ['nisn' => $nisn],
                [
                    'pengguna_id' => $user->id,
                    'nis' => $nis,
                    'nik' => $nik,
                    'nama_lengkap' => $namaLengkap,
                    'tempat_lahir' => $i % 3 === 0 ? 'Bandung' : 'Cianjur',
                    'tanggal_lahir' => sprintf('2016-%02d-%02d', (($i - 1) % 12) + 1, (($i * 2) % 27) + 1),
                    'jenis_kelamin' => $jk,
                    'alamat' => 'Kp. Cibodas RT '.str_pad((string) (($i % 6) + 1), 2, '0', STR_PAD_LEFT).' RW 04, Cipanas, Cianjur',
                    'tahun_masuk' => 2022 + ($i % 3),
                    'status_masuk_id' => $refId('status_masuk', $i % 5 === 0 ? 'pindahan' : 'baru'),
                    'status_kesiswaan_id' => $refId('status_kesiswaan', 'aktif'),
                    'status_data' => $i % 4 === 0 ? StatusDataSiswa::Draft : StatusDataSiswa::Terverifikasi,
                    'nama_ayah' => 'Bapak '.explode(' ', $namaLengkap)[1] ?? 'Hidayat',
                    'nik_ayah' => '320301100282'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'pekerjaan_ayah_id' => $refId('pekerjaan', ['wiraswasta', 'karyawan_swasta', 'pns_tni_polri'][$i % 3]),
                    'nama_ibu' => 'Ibu '.explode(' ', $namaLengkap)[0],
                    'nik_ibu' => '320301450384'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'no_whatsapp_orang_tua' => '08132100'.str_pad((string) (100 + $i), 4, '0', STR_PAD_LEFT),
                    'dihapus_pada' => null,
                ]
            );

            if ($rombel && Schema::hasTable('siswa_rombel')) {
                DB::table('siswa_rombel')->updateOrInsert(
                    ['siswa_id' => $siswa->id, 'rombel_id' => $rombel->id],
                    []
                );
            }

            if ($berkasId !== null && Schema::hasTable('berkas_siswa')) {
                DB::table('berkas_siswa')->updateOrInsert(
                    ['siswa_id' => $siswa->id, 'jenis' => 'pasfoto'],
                    ['berkas_id' => $berkasId]
                );
            }

            if ($firstEntry === null) {
                $firstEntry = ['siswa' => $siswa, 'user' => $user];
            } elseif ($secondEntry === null) {
                $secondEntry = ['siswa' => $siswa, 'user' => $user];
            }
        }

        if (Schema::hasTable('permohonan_perubahan_data')) {
            if ($firstEntry !== null) {
                PermohonanPerubahanData::query()->firstOrCreate(
                    ['siswa_id' => $firstEntry['siswa']->id, 'keterangan' => 'Pembaruan nomor WhatsApp orang tua dan alamat RT/RW.'],
                    ['diajukan_oleh' => $firstEntry['user']->id, 'status' => 'diajukan', 'diajukan_pada' => now()->subDay()]
                );
            }
            if ($secondEntry !== null) {
                PermohonanPerubahanData::query()->firstOrCreate(
                    ['siswa_id' => $secondEntry['siswa']->id, 'keterangan' => 'Perbaikan penulisan gelar/nama ayah pada data pokok siswa.'],
                    ['diajukan_oleh' => $secondEntry['user']->id, 'status' => 'selesai', 'diajukan_pada' => now()->subDays(4), 'diubah_pada' => now()->subDays(2)]
                );
            }
        }
    }
}
