<?php

namespace Tests\Feature\L6;

use App\Enums\JenisAkun;
use App\Enums\JenisKelamin;
use App\Enums\StatusDataSiswa;
use App\Enums\StatusPresensiPegawai;
use App\Enums\StatusPresensiSiswa;
use App\Models\LogAktivitas;
use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\SiswaRombel;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HardeningKeamananTest extends TestCase
{
    use RefreshDatabase;

    private function buatPenggunaDenganPeran(string $kodePeran, string $username): Pengguna
    {
        $peran = Peran::query()->firstOrCreate(
            ['kode' => $kodePeran],
            ['nama' => ucfirst(str_replace('_', ' ', $kodePeran))],
        );

        $jenisAkun = $kodePeran === 'siswa' ? JenisAkun::Siswa : JenisAkun::Staf;

        $pengguna = Pengguna::query()->create([
            'username' => $username,
            'password_hash' => Hash::make('password123'),
            'jenis_akun' => $jenisAkun,
            'nama_lengkap' => 'Pengguna '.$username,
            'aktif' => true,
        ]);

        $pengguna->peran()->syncWithoutDetaching([$peran->getKey()]);

        return $pengguna;
    }

    public function test_pengguna_terautentikasi_tanpa_peran_aktif_diarahkan_ke_pilih_peran(): void
    {
        $operator = $this->buatPenggunaDenganPeran('operator', 'operator_tanpa_sesi');

        $this->actingAs($operator)
            ->get('/operator/pengumuman')
            ->assertRedirect(route('peran.pilih'));
    }

    public function test_akses_lintas_portal_ditolak_dengan_403(): void
    {
        $keuangan = $this->buatPenggunaDenganPeran('keuangan', 'keuangan_test');
        $siswa = $this->buatPenggunaDenganPeran('siswa', 'siswa_test');

        $this->actingAs($keuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get('/operator/pengumuman')
            ->assertForbidden();

        $this->actingAs($siswa)
            ->withSession(['peran_aktif' => 'siswa'])
            ->get('/humas/prestasi')
            ->assertForbidden();
    }

    public function test_validasi_file_impor_excel_menolak_ekstensi_tidak_diizinkan(): void
    {
        $operator = $this->buatPenggunaDenganPeran('operator', 'operator_validasi_file');
        $fileTidakValid = UploadedFile::fake()->create('script.php', 10, 'text/plain');

        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->post('/operator/impor/siswa', [
                'file' => $fileTidakValid,
            ])
            ->assertSessionHasErrors('file');
    }

    public function test_aksi_penerbitan_pengumuman_mencatat_log_aktivitas(): void
    {
        $operator = $this->buatPenggunaDenganPeran('operator', 'operator_audit_log');

        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->post('/operator/pengumuman', [
                'judul' => 'Pengumuman Audit Keamanan',
                'kategori' => 'pengumuman',
                'nomor_surat' => '421.2/099/MI-ASS',
                'tanggal_terbit' => '2026-11-24',
                'sasaran' => 'Semua Guru & Staf',
                'isi' => 'Uji pencatatan log aktivitas saat menerbitkan pengumuman.',
                'status' => 'terbit',
            ])
            ->assertRedirect(route('operator.pengumuman.index'));

        $this->assertDatabaseHas('log_aktivitas', [
            'pengguna_id' => $operator->getKey(),
            'modul' => 'pengumuman',
        ]);

        $this->assertGreaterThan(0, LogAktivitas::query()->count());
    }

    public function test_pegawai_biasa_ditolak_mencatat_presensi_untuk_pegawai_lain(): void
    {
        $peranGuru = Peran::query()->firstOrCreate(['kode' => 'guru'], ['nama' => 'Guru']);

        $guruPengirim = Pengguna::query()->create([
            'username' => 'guru_scope_a',
            'password_hash' => Hash::make('password123'),
            'jenis_akun' => JenisAkun::Staf,
            'nama_lengkap' => 'Guru Scope A',
            'aktif' => true,
        ]);
        $guruPengirim->peran()->syncWithoutDetaching([$peranGuru->getKey()]);

        $guruTarget = Pengguna::query()->create([
            'username' => 'guru_scope_b',
            'password_hash' => Hash::make('password123'),
            'jenis_akun' => JenisAkun::Staf,
            'nama_lengkap' => 'Guru Scope B',
            'aktif' => true,
        ]);
        $guruTarget->peran()->syncWithoutDetaching([$peranGuru->getKey()]);

        Pegawai::query()->create([
            'pengguna_id' => $guruPengirim->getKey(),
            'nik' => '3203011010101001',
            'nama_lengkap' => 'Pegawai Scope A',
        ]);

        $pegawaiLain = Pegawai::query()->create([
            'pengguna_id' => $guruTarget->getKey(),
            'nik' => '3203011010101002',
            'nama_lengkap' => 'Pegawai Scope B',
        ]);

        $this->actingAs($guruPengirim)
            ->withSession(['peran_aktif' => 'guru'])
            ->post(route('guru.presensi.pegawai.store'), [
                'pegawai_id' => $pegawaiLain->getKey(),
                'tanggal' => '2026-11-30',
                'status' => StatusPresensiPegawai::Hadir->value,
            ])
            ->assertStatus(403);

        $this->assertDatabaseMissing('presensi_pegawai', [
            'pegawai_id' => $pegawaiLain->getKey(),
            'tanggal' => '2026-11-30',
        ]);
    }

    public function test_wali_kelas_ditolak_mencatat_presensi_siswa_di_luar_rombel_binaan(): void
    {
        $peranWaliKelas = Peran::query()->firstOrCreate(['kode' => 'wali_kelas'], ['nama' => 'Wali Kelas']);

        $waliUser = Pengguna::query()->create([
            'username' => 'wali_scope_test',
            'password_hash' => Hash::make('password123'),
            'jenis_akun' => JenisAkun::Staf,
            'nama_lengkap' => 'Wali Kelas Uji',
            'aktif' => true,
        ]);
        $waliUser->peran()->syncWithoutDetaching([$peranWaliKelas->getKey()]);

        $pegawaiWali = Pegawai::query()->create([
            'pengguna_id' => $waliUser->getKey(),
            'nik' => '3203012020202001',
            'nama_lengkap' => 'Pegawai Wali Uji',
        ]);

        $ta = TahunAjaran::query()->create([
            'kode' => '2026/2027',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2027-06-30',
            'aktif' => true,
        ]);

        $rombelBinaan = Rombel::query()->create([
            'tahun_ajaran_id' => $ta->getKey(),
            'tingkat' => 1,
            'nama' => '1A',
            'wali_kelas_id' => $pegawaiWali->getKey(),
        ]);

        $rombelLain = Rombel::query()->create([
            'tahun_ajaran_id' => $ta->getKey(),
            'tingkat' => 1,
            'nama' => '1B',
        ]);

        $siswaBinaan = Siswa::query()->create([
            'nama_lengkap' => 'Siswa Kelas 1A',
            'nisn' => '3333333333',
            'nik' => '3203013333333333',
            'jenis_kelamin' => JenisKelamin::L,
            'status_data' => StatusDataSiswa::Terverifikasi,
        ]);

        $siswaLuarRombel = Siswa::query()->create([
            'nama_lengkap' => 'Siswa Kelas 1B',
            'nisn' => '4444444444',
            'nik' => '3203014444444444',
            'jenis_kelamin' => JenisKelamin::P,
            'status_data' => StatusDataSiswa::Terverifikasi,
        ]);

        SiswaRombel::query()->create(['siswa_id' => $siswaBinaan->getKey(), 'rombel_id' => $rombelBinaan->getKey()]);
        SiswaRombel::query()->create(['siswa_id' => $siswaLuarRombel->getKey(), 'rombel_id' => $rombelLain->getKey()]);

        $tanggal = '2026-12-01';

        $this->actingAs($waliUser)
            ->withSession(['peran_aktif' => 'wali_kelas'])
            ->post(route('wali_kelas.presensi.siswa.store'), [
                'tanggal' => $tanggal,
                'presensi' => [
                    ['siswa_id' => $siswaBinaan->getKey(), 'status' => StatusPresensiSiswa::Hadir->value],
                    ['siswa_id' => $siswaLuarRombel->getKey(), 'status' => StatusPresensiSiswa::Alpa->value],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHasErrors(['presensi' => 'Terdapat siswa di luar kelas binaan Anda.']);

        $this->assertDatabaseMissing('presensi_siswa', [
            'siswa_id' => $siswaBinaan->getKey(),
            'tanggal' => $tanggal,
        ]);

        $this->assertDatabaseMissing('presensi_siswa', [
            'siswa_id' => $siswaLuarRombel->getKey(),
            'tanggal' => $tanggal,
        ]);
    }
}
