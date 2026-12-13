<?php

namespace Tests\Feature;

use App\Models\Berkas;
use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\Referensi;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProfilGuruTest extends TestCase
{
    use DatabaseTransactions;

    public function test_jenis_kelamin_yang_disimpan_operator_tampil_di_profil_guru(): void
    {
        $operator = $this->akun('operator');
        $guruL = $this->akun('guru');
        $guruP = $this->akun('guru');
        $status = Referensi::create(['kelompok' => 'status_kepegawaian', 'kode' => 'uji-'.Str::random(8), 'label' => 'Guru Tetap Uji']);
        $jenisGtk = Referensi::create(['kelompok' => 'jenis_gtk', 'kode' => 'uji-'.Str::random(8), 'label' => 'Guru Kelas Uji']);
        $isian = ['status_kepegawaian_id' => $status->id, 'jenis_gtk_id' => $jenisGtk->id];

        $this->actingAs($operator)->withSession(['peran_aktif' => 'operator']);
        $this->get(route('operator.pegawai.create'))->assertOk()
            ->assertSee('name="jenis_kelamin" value="L"', false)
            ->assertSee('name="jenis_kelamin" value="P"', false);

        foreach (['L' => $guruL, 'P' => $guruP] as $nilai => $guru) {
            $this->post(route('operator.pegawai.store'), $isian + [
                'pengguna_id' => $guru->id, 'nama_lengkap' => 'Guru Contoh '.$nilai, 'jenis_kelamin' => $nilai,
            ])->assertRedirectToRoute('operator.pegawai.index');
            $this->assertDatabaseHas('pegawai', ['pengguna_id' => $guru->id, 'jenis_kelamin' => $nilai]);
            $this->get(route('operator.pegawai.edit', $guru->pegawai()->firstOrFail()))
                ->assertOk()->assertSee('name="jenis_kelamin" value="'.$nilai.'" checked', false);
        }
        $this->get(route('operator.pegawai.index'))->assertOk()->assertSee('Guru Contoh L')->assertSee('Guru Contoh P');

        foreach ([[$guruL, 'Laki-laki'], [$guruP, 'Perempuan']] as [$guru, $label]) {
            $this->actingAs($guru)->withSession(['peran_aktif' => 'guru']);
            $this->get('/guru/profile')->assertOk()
                ->assertSeeInOrder(['<dt>Jenis Kelamin</dt>', '<dd>'.$label.'</dd>'], false);
        }

        $pegawai = $guruL->pegawai()->firstOrFail();
        $ubah = $isian + ['nama_lengkap' => 'Guru Contoh L'];
        $this->put(route('operator.pegawai.update', $pegawai), $ubah + ['jenis_kelamin' => 'P'])->assertForbidden();

        $this->actingAs($operator)->withSession(['peran_aktif' => 'operator']);
        $this->put(route('operator.pegawai.update', $pegawai), $ubah + ['jenis_kelamin' => 'X'])
            ->assertSessionHasErrors('jenis_kelamin');
        $this->assertDatabaseHas('pegawai', ['id' => $pegawai->id, 'jenis_kelamin' => 'L']);
        $this->put(route('operator.pegawai.update', $pegawai), $ubah + ['jenis_kelamin' => 'P'])
            ->assertRedirectToRoute('operator.pegawai.index');
        $this->assertDatabaseHas('pegawai', ['id' => $pegawai->id, 'jenis_kelamin' => 'P']);
        $this->get(route('operator.pegawai.edit', $pegawai))->assertOk()
            ->assertSee('name="jenis_kelamin" value="P" checked', false)
            ->assertDontSee('name="jenis_kelamin" value="L" checked', false);
        $this->put(route('operator.pegawai.update', $pegawai), $ubah)->assertRedirectToRoute('operator.pegawai.index');
        $this->assertDatabaseHas('pegawai', ['id' => $pegawai->id, 'jenis_kelamin' => 'P']);

        $this->actingAs($guruL)->withSession(['peran_aktif' => 'guru']);
        $this->get('/guru/profile')->assertOk()
            ->assertSeeInOrder(['<dt>Jenis Kelamin</dt>', '<dd>Perempuan</dd>'], false);
    }

    public function test_guru_hanya_melihat_profil_dan_pasfoto_milik_akunnya(): void
    {
        Storage::fake('local');
        $guru = $this->akun('guru');
        $rekan = $this->akun('guru');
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
        $fotoGuru = $this->pasfoto($guru, 'foto-guru');
        $fotoRekan = $this->pasfoto($rekan, 'foto-rekan');
        Pegawai::create([
            'pengguna_id' => $guru->id,
            'nama_lengkap' => 'Guru Pemilik Akun',
            'nip' => $nip,
            'status_kepegawaian_id' => $status->id,
            'pendidikan_terakhir_id' => $pendidikan->id,
            'pasfoto_berkas_id' => $fotoGuru->id,
            'tempat_lahir' => 'Cipanas',
            'tanggal_lahir' => '1990-02-03',
        ]);
        Pegawai::create([
            'pengguna_id' => $rekan->id,
            'nama_lengkap' => 'Guru Pemilik Akun Lain',
            'nip' => $nipRekan,
            'pasfoto_berkas_id' => $fotoRekan->id,
        ]);

        $this->actingAs($guru)->withSession(['peran_aktif' => 'guru']);
        $this->get('/guru/profile?pegawai_id='.$rekan->pegawai()->firstOrFail()->id)
            ->assertOk()->assertSee('Guru Pemilik Akun')->assertSee($nip)
            ->assertSee('Guru Tetap Uji')->assertSee('Sarjana Uji')->assertSee('Cipanas, 03-02-1990')
            ->assertSee('src="'.route('guru.profil.pasfoto').'"', false)
            ->assertDontSee('Guru Pemilik Akun Lain')->assertDontSee($nipRekan);

        $foto = $this->get(route('guru.profil.pasfoto', ['pegawai_id' => $rekan->pegawai()->firstOrFail()->id]))
            ->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertStringContainsString('no-store', $foto->headers->get('Cache-Control'));
        $this->assertSame('foto-guru', $foto->streamedContent());

        $this->actingAs($rekan);
        $this->assertSame('foto-rekan', $this->get(route('guru.profil.pasfoto'))->assertOk()->streamedContent());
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
            ->assertSeeInOrder(['<dt>Jenis Kelamin</dt>', '<dd>—</dd>'], false)
            ->assertDontSee('src="'.route('guru.profil.pasfoto').'"', false);
        $this->get(route('guru.profil.pasfoto'))->assertNotFound();
    }

    public function test_profil_dan_pasfoto_memerlukan_login_dan_peran_guru(): void
    {
        $this->get('/guru/profile')->assertRedirectToRoute('login');
        $this->get(route('guru.profil.pasfoto'))->assertRedirectToRoute('login');

        $this->actingAs($this->akun('siswa'))->withSession(['peran_aktif' => 'siswa']);
        $this->get('/guru/profile')->assertForbidden();
        $this->get(route('guru.profil.pasfoto'))->assertForbidden();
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
