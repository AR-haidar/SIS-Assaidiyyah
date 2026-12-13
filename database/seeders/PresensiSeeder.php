<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\PresensiPegawai;
use App\Models\PresensiSiswa;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class PresensiSeeder extends Seeder
{
    public function run(): void
    {
        DatabaseSeeder::requireDemoRun();

        $pencatatId = Pengguna::query()->where('username', 'walikelas1')->value('id')
            ?? Pengguna::query()->value('id');
        $validatorId = Pengguna::query()->where('username', 'operator1')->value('id')
            ?? $pencatatId;

        if ($pencatatId === null) {
            return;
        }

        $siswas = Siswa::query()->orderBy('id')->get();
        $pegawais = Pegawai::query()->orderBy('id')->get();
        $polaStatus = ['hadir', 'hadir', 'hadir', 'izin', 'hadir', 'sakit', 'hadir', 'alpa', 'hadir', 'hadir'];

        for ($hari = 0; $hari < 10; $hari++) {
            $tanggal = now()->subDays($hari)->toDateString();

            foreach ($siswas as $idx => $siswa) {
                $status = $polaStatus[($idx + $hari) % count($polaStatus)];
                PresensiSiswa::query()->updateOrCreate(
                    ['siswa_id' => $siswa->id, 'tanggal' => $tanggal],
                    [
                        'status' => $status,
                        'keterangan' => match ($status) {
                            'izin' => 'Izin keperluan keluarga',
                            'sakit' => 'Sakit / istirahat di rumah',
                            'alpa' => 'Tanpa keterangan',
                            default => null,
                        },
                        'dicatat_oleh' => $pencatatId,
                    ]
                );
            }

            foreach ($pegawais as $pIdx => $pegawai) {
                $statusPgw = ($hari === 2 && $pIdx === 1) ? 'izin_tugas_luar' : (($hari === 5 && $pIdx === 2) ? 'sakit' : 'hadir');
                PresensiPegawai::query()->updateOrCreate(
                    ['pegawai_id' => $pegawai->id, 'tanggal' => $tanggal],
                    [
                        'status' => $statusPgw,
                        'keterangan' => match ($statusPgw) {
                            'izin_tugas_luar' => 'Tugas dinas / koordinasi madrasah',
                            'sakit' => 'Izin sakit',
                            default => 'Hadir tepat waktu',
                        },
                        'status_validasi' => $hari === 0 ? 'menunggu' : 'valid',
                        'divalidasi_oleh' => $hari === 0 ? null : $validatorId,
                        'divalidasi_pada' => $hari === 0 ? null : now()->subDays($hari),
                        'sumber' => 'manual',
                    ]
                );
            }
        }
    }
}
