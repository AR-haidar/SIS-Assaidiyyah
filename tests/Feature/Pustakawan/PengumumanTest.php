<?php

namespace Tests\Feature\Pustakawan;

use App\Enums\JenisSasaran;
use App\Enums\StatusPengumuman;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use App\Models\Peran;
use App\Models\Referensi;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class PengumumanTest extends TestCase
{
    use DatabaseTransactions;

    public function test_menu_hanya_tersedia_untuk_peran_pustakawan(): void
    {
        $url = route('pustakawan.dashboard');
        $this->get($url)->assertRedirectToRoute('login');

        [$akun, $pustakawan] = $this->akunPustakawan();
        $guru = Peran::firstOrCreate(['kode' => 'guru'], ['nama' => 'Guru']);
        $akun->peran()->attach($guru->id);
        $this->actingAs($akun)->withSession(['peran_aktif' => 'guru'])->get($url)->assertForbidden();

        $this->withSession(['peran_aktif' => $pustakawan->kode])->get($url)->assertOk()
            ->assertSee('id="pengumuman"', false)
            ->assertViewHas('daftarPengumuman', fn ($daftar) => $daftar->getPageName() === 'pengumuman_halaman')
            ->assertDontSee('href="'.route('pustakawan.pengumuman.index').'"', false);
        $this->get(route('pustakawan.pengumuman.index', ['q' => 'warta']))
            ->assertRedirect(route('pustakawan.dashboard', ['pengumuman_q' => 'warta']).'#pengumuman');
        $this->post($url)->assertStatus(405);
    }

    public function test_hanya_pengumuman_yang_masih_tayang_untuk_pustakawan_dan_semua_warga_ditampilkan(): void
    {
        [$akun, $pustakawan] = $this->akunPustakawan();
        $guru = Peran::firstOrCreate(['kode' => 'guru'], ['nama' => 'Guru']);
        $this->actingAs($akun)->withSession(['peran_aktif' => $pustakawan->kode]);

        $buatKategori = fn (string $label) => Referensi::create([
            'kelompok' => 'kategori_pengumuman', 'kode' => (string) Str::uuid(), 'label' => $label,
        ]);
        $kategori = $buatKategori('Pustaka Kegiatan Uji');
        $kategoriGuru = $buatKategori('Kategori Khusus Guru Uji');

        $buat = function (string $judul, ?Peran $peran, array $atribut = []) use ($akun, $kategori): Pengumuman {
            $item = Pengumuman::create([
                'judul' => $judul, 'dibuat_oleh' => $akun->id, 'kategori_id' => $kategori->id,
                'status' => StatusPengumuman::Terbit, 'tanggal_terbit' => now()->subHour(),
                ...$atribut,
            ]);
            $item->sasaran()->create([
                'jenis_sasaran' => $peran ? JenisSasaran::Peran : JenisSasaran::Publik,
                'peran_id' => $peran?->id,
            ]);

            return $item;
        };

        $semua = $buat('Pengumuman Semua Warga Uji', null);
        $khusus = $buat('Jadwal Pustakawan Uji', $pustakawan, ['isi' => 'Kegiatan madrasah berlangsung besok.']);
        $pin = $buat('Pengumuman Disematkan Uji', $pustakawan, ['disematkan' => true, 'tanggal_terbit' => now()->subDays(2)]);
        $lain = $buat('Pengumuman Guru Uji', $guru, ['kategori_id' => $kategoriGuru->id]);
        $draft = $buat('Pengumuman Draf Uji', $pustakawan, ['status' => StatusPengumuman::Draft]);
        $arsip = $buat('Pengumuman Arsip Uji', $pustakawan, ['status' => StatusPengumuman::Arsip]);
        $masaDepan = $buat('Pengumuman Terjadwal Uji', $pustakawan, ['tanggal_terbit' => now()->addDay()]);
        $berakhir = $buat('Pengumuman Kedaluwarsa Uji', null, ['tayang_selesai' => now()->subMinutes(10)]);

        $url = route('pustakawan.dashboard');
        $this->get($url)->assertOk()
            ->assertSeeInOrder([$pin->judul, $khusus->judul, $semua->judul])
            ->assertDontSee($lain->judul)->assertDontSee($kategoriGuru->label)
            ->assertDontSee($draft->judul)->assertDontSee($arsip->judul)
            ->assertDontSee($masaDepan->judul)->assertDontSee($berakhir->judul);
        $this->get(route('pustakawan.dashboard', ['q' => 'judul buku', 'pengumuman_q' => 'madrsah', 'pengumuman_kategori' => $kategori->id]))
            ->assertOk()->assertSee($khusus->judul)->assertDontSee($semua->judul)->assertSee('name="q" value="judul buku"', false);
        $this->get(route('pustakawan.dashboard', ['pengumuman_kategori' => $kategoriGuru->id]))
            ->assertOk()->assertSee('Tidak ada pengumuman yang cocok')->assertDontSee($lain->judul);
        $this->get($url, ['X-Catalog-Fragment' => '1'])->assertOk()->assertDontSee($khusus->judul);
    }

    public function test_penerbit_dapat_memilih_pustakawan_dan_pengumuman_tampil_pada_menu(): void
    {
        [$akun] = $this->akunPustakawan();
        foreach (['operator', 'kepala'] as $kode) {
            $peran = Peran::firstOrCreate(['kode' => $kode], ['nama' => ucfirst($kode)]);
            $akun->peran()->attach($peran->id);
            $this->actingAs($akun)->withSession(['peran_aktif' => $kode])
                ->get(route($kode.'.pengumuman.create'))->assertOk()->assertSee('name="sasaran[]" value="pustakawan"', false);
        }

        $this->withSession(['peran_aktif' => 'operator'])->post(route('operator.pengumuman.store'), [
            'judul' => 'Edaran Perpustakaan dari Operator',
            'isi' => 'Perubahan jam layanan pustaka.',
            'status' => 'terbit',
            'sasaran' => ['pustakawan'],
        ])->assertRedirectToRoute('operator.pengumuman.index');

        $this->withSession(['peran_aktif' => 'pustakawan'])->get(route('pustakawan.dashboard'))
            ->assertOk()->assertSee('Edaran Perpustakaan dari Operator');
    }

    private function akunPustakawan(): array
    {
        $peran = Peran::firstOrCreate(['kode' => 'pustakawan'], ['nama' => 'Pustakawan']);
        $akun = Pengguna::create([
            'username' => (string) Str::uuid(), 'password_hash' => Str::random(), 'jenis_akun' => 'staf', 'aktif' => true,
        ]);
        $akun->peran()->attach($peran->id);

        return [$akun, $peran];
    }
}
