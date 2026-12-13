<?php

namespace Tests\Feature;

use App\Models\Berkas;
use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\Referensi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProfilPegawaiTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('portalStaf')]
    public function test_staf_hanya_melihat_profil_dan_pasfoto_milik_akunnya(string $peran, string $prefix): void
    {
        Storage::fake('local');
        $pemilik = $this->akun($peran);
        $rekan = $this->akun($peran);
        $status = Referensi::create([
            'kelompok' => 'status_kepegawaian',
            'kode' => 'uji-'.Str::random(8),
            'label' => 'Guru Tetap Uji',
        ]);
        $pendidikan = Referensi::create([
            'kelompok' => 'pendidikan',
            'kode' => 'uji-'.Str::random(8),
            'label' => 'Sarjana Uji',
        ]);
        $nip = Str::random(18);
        $nipRekan = Str::random(18);
        $fotoPemilik = $this->pasfoto($pemilik, 'foto-pemilik');
        $fotoRekan = $this->pasfoto($rekan, 'foto-rekan');
        Pegawai::create([
            'pengguna_id' => $pemilik->id,
            'nama_lengkap' => 'Pegawai Pemilik Akun',
            'nip' => $nip,
            'status_kepegawaian_id' => $status->id,
            'pendidikan_terakhir_id' => $pendidikan->id,
            'pasfoto_berkas_id' => $fotoPemilik->id,
            'tempat_lahir' => 'Cipanas',
            'tanggal_lahir' => '1990-02-03',
            'jenis_kelamin' => 'P',
        ]);
        Pegawai::create([
            'pengguna_id' => $rekan->id,
            'nama_lengkap' => 'Pegawai Akun Lain',
            'nip' => $nipRekan,
            'pasfoto_berkas_id' => $fotoRekan->id,
        ]);

        $this->actingAs($pemilik)->withSession(['peran_aktif' => $peran]);
        $urlProfil = route($peran.'.profil.edit');
        $urlPasfoto = route($peran.'.profil.pasfoto');
        $this->get(route($peran.'.dashboard'))->assertOk()->assertSee('href="'.$urlProfil.'"', false);
        $this->get('/'.$prefix.'/profile?pegawai_id='.$rekan->pegawai()->firstOrFail()->id)
            ->assertOk()->assertSee('Pegawai Pemilik Akun')->assertSee($nip)
            ->assertSee('Guru Tetap Uji')->assertSee('Sarjana Uji')->assertSee('Cipanas, 03-02-1990')
            ->assertSee('Perempuan')->assertSee('Informasi Pribadi & Kontak Resmi')
            ->assertSee('src="'.$urlPasfoto.'"', false)
            ->assertSee('href="'.$urlProfil.'" class="sidebar-nav-item active"', false)
            ->assertDontSee('Pegawai Akun Lain')->assertDontSee($nipRekan);

        $foto = $this->get(route($peran.'.profil.pasfoto', ['pegawai_id' => $rekan->pegawai()->firstOrFail()->id]))
            ->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertStringContainsString('no-store', $foto->headers->get('Cache-Control'));
        $this->assertSame('foto-pemilik', $foto->streamedContent());

        $this->actingAs($rekan);
        $this->assertSame('foto-rekan', $this->get($urlPasfoto)->assertOk()->streamedContent());
    }

    public function test_humas_hanya_menandai_menu_profil_yang_sedang_dibuka(): void
    {
        $this->actingAs($this->akun('humas'))->withSession(['peran_aktif' => 'humas']);

        $profil = route('humas.profil.edit');
        $visiMisi = route('humas.profil-sekolah.edit');
        $this->assertSame(url('/humas/profile'), $profil);
        $this->assertSame(url('/humas/profil'), $visiMisi);

        $this->get($visiMisi)
            ->assertOk()
            ->assertSeeText('Kelola Profil & Visi Misi')
            ->assertSee('href="'.$visiMisi.'" class="sidebar-nav-item active"', false)
            ->assertDontSee('href="'.$profil.'" class="sidebar-nav-item active"', false);

        $this->get($profil)
            ->assertOk()
            ->assertSeeText('Informasi Pribadi & Kontak Resmi')
            ->assertSee('href="'.$profil.'" class="sidebar-nav-item active"', false)
            ->assertDontSee('href="'.$visiMisi.'" class="sidebar-nav-item active"', false);

        $this->put(route('humas.profil-sekolah.update'), ['misi' => ['Contoh misi madrasah']])
            ->assertRedirect($visiMisi);
    }

    public function test_profil_tetap_bisa_dibuka_saat_data_pegawai_atau_pasfoto_belum_tersedia(): void
    {
        Storage::fake('local');
        $guru = $this->akun('guru');
        $this->actingAs($guru)->withSession(['peran_aktif' => 'guru']);

        $this->get('/guru/profile')->assertOk()->assertSee('Pasfoto Pendidik')
            ->assertDontSee('src="'.route('guru.profil.pasfoto').'"', false);
        $this->get(route('guru.profil.pasfoto'))->assertNotFound();

        $foto = $this->pasfoto($guru, 'foto-hilang');
        Storage::disk('local')->delete($foto->path);
        Pegawai::create(['pengguna_id' => $guru->id, 'pasfoto_berkas_id' => $foto->id]);
        $this->get('/guru/profile')->assertOk()->assertSee('Pasfoto Pendidik')
            ->assertDontSee('src="'.route('guru.profil.pasfoto').'"', false);
        $this->get(route('guru.profil.pasfoto'))->assertNotFound();
    }

    public function test_operator_dapat_menautkan_data_pegawai_ke_akun_staf_non_guru(): void
    {
        $akunKeuangan = $this->akun('keuangan');
        $akunSiswa = $this->akun('siswa');
        $status = Referensi::create([
            'kelompok' => 'status_kepegawaian',
            'kode' => 'tetap',
            'label' => 'Pegawai Tetap',
        ]);
        $jenisGtk = Referensi::create([
            'kelompok' => 'jenis_gtk',
            'kode' => 'tendik',
            'label' => 'Tenaga Kependidikan',
        ]);
        $urlSimpan = route('operator.pegawai.store');
        $atribut = [
            'nama_lengkap' => 'Petugas Keuangan',
            'status_kepegawaian_id' => $status->id,
            'jenis_gtk_id' => $jenisGtk->id,
            'jenis_kelamin' => 'P',
        ];

        $this->actingAs($this->akun('operator'))->withSession(['peran_aktif' => 'operator']);
        $this->get(route('operator.pegawai.create'))->assertOk()->assertSee($akunKeuangan->username)
            ->assertDontSee($akunSiswa->username);
        $this->post($urlSimpan, $atribut + ['pengguna_id' => $akunSiswa->id])
            ->assertSessionHasErrors('pengguna_id');
        $this->post($urlSimpan, $atribut + ['pengguna_id' => $akunKeuangan->id])
            ->assertSessionHasNoErrors()
            ->assertRedirectToRoute('operator.pegawai.index');

        $this->actingAs($akunKeuangan)->withSession(['peran_aktif' => 'keuangan']);
        $this->get(route('keuangan.profil.edit'))->assertOk()
            ->assertSee('Petugas Keuangan')->assertSee('Pegawai Tetap')->assertSee('Perempuan');
    }

    #[DataProvider('portalStaf')]
    public function test_profil_dan_pasfoto_memerlukan_login_dan_peran_yang_sesuai(string $peran, string $prefix): void
    {
        $this->get('/'.$prefix.'/profile')->assertRedirectToRoute('login');
        $this->get(route($peran.'.profil.pasfoto'))->assertRedirectToRoute('login');

        $this->actingAs($this->akun('siswa'))->withSession(['peran_aktif' => 'siswa']);
        $this->get('/'.$prefix.'/profile')->assertForbidden();
        $this->get(route($peran.'.profil.pasfoto'))->assertForbidden();
    }

    public static function portalStaf(): array
    {
        return [
            'Guru' => ['guru', 'guru'],
            'Humas' => ['humas', 'humas'],
            'Kepala Sekolah' => ['kepala', 'kepala-sekolah'],
            'Keuangan' => ['keuangan', 'keuangan'],
            'Operator' => ['operator', 'operator'],
            'Pustakawan' => ['pustakawan', 'perpustakaan'],
            'Wali Kelas' => ['wali_kelas', 'wali-kelas'],
        ];
    }

    private function akun(string $kodePeran): Pengguna
    {
        $akun = Pengguna::create([
            'username' => (string) Str::uuid(),
            'password_hash' => Str::random(),
            'jenis_akun' => $kodePeran === 'siswa' ? 'siswa' : 'staf',
        ]);
        $peran = Peran::firstOrCreate(['kode' => $kodePeran], ['nama' => ucfirst($kodePeran)]);
        $akun->peran()->attach($peran->id);

        return $akun;
    }

    private function pasfoto(Pengguna $akun, string $isi): Berkas
    {
        $path = 'pasfoto/uji/'.Str::uuid().'.png';
        Storage::disk('local')->put($path, $isi);

        return Berkas::create([
            'nama_asli' => 'pasfoto.png',
            'path' => $path,
            'mime' => 'image/png',
            'ukuran_byte' => strlen($isi),
            'diunggah_oleh' => $akun->id,
        ]);
    }
}
