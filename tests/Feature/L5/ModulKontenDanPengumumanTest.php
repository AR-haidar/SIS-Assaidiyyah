<?php

namespace Tests\Feature\L5;

use App\Enums\JenisAkun;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use App\Models\Peran;
use App\Models\PrestasiSekolah;
use App\Models\ProfilGuruPublik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ModulKontenDanPengumumanTest extends TestCase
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

    public function test_beranda_publik_menampilkan_prestasi_dan_profil_guru_aktif(): void
    {
        PrestasiSekolah::query()->create([
            'judul' => 'Juara 1 Tahfidz Tingkat Kabupaten',
            'kategori' => 'Keagamaan',
            'tingkat' => 'Kabupaten',
            'tahun' => '2026',
            'urutan' => 1,
            'aktif' => true,
        ]);

        ProfilGuruPublik::query()->create([
            'nama_tampil' => 'Ustadz Ahmad, S.Pd.I',
            'jabatan_tampil' => 'Guru Tahfidz',
            'bio_singkat' => 'Membina hafalan santri secara terstruktur.',
            'urutan' => 1,
            'aktif' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Juara 1 Tahfidz Tingkat Kabupaten')
            ->assertSee('Ustadz Ahmad, S.Pd.I');
    }

    public function test_humas_dapat_mengelola_prestasi_dan_profil_guru_serta_diblokir_dari_portal_operator(): void
    {
        Storage::fake('public');
        $humas = $this->buatPenggunaDenganPeran('humas', 'humas_test');

        $this->actingAs($humas)
            ->withSession(['peran_aktif' => 'humas'])
            ->get('/humas/prestasi')
            ->assertOk();

        $dataPrestasi = [
            'judul' => 'Juara 2 Olimpiade Sains',
            'kategori' => 'Akademik',
            'tingkat' => 'Provinsi',
            'tanggal' => '2025-08-15',
        ];

        $this->get(route('humas.prestasi.create'))
            ->assertOk()
            ->assertSee('Peraih Prestasi')
            ->assertDontSee('Status Publikasi ke Landing Page');
        $this->post(route('humas.prestasi.store'), $dataPrestasi + [
            'peraih' => 'Tim Sains Madrasah',
            'keterangan_peraih' => 'Kelas VI-A',
            'foto' => UploadedFile::fake()->image('lomba-sains.jpg'),
            'simpan_draf' => '1',
        ])->assertRedirect(route('humas.prestasi.index'));
        $prestasi = PrestasiSekolah::query()->where('judul', $dataPrestasi['judul'])->firstOrFail();
        $this->assertDatabaseHas('prestasi_sekolah', [
            'id' => $prestasi->id,
            'peraih' => 'Tim Sains Madrasah',
            'keterangan_peraih' => 'Kelas VI-A',
            'tahun' => 2025,
            'aktif' => false,
        ]);
        $this->get(route('humas.prestasi.edit', $prestasi))
            ->assertOk()
            ->assertSee('Status Publikasi ke Landing Page')
            ->assertSee('Tim Sains Madrasah');
        $urlFoto = route('humas.prestasi.foto', $prestasi);
        $this->get(route('humas.prestasi.index', ['q' => 'Tim Sains', 'aktif' => '0']))
            ->assertOk()
            ->assertSee('Tim Sains Madrasah')
            ->assertSee('Kelas VI-A')
            ->assertSee($urlFoto);
        $this->get($urlFoto)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');
        $this->put(route('humas.prestasi.update', $prestasi), $dataPrestasi + [
            'peraih' => 'Tim Olimpiade Sains',
            'keterangan_peraih' => 'Kelas VI-B',
            'aktif' => '1',
        ])->assertRedirect(route('humas.prestasi.index'));
        $this->assertDatabaseHas('prestasi_sekolah', [
            'id' => $prestasi->id,
            'peraih' => 'Tim Olimpiade Sains',
            'keterangan_peraih' => 'Kelas VI-B',
            'tahun' => 2025,
            'aktif' => true,
        ]);

        $this->actingAs($humas)
            ->withSession(['peran_aktif' => 'humas'])
            ->get('/humas/guru/tambah')
            ->assertOk()
            ->assertDontSee('Status Visibilitas');

        $dataGuru = [
            'nama_tampil' => 'Ustadzah Fatimah, S.Pd',
            'jabatan_tampil' => 'Guru Bahasa Arab',
            'bio_singkat' => 'Pengajar bahasa Arab komunikatif.',
            'urutan' => 1,
        ];

        $this->post('/humas/guru', $dataGuru)->assertSessionHasErrors('foto');
        $this->post('/humas/guru', $dataGuru + ['saveMode' => 'Draft'])
            ->assertRedirect(route('humas.guru.index'));

        $profil = ProfilGuruPublik::query()->where('nama_tampil', $dataGuru['nama_tampil'])->firstOrFail();
        $this->assertFalse($profil->aktif);
        $this->get(route('humas.guru.edit', $profil))->assertOk()->assertSee('Status Visibilitas');

        $urlEdit = route('humas.guru.update', $profil);
        $dataTerbit = $dataGuru + ['aktif' => '1'];
        $this->put($urlEdit, $dataTerbit)->assertSessionHasErrors('foto');
        $this->patch(route('humas.guru.visibilitas', $profil), ['aktif' => '1'])->assertSessionHasErrors('foto');
        $this->assertFalse($profil->refresh()->aktif);

        $this->put($urlEdit, $dataTerbit + ['foto' => UploadedFile::fake()->image('profil.jpg')])
            ->assertRedirect(route('humas.guru.index'))
            ->assertSessionHasNoErrors();
        $this->assertTrue($profil->refresh()->aktif);
        Storage::disk('public')->assertExists($profil->foto->path);

        $this->put($urlEdit, $dataTerbit)
            ->assertRedirect(route('humas.guru.index'))
            ->assertSessionHasNoErrors();

        $this->actingAs($humas)
            ->withSession(['peran_aktif' => 'humas'])
            ->get('/operator/pengumuman')
            ->assertForbidden();
    }

    public function test_halaman_humas_memakai_dialog_konfirmasi_yang_sama(): void
    {
        $humas = $this->buatPenggunaDenganPeran('humas', 'humas_konfirmasi');
        $this->actingAs($humas)->withSession(['peran_aktif' => 'humas']);

        foreach ([
            '/humas/beranda' => 'publish',
            '/humas/profil' => 'publish',
            '/humas/guru' => 'content-delete',
            '/humas/guru/tambah' => 'draft',
            '/humas/program' => 'content-draft',
            '/humas/program/tambah' => 'draft',
            '/humas/prestasi' => 'content-archive',
            '/humas/prestasi/tambah' => 'draft',
            '/humas/kontak' => 'publish',
            '/humas/pengumuman' => null,
            '/humas/landing-preview' => 'publish',
        ] as $path => $action) {
            $response = $this->get($path)
                ->assertOk()
                ->assertSee('id="site-confirmation"', false)
                ->assertSee('confirmation-dialog--compact', false);

            if ($action !== null) {
                $response->assertSee('data-confirm-action="'.$action.'"', false);
            }

            $this->assertSame(1, substr_count($response->getContent(), 'id="site-confirmation"'), $path);
        }
    }

    public function test_pengumuman_dapat_diterbitkan_langsung_tanpa_persetujuan_berjenjang(): void
    {
        $operator = $this->buatPenggunaDenganPeran('operator', 'operator_pengumuman');

        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->post('/operator/pengumuman', [
                'judul' => 'Edaran Libur Semester Ganjil',
                'kategori' => 'pengumuman',
                'nomor_surat' => '421.2/015/MI-ASS',
                'tanggal_terbit' => '2026-11-24',
                'sasaran' => 'Semua Siswa & Wali',
                'isi' => 'Pemberitahuan jadwal libur resmi madrasah.',
                'status' => 'terbit',
            ])
            ->assertRedirect(route('operator.pengumuman.index'));

        $pengumuman = Pengumuman::query()->where('judul', 'Edaran Libur Semester Ganjil')->first();
        $this->assertNotNull($pengumuman);
        $this->assertSame('terbit', (string) ($pengumuman->status->value ?? $pengumuman->status));
    }

    public function test_operator_dapat_mengunduh_template_dan_memanggil_endpoint_impor_excel(): void
    {
        Excel::fake();

        $operator = $this->buatPenggunaDenganPeran('operator', 'operator_impor');

        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->get('/operator/impor/template/siswa')
            ->assertOk();

        Excel::assertDownloaded('template-siswa-emis.xlsx');

        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->get('/operator/impor/template/gtk')
            ->assertOk();

        Excel::assertDownloaded('template-gtk.xlsx');

        $berkasDummy = UploadedFile::fake()->create('siswa.xlsx', 10);

        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->post('/operator/impor/siswa', [
                'file' => $berkasDummy,
            ])
            ->assertRedirect();
    }
}
