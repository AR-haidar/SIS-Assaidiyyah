<?php

namespace Tests\Feature\Pustakawan;

use App\Models\Berkas;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DashboardPerpustakaanTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dashboard_menampilkan_statistik_dan_katalog_sesuai_database(): void
    {
        $pengguna = $this->masukSebagaiPustakawan();
        Storage::fake('local');
        $totalBuku = Buku::count();
        $totalKategori = KategoriBuku::count();
        $kode = (string) Str::uuid();
        $kategori = KategoriBuku::create(['nama' => $kode.' Kategori']);
        KategoriBuku::create(['nama' => $kode.' Kategori Nonaktif', 'aktif' => false]);
        KategoriBuku::create(['nama' => $kode.' Kategori Dihapus'])->delete();
        $naskah = $this->buatNaskah($pengguna, 'application/pdf', 'katalog-uji.pdf');
        $atribut = [
            'penulis' => $kode.' Penulis',
            'status_publikasi' => 'aktif',
            'naskah_berkas_id' => $naskah->id,
            'dibuat_oleh' => $pengguna->id,
        ];
        $lama = Buku::create(['judul' => $kode.' Koleksi Lama', ...$atribut]);
        $baru = Buku::create(['judul' => $kode.' Koleksi Baru', ...$atribut]);
        $baru->kategori()->attach($kategori->id);
        $draf = Buku::create(['judul' => $kode.' Draf', ...$atribut, 'status_publikasi' => 'draft']);
        $tanpaNaskah = Buku::create(['judul' => $kode.' Tanpa Naskah', ...$atribut, 'naskah_berkas_id' => null]);
        $dihapus = Buku::create(['judul' => $kode.' Dihapus', ...$atribut]);
        $dihapus->delete();

        $this->get(route('pustakawan.dashboard'))
            ->assertOk()
            ->assertSee('<h2>Total Buku</h2><strong class="perpustakaan-summary-total">'.($totalBuku + 4).'</strong>', false)
            ->assertSee('<h2>Total Kategori</h2><strong class="perpustakaan-summary-total">'.($totalKategori + 2).'</strong>', false)
            ->assertSee('class="dlib-panel dlib-public-book-card"', false)
            ->assertDontSee('ID: '.$baru->id)
            ->assertSee('Kategori: '.$kategori->nama)
            ->assertSee('E-Book PDF')
            ->assertSee('href="'.route('publik.perpustakaan.buku.detail', ['buku' => $baru->id, 'dari' => 'dashboard']).'"', false)
            ->assertSeeInOrder([$baru->judul, $lama->judul])
            ->assertDontSee($draf->judul)
            ->assertDontSee($tanpaNaskah->judul)
            ->assertDontSee($dihapus->judul);

        $filter = ['q' => strtoupper($baru->judul)];
        $parameterBuku = ['buku' => $baru->id, 'dari' => 'dashboard'] + $filter;
        $dashboardTerfilter = route('pustakawan.dashboard', $filter);
        $detail = route('publik.perpustakaan.buku.detail', $parameterBuku);
        $pembaca = route('publik.perpustakaan.buku.baca', $parameterBuku);
        $this->get($dashboardTerfilter)
            ->assertOk()->assertSee($baru->judul)->assertDontSee($lama->judul)
            ->assertSee('href="'.e($detail).'"', false)
            ->assertSee('type="search" name="q"', false)
            ->assertDontSee('perpustakaan-filter-button action-button', false);
        $this->get($detail)->assertOk()->assertSee('Kembali ke Dashboard')
            ->assertSee('href="'.e($dashboardTerfilter).'"', false)->assertSee('href="'.e($pembaca).'"', false);
        $this->get($pembaca)->assertOk()->assertSee('href="'.e($detail).'"', false);
        $this->get(route('publik.perpustakaan.buku.naskah', $baru), ['Referer' => $pembaca])->assertOk();
        $this->get(route('pustakawan.dashboard', ['q' => $atribut['penulis']]))
            ->assertOk()->assertSee($baru->judul)->assertSee($lama->judul);
        $this->get(route('pustakawan.dashboard', ['q' => $kode.' tidak cocok']))
            ->assertOk()->assertSee('Buku Tidak Ditemukan');
    }

    public function test_dashboard_kosong_dan_tautan_tambah_buku_tetap_tersedia(): void
    {
        $this->masukSebagaiPustakawan();
        DB::statement('CREATE TEMP TABLE buku AS SELECT * FROM buku WHERE 1 = 0');
        DB::statement('CREATE TEMP TABLE kategori_buku AS SELECT * FROM kategori_buku WHERE 1 = 0');

        $this->get(route('pustakawan.dashboard'))
            ->assertOk()
            ->assertSee('<h2>Total Buku</h2><strong class="perpustakaan-summary-total">0</strong>', false)
            ->assertSee('<h2>Total Kategori</h2><strong class="perpustakaan-summary-total">0</strong>', false)
            ->assertSee('Belum Ada Koleksi Buku Ditambahkan')
            ->assertSee('Tambah Buku Baru')
            ->assertSee('href="'.route('pustakawan.data-buku.create').'"', false);

        $this->get(route('pustakawan.data-buku.create'))->assertOk();
    }

    public function test_pencarian_katalog_memprioritaskan_hasil_persis_lalu_sebagian_dan_typo(): void
    {
        $pengguna = $this->masukSebagaiPustakawan();
        Storage::fake('local');
        $naskah = $this->buatNaskah($pengguna, 'application/pdf', 'uji.pdf');
        $atribut = ['penulis' => 'Sastrawan', 'status_publikasi' => 'aktif', 'naskah_berkas_id' => $naskah->id, 'dibuat_oleh' => $pengguna->id];
        $persis = Buku::create(['judul' => 'Novel'] + $atribut);
        $sebagian = Buku::create(['judul' => 'Kumpulan Novel Sejarah'] + $atribut);
        $typo = Buku::create(['judul' => 'Kisah Noval', 'penulis' => 'Nafisa'] + $atribut);
        $akidah = Buku::create(['judul' => 'Akidah Siswa terhadap Guru', 'penulis' => 'Muhammad Ramadhan'] + $atribut);
        $drafAkidah = Buku::create(['judul' => 'Akidah Siswa terhadap Lingkungan', 'status_publikasi' => 'draft'] + $atribut);
        $tanpaNaskah = Buku::create(['judul' => 'Akidah Siswa terhadap Keluarga', 'naskah_berkas_id' => null] + $atribut);
        Buku::create(['judul' => 'Novel Draf Rahasia', 'status_publikasi' => 'draft'] + $atribut);
        $lain = Buku::create(['judul' => 'Kumpulan Pantun'] + $atribut);
        $lain->kategori()->attach(KategoriBuku::create(['nama' => 'ArsipSejarah'])->id);

        $cari = fn (string $q) => $this->get(route('pustakawan.dashboard', ['q' => $q]), ['X-Catalog-Fragment' => '1']);
        $cari('  nOvEl  ')->assertOk()->assertSeeInOrder([
            '<h3>'.$persis->judul.'</h3>', '<h3>'.$sebagian->judul.'</h3>', '<h3>'.$typo->judul.'</h3>',
        ], false)->assertDontSee('Novel Draf Rahasia')->assertDontSee('<html', false);

        foreach (['novle', 'novell', 'nove', 'noval', 'novl'] as $kata) {
            $cari($kata)->assertOk()->assertSee('<h3>Novel</h3>', false)->assertDontSee($lain->judul);
        }
        $cari('nafias')->assertOk()->assertSee($typo->judul)->assertDontSee($lain->judul);
        $cari('muhammad rm')->assertOk()->assertSee($akidah->judul);
        $cari('akidah siswa tr')->assertOk()->assertSee($akidah->judul)
            ->assertDontSee($drafAkidah->judul)->assertDontSee($tanpaNaskah->judul);
        $cari('ArsipSejarah')->assertOk()->assertSee('Buku Tidak Ditemukan');
        $cari('   ')->assertOk()->assertSee($persis->judul)->assertSee($lain->judul);
    }

    public function test_kelayakan_naskah_sama_di_kedua_katalog_termasuk_hasil_pencarian(): void
    {
        $pengguna = $this->masukSebagaiPustakawan();
        $disk = Storage::fake('local');
        $pdf = $this->buatNaskah($pengguna, 'application/pdf', 'buku.pdf');
        $epub = $this->buatNaskah($pengguna, 'application/epub+zip', 'buku.epub');
        $hilang = $this->buatNaskah($pengguna, 'application/pdf', 'hilang.pdf');
        $formatLain = $this->buatNaskah($pengguna, 'text/plain', 'buku.txt');
        $disk->delete($hilang->path);

        $kode = 'Koleksi '.Str::uuid();
        $atribut = ['penulis' => $kode, 'status_publikasi' => 'aktif', 'dibuat_oleh' => $pengguna->id];
        [$bukuPdf, $bukuEpub] = [
            Buku::create(['judul' => $kode.' PDF tersedia', 'naskah_berkas_id' => $pdf->id] + $atribut),
            Buku::create(['judul' => $kode.' EPUB tersedia', 'naskah_berkas_id' => $epub->id] + $atribut),
        ];
        $ditolak = [
            Buku::create(['judul' => $kode.' Draf', 'status_publikasi' => 'draft', 'naskah_berkas_id' => $pdf->id] + $atribut),
            Buku::create(['judul' => $kode.' Tanpa naskah'] + $atribut),
            Buku::create(['judul' => $kode.' File hilang', 'naskah_berkas_id' => $hilang->id] + $atribut),
            Buku::create(['judul' => $kode.' Format lain', 'naskah_berkas_id' => $formatLain->id] + $atribut),
        ];

        $daftarDiharapkan = [$bukuEpub->id, $bukuPdf->id];
        foreach ([
            'pustakawan.dashboard' => 'X-Catalog-Fragment',
            'publik.perpustakaan.index' => 'X-Public-Library-Fragment',
        ] as $namaRute => $header) {
            $this->get(route($namaRute))->assertOk()
                ->assertViewHas('katalog', fn ($katalog) => $katalog->where('penulis', $kode)->values()->modelKeys() === $daftarDiharapkan);
            $hasil = $this->get(route($namaRute, ['q' => $kode]), [$header => '1'])
                ->assertOk()->assertHeader('Vary', $header)
                ->assertViewHas('katalog', fn ($katalog) => $katalog->values()->modelKeys() === $daftarDiharapkan)
                ->assertSee('E-Book PDF')->assertSee('E-Book EPUB');
            foreach ($ditolak as $buku) {
                $hasil->assertDontSee($buku->judul);
            }
            $this->get(route($namaRute, ['q' => $ditolak[2]->judul]), [$header => '1'])
                ->assertOk()->assertSee('Buku Tidak Ditemukan');
        }
    }

    public function test_pencarian_katalog_dashboard_menemukan_contoh_judul_dan_penulis(): void
    {
        $pengguna = $this->masukSebagaiPustakawan();
        $disk = Storage::fake('local');
        $pdf = $this->buatNaskah($pengguna, 'application/pdf', 'buku.pdf');
        $hilang = $this->buatNaskah($pengguna, 'application/pdf', 'hilang.pdf');
        $disk->delete($hilang->path);
        $atribut = ['status_publikasi' => 'aktif', 'naskah_berkas_id' => $pdf->id, 'dibuat_oleh' => $pengguna->id];
        $akidah = Buku::create(['judul' => 'Akidah Siswa terhadap Guru', 'penulis' => 'Muhammad Ramadhan'] + $atribut);
        $diary = Buku::create(['judul' => 'Diary Jurel', 'penulis' => 'Rezel'] + $atribut);
        $petualangan = Buku::create(['judul' => 'Petualangan Juan', 'penulis' => 'Juan Rezel Oktara Ramadhan'] + $atribut);
        $tidakLayak = Buku::create([
            'judul' => 'Petualangan Juan yang hilang', 'penulis' => 'Juan Rezel', 'naskah_berkas_id' => $hilang->id,
        ] + $atribut);

        foreach ([
            'petualagn' => $petualangan,
            'petualan' => $petualangan,
            'petualang juan' => $petualangan,
            'diari' => $diary,
            'jurl' => $diary,
            'akidha' => $akidah,
            'muhamad ramadhan' => $akidah,
            'juan rezel' => $petualangan,
        ] as $kata => $diharapkan) {
            $this->get(route('pustakawan.dashboard', ['q' => $kata]), ['X-Catalog-Fragment' => '1'])
                ->assertOk()->assertSee('<h3>'.$diharapkan->judul.'</h3>', false)->assertDontSee($tidakLayak->judul);
        }
    }

    private function buatNaskah(Pengguna $pengguna, string $mime, string $nama): Berkas
    {
        $naskah = Berkas::create([
            'nama_asli' => $nama,
            'path' => 'perpustakaan/naskah/'.Str::uuid().'-'.$nama,
            'mime' => $mime,
            'ukuran_byte' => 10,
            'diunggah_oleh' => $pengguna->id,
        ]);
        Storage::disk('local')->put($naskah->path, 'Berkas uji');

        return $naskah;
    }

    public function test_navigasi_dashboard_dan_hak_akses_pustakawan(): void
    {
        $dashboard = route('pustakawan.dashboard');
        $this->get($dashboard)->assertRedirectToRoute('login');
        $this->actingAs(new Pengguna)->withSession(['peran_aktif' => 'siswa'])->get($dashboard)->assertForbidden();
        $this->masukSebagaiPustakawan();

        $halaman = $this->get($dashboard)->assertOk();
        foreach (['pustakawan.dashboard', 'pustakawan.data-buku.index', 'pustakawan.data-buku.create',
            'pustakawan.kategori-buku.index', 'publik.beranda'] as $namaRoute) {
            $url = route($namaRoute);
            $halaman->assertSee('href="'.$url.'"', false);
            $this->get($url)->assertOk();
        }

        $halaman->assertSee('action="'.route('logout').'"', false);
        $this->post(route('logout'))->assertRedirectToRoute('login');
        $this->assertGuest();
    }

    private function masukSebagaiPustakawan(): Pengguna
    {
        $pengguna = Pengguna::create([
            'username' => (string) Str::uuid(),
            'password_hash' => Str::random(),
            'jenis_akun' => 'staf',
            'aktif' => true,
        ]);
        $akunUji = new class extends Pengguna
        {
            public function punyaPeran(string ...$kode): bool
            {
                return $kode === ['pustakawan'];
            }
        };
        $akunUji->setRawAttributes($pengguna->getAttributes(), true);
        $this->actingAs($akunUji)->withSession(['peran_aktif' => 'pustakawan']);

        return $pengguna;
    }
}
