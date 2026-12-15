<?php

namespace Tests\Feature\L4;

use App\Enums\JenisAkun;
use App\Enums\StatusPresensiPegawai;
use App\Enums\StatusValidasiPresensi;
use App\Enums\SumberPresensi;
use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RekapAbsensiGuruTest extends TestCase
{
    use RefreshDatabase;

    public function test_jam_masuk_yang_valid_muncul_di_rekap_dan_riwayat_sesuai_periode(): void
    {
        $guru = $this->buatAkun('guru');
        $operator = $this->buatAkun('operator');
        $keuangan = $this->buatAkun('keuangan');
        $pegawai = Pegawai::query()->create([
            'pengguna_id' => $guru->id,
            'nik' => '3203010000000010',
            'nama_lengkap' => 'Guru Uji Waktu',
        ]);

        $catatan = [
            'tanggal' => '2026-11-23',
            'status' => StatusPresensiPegawai::Hadir->value,
        ];

        $this->actingAs($guru)
            ->withSession(['peran_aktif' => 'guru'])
            ->post(route('guru.presensi.pegawai.store'), $catatan + ['jam_masuk' => '07:18'])
            ->assertSessionHasNoErrors();

        $this->post(route('guru.presensi.pegawai.store'), $catatan)
            ->assertSessionHasNoErrors();

        $presensi = $pegawai->presensi()->sole();
        $this->assertSame('07:18', substr($presensi->jam_masuk, 0, 5));

        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->post(route('operator.presensi-pegawai.validasi', $presensi), [
                'status_validasi' => StatusValidasiPresensi::Valid->value,
            ])
            ->assertSessionHasNoErrors();

        $atributHadir = [
            'status' => StatusPresensiPegawai::Hadir,
            'sumber' => SumberPresensi::Manual,
        ];
        $pegawai->presensi()->create($atributHadir + [
            'tanggal' => '2026-11-20',
            'status_validasi' => StatusValidasiPresensi::Valid,
        ]);
        $pegawai->presensi()->create($atributHadir + [
            'tanggal' => '2026-11-24',
            'jam_masuk' => '08:21',
            'status_validasi' => StatusValidasiPresensi::Menunggu,
        ]);
        $pegawai->presensi()->create($atributHadir + [
            'tanggal' => '2026-12-01',
            'jam_masuk' => '08:46',
            'status_validasi' => StatusValidasiPresensi::Valid,
        ]);

        $this->actingAs($keuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.rekap_absensi_guru.index', [
                'bulan' => 11,
                'tahun' => 2026,
                'guru' => $pegawai->id,
            ]))
            ->assertOk()
            ->assertViewHas('rekap', fn ($rekap) => substr($rekap->first()->jam_masuk_terakhir, 0, 5) === '07:18')
            ->assertViewHas('riwayat', fn ($riwayat) => $riwayat->count() === 2 && $riwayat->last()->jam_masuk === null)
            ->assertSee('07:18 WIB')
            ->assertDontSee('08:21 WIB')
            ->assertDontSee('08:46 WIB');
    }

    private function buatAkun(string $kode): Pengguna
    {
        $peran = Peran::query()->firstOrCreate(['kode' => $kode], ['nama' => ucfirst($kode)]);
        $pengguna = Pengguna::query()->create([
            'username' => $kode.'_uji_waktu',
            'password_hash' => Hash::make('password123'),
            'jenis_akun' => JenisAkun::Staf,
            'nama_lengkap' => ucfirst($kode).' Uji Waktu',
            'aktif' => true,
        ]);
        $pengguna->peran()->attach($peran);

        return $pengguna;
    }
}
