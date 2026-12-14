<?php

namespace Tests\Feature;

use App\Models\Berkas;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;
use ZipArchive;

class PerpustakaanDigitalTest extends TestCase
{
    use DatabaseTransactions;

    public function test_seluruh_route_perpustakaan_memerlukan_login(): void
    {
        $katalog = route('publik.perpustakaan.index');
        $this->get($katalog)->assertRedirectToRoute('login');
        foreach (['detail', 'baca', 'sampul', 'naskah', 'naskah-epub'] as $halaman) {
            $this->get(route('publik.perpustakaan.buku.'.$halaman, 1))->assertRedirectToRoute('login');
        }

        $pengguna = $this->buatPengguna();
        $kataSandi = Str::random(16);
        $pengguna->update(['password_hash' => Hash::make($kataSandi)]);
        $peran = Peran::firstOrCreate(['kode' => 'siswa'], ['nama' => 'Siswa']);
        $pengguna->peran()->attach($peran->id);
        $this->post(route('login.store'), [
            'jenis_akun' => 'siswa',
            'username' => $pengguna->username,
            'password' => $kataSandi,
        ])->assertRedirectToRoute('peran.pilih');
        $this->get(route('peran.pilih'))->assertRedirectToRoute('siswa.dashboard');
        $this->get($katalog)->assertOk();
    }

    public function test_katalog_menampilkan_buku_yang_tersedia_dan_mendukung_pencarian_dengan_kategori(): void
    {
        $pengguna = $this->buatPengguna();
        $this->actingAs($pengguna);
        Storage::fake('local');
        $this->get(route('publik.perpustakaan.index'))
            ->assertOk()->assertSee('Belum Ada Koleksi Buku Ditambahkan');

        $naskah = $this->buatBerkas($pengguna, 'application/pdf', '%PDF-1.4');
        $sampul = $this->buatBerkas($pengguna, 'image/png', 'sampul');
        $kategori = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $lain = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $buku = $this->buatBuku($pengguna, $naskah, ['judul' => 'Cerita Islami', 'sampul_berkas_id' => $sampul->id]);
        $buku->kategori()->attach($kategori->id);
        $bukuLain = $this->buatBuku($pengguna, $naskah, ['judul' => 'Cerita Sekolah']);
        $bukuLain->kategori()->attach($lain->id);
        $draf = $this->buatBuku($pengguna, $naskah, ['status_publikasi' => 'draft']);
        $terhapus = $this->buatBuku($pengguna, $naskah);
        $terhapus->delete();
        $hilang = $this->buatBuku($pengguna, $this->buatBerkas($pengguna, 'application/pdf'));

        $this->get(route('publik.perpustakaan.index'))->assertOk()
            ->assertSee($buku->judul)->assertSee($bukuLain->judul)->assertSee($kategori->nama)
            ->assertSee(route('publik.perpustakaan.buku.sampul', $buku->id))
            ->assertSee(route('publik.perpustakaan.buku.detail', $buku->id))
            ->assertDontSee($draf->judul)->assertDontSee($terhapus->judul)->assertDontSee($hilang->judul);
        $this->get(route('publik.perpustakaan.index', ['q' => 'CER', 'kategori' => $kategori->id]))
            ->assertOk()->assertSee($buku->judul)->assertDontSee($bukuLain->judul)
            ->assertSee('value="'.$kategori->id.'" selected', false);
        $this->get(route('publik.perpustakaan.index', ['q' => 'penulis uji']))
            ->assertOk()->assertSee($buku->judul);
        $this->get(route('publik.perpustakaan.index', ['q' => 'kata tidak ditemukan']))
            ->assertOk()->assertSee('Buku Tidak Ditemukan');
        $this->get(route('publik.perpustakaan.buku.detail', $draf->id))->assertNotFound();
        $this->get(route('publik.perpustakaan.buku.baca', $draf->id))->assertNotFound();
        $this->get(route('publik.perpustakaan.buku.naskah', $draf->id))->assertNotFound();
        $this->get(route('publik.perpustakaan.buku.baca', $terhapus->id))->assertNotFound();
        $this->get(route('publik.perpustakaan.buku.naskah', $hilang->id))->assertNotFound();
    }

    public function test_detail_pembaca_dan_berkas_sesuai_buku_yang_dipilih(): void
    {
        $pengguna = $this->buatPengguna();
        $this->actingAs($pengguna);
        Storage::fake('local');
        $pdf = $this->buatBerkas($pengguna, 'application/pdf', "%PDF-1.4\nIsi buku");
        $epub = $this->buatBerkas($pengguna, 'application/epub+zip', 'Naskah EPUB');
        $sampul = $this->buatBerkas($pengguna, 'image/png', 'Sampul');
        $buku = $this->buatBuku($pengguna, $pdf, ['sampul_berkas_id' => $sampul->id]);
        $bukuEpub = $this->buatBuku($pengguna, $epub);

        $naskah = route('publik.perpustakaan.buku.naskah', $buku->id);
        $baca = route('publik.perpustakaan.buku.baca', $buku->id);
        $detail = route('publik.perpustakaan.buku.detail', $buku->id);
        $headerPembaca = ['Referer' => $baca, 'Sec-Fetch-Dest' => 'empty', 'Sec-Fetch-Mode' => 'cors'];
        $this->get($detail)->assertOk()->assertSee($buku->judul)->assertSee('Ringkasan naskah uji')->assertSee($baca);
        $this->get($baca)->assertOk()->assertHeader('Referrer-Policy', 'same-origin')
            ->assertSee('<canvas', false)->assertSee('data-pdf-url="'.$naskah.'"', false)
            ->assertSee('Sebelumnya')->assertSee('Berikutnya')->assertSee('Perbesar halaman')
            ->assertDontSee('<iframe', false)->assertDontSee(' download', false)
            ->assertDontSee('Unduh')->assertDontSee('Buka PDF langsung');
        $this->get($naskah)->assertForbidden();
        $this->get($naskah, ['Referer' => $detail] + $headerPembaca)->assertForbidden();
        $this->get($naskah, ['Referer' => route('publik.perpustakaan.buku.baca', $bukuEpub->id)] + $headerPembaca)
            ->assertForbidden();
        $this->get($naskah, ['Sec-Fetch-Dest' => 'document', 'Sec-Fetch-Mode' => 'navigate'] + $headerPembaca)
            ->assertForbidden();
        $respons = $this->get($naskah, $headerPembaca)->assertOk()->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename=buku-'.$buku->id.'.pdf');
        $this->assertStringContainsString('private', $respons->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', $respons->headers->get('Cache-Control'));
        $this->assertSame(Storage::disk('local')->path($pdf->path), $respons->baseResponse->getFile()->getPathname());
        $this->get($naskah, ['Range' => 'bytes=0-3'] + $headerPembaca)->assertStatus(206);
        $this->get(route('publik.perpustakaan.buku.sampul', $buku->id))->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get(route('publik.perpustakaan.buku.baca', $bukuEpub->id))
            ->assertOk()->assertSee('Daftar isi')->assertSee('Perbesar huruf')
            ->assertSee('data-epub-url="'.route('publik.perpustakaan.buku.naskah-epub', $bukuEpub->id).'"', false)
            ->assertSee('data-epub-progress-key="'.$pengguna->id.':'.$bukuEpub->id.'"', false)
            ->assertDontSee('Unduh')->assertDontSee(' download', false)->assertDontSee('data-pdf-url', false);
        $this->get(route('publik.perpustakaan.buku.naskah', $bukuEpub->id))
            ->assertNotFound();

        $this->withSession(['peran_aktif' => 'siswa']);
        $this->get(route('pustakawan.data-buku.index'))->assertForbidden();
        $this->get(route('pustakawan.data-buku.edit', $buku))->assertForbidden();
        $this->post(route('pustakawan.data-buku.store'))->assertForbidden();
        $this->put(route('pustakawan.data-buku.update', $buku))->assertForbidden();
        $this->delete(route('pustakawan.data-buku.destroy', $buku))->assertForbidden();
        $this->put($naskah)->assertStatus(405);
        $this->delete($naskah)->assertStatus(405);
        $this->assertNotSoftDeleted($buku);
        $this->assertSame($pdf->id, $buku->refresh()->naskah_berkas_id);
        $this->get('/storage/'.$pdf->path)->assertForbidden();

        Storage::disk('local')->delete($pdf->path);
        $this->get($detail)->assertNotFound();
        $this->get($baca)->assertNotFound();
        $this->get($naskah, $headerPembaca)->assertNotFound();

        $pengguna->update(['aktif' => false]);
        $this->get(route('publik.perpustakaan.buku.detail', $bukuEpub->id))->assertForbidden();
        $this->get(route('publik.perpustakaan.buku.baca', $bukuEpub->id))->assertForbidden();
        $this->get($naskah, $headerPembaca)->assertForbidden();
    }

    public function test_naskah_epub_memerlukan_akses_pembaca_dan_arsip_yang_valid(): void
    {
        $pengguna = $this->buatPengguna();
        $this->actingAs($pengguna);
        Storage::fake('local');
        $naskah = $this->buatBerkas($pengguna, 'application/epub+zip', 'Arsip rusak');
        $buku = $this->buatBuku($pengguna, $naskah);
        $kategori = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $buku->kategori()->attach($kategori->id);
        $filter = ['q' => $buku->judul, 'kategori' => $kategori->id];
        $parameterBuku = ['buku' => $buku->id] + $filter;
        $baca = route('publik.perpustakaan.buku.baca', $parameterBuku);
        $naskahEpub = route('publik.perpustakaan.buku.naskah-epub', $buku->id);
        $header = ['Referer' => $baca, 'Sec-Fetch-Dest' => 'empty', 'Sec-Fetch-Mode' => 'cors'];

        $katalog = route('publik.perpustakaan.index', $filter);
        $detail = route('publik.perpustakaan.buku.detail', $parameterBuku);
        $this->get($katalog)->assertOk()->assertSee($buku->judul)->assertSee('href="'.e($detail).'"', false);
        $this->get($detail)->assertOk()->assertSee('Baca Buku')
            ->assertSee('href="'.e($baca).'"', false)->assertSee('href="'.e($katalog).'"', false);
        $this->get($baca)->assertOk()->assertSee('Gagal memuat buku')->assertSee('Coba Lagi')
            ->assertSee('href="'.e($detail).'"', false);
        $this->get($naskahEpub)->assertForbidden();
        $this->get($naskahEpub, ['Referer' => route('publik.perpustakaan.index')] + $header)->assertForbidden();
        $this->get($naskahEpub, ['Sec-Fetch-Dest' => 'document', 'Sec-Fetch-Mode' => 'navigate'] + $header)
            ->assertForbidden();
        $this->get($naskahEpub, $header)->assertUnprocessable();

        $arsip = new ZipArchive;
        $path = Storage::disk('local')->path($naskah->path);
        $this->assertTrue($arsip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE));
        $arsip->addFromString('mimetype', 'application/epub+zip');
        $arsip->addFromString('META-INF/container.xml', '<container/>');
        $this->assertTrue($arsip->close());
        clearstatcache(true, $path);

        $respons = $this->get($naskahEpub, $header)->assertOk()
            ->assertHeader('Content-Type', 'application/epub+zip')->assertHeaderMissing('Content-Disposition');
        $this->assertStringContainsString('private', $respons->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', $respons->headers->get('Cache-Control'));
        $this->assertSame($path, $respons->baseResponse->getFile()->getPathname());

        $buku->update(['status_publikasi' => 'draft']);
        $this->get($baca)->assertNotFound();
        $this->get($naskahEpub, $header)->assertNotFound();
        $buku->update(['status_publikasi' => 'aktif']);
        $pengguna->update(['aktif' => false]);
        $this->get($naskahEpub, $header)->assertForbidden();
        $pengguna->update(['aktif' => true]);
        Storage::disk('local')->delete($naskah->path);
        $this->get($baca)->assertOk()->assertSee('Gagal memuat buku');
        $this->get($naskahEpub, $header)->assertNotFound();
        $this->get(route('publik.perpustakaan.index'))->assertDontSee($buku->judul);
    }

    public function test_live_search_katalog_memprioritaskan_kecocokan_dan_mematuhi_akses_buku(): void
    {
        $pengguna = $this->buatPengguna();
        $cari = fn (string $q, array $filter = []) => $this->get(
            route('publik.perpustakaan.index', ['q' => $q] + $filter),
            ['X-Public-Library-Fragment' => '1'],
        );
        $cari('Petualangan')->assertRedirectToRoute('login');
        $this->actingAs($pengguna);
        Storage::fake('local');

        $pdf = $this->buatBerkas($pengguna, 'application/pdf', '%PDF-1.4');
        $persis = $this->buatBuku($pengguna, $pdf, ['judul' => 'Petualangan']);
        $sebagian = $this->buatBuku($pengguna, $pdf, ['judul' => 'Kumpulan Petualangan']);
        $typo = $this->buatBuku($pengguna, $pdf, ['judul' => 'Kisah Petualongan']);
        $penulis = $this->buatBuku($pengguna, $pdf, ['judul' => 'Kumpulan Pantun', 'penulis' => 'Nafisa']);
        $draf = $this->buatBuku($pengguna, $pdf, ['judul' => 'Petualangan Draf', 'status_publikasi' => 'draft']);
        $dihapus = $this->buatBuku($pengguna, $pdf, ['judul' => 'Petualangan Terhapus']);
        $dihapus->delete();
        $tanpaBerkas = $this->buatBuku($pengguna, $this->buatBerkas($pengguna, 'application/pdf'), ['judul' => 'Petualangan Hilang']);
        $mimeSalah = $this->buatBuku($pengguna, $this->buatBerkas($pengguna, 'text/plain', 'Isi'), ['judul' => 'Petualangan Teks']);
        $kategori = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $persis->kategori()->attach($kategori->id);

        $judul = fn (Buku $buku) => '<h3>'.$buku->judul.'</h3>';
        $cari('  pETUALangaN  ')->assertOk()
            ->assertSeeInOrder([$judul($persis), $judul($sebagian), $judul($typo)], false)
            ->assertSee(route('publik.perpustakaan.buku.detail', $persis->id))
            ->assertDontSee($judul($draf), false)->assertDontSee($judul($dihapus), false)
            ->assertDontSee($judul($tanpaBerkas), false)->assertDontSee($judul($mimeSalah), false)
            ->assertDontSee('<html', false);
        foreach (['petualagn', 'petualangn', 'petualangann', 'petualangam'] as $kata) {
            $cari($kata)->assertOk()->assertSee($judul($persis), false)->assertDontSee($judul($penulis), false)
                ->assertDontSee($judul($draf), false)->assertDontSee($judul($dihapus), false)
                ->assertDontSee($judul($tanpaBerkas), false)->assertDontSee($judul($mimeSalah), false);
        }
        foreach (['TUALA', 'fisa', 'nafias'] as $kata) {
            $cari($kata)->assertOk()->assertSee($judul($kata === 'TUALA' ? $persis : $penulis), false);
        }
        $cari('petualagn', ['kategori' => $kategori->id])->assertOk()
            ->assertSee($judul($persis), false)->assertDontSee($judul($sebagian), false);
        $cari('qzxw tidak cocok')->assertOk()->assertSee('Buku Tidak Ditemukan');
        $cari('')->assertOk()->assertSee($judul($persis), false)->assertSee($judul($penulis), false);
    }

    public function test_live_search_katalog_menemukan_frasa_judul_dan_nama_penulis(): void
    {
        $pengguna = $this->buatPengguna();
        $this->actingAs($pengguna);
        Storage::fake('local');
        $pdf = $this->buatBerkas($pengguna, 'application/pdf', '%PDF-1.4');
        $akidah = 'Akidah Siswa terhadap Guru';
        $diary = 'Diary Jurel';
        $petualangan = 'Petualangan Juan';
        $this->buatBuku($pengguna, $pdf, ['judul' => $akidah, 'penulis' => 'Muhammad Ramadhan']);
        $this->buatBuku($pengguna, $pdf, ['judul' => $diary, 'penulis' => 'Rezel']);
        $this->buatBuku($pengguna, $pdf, ['judul' => $petualangan, 'penulis' => 'Juan Rezel Oktara Ramadhan']);
        $typo = $this->buatBuku($pengguna, $pdf, ['judul' => 'Petualang Juam']);
        $cari = fn (string $q) => $this->get(
            route('publik.perpustakaan.index', ['q' => $q]),
            ['X-Public-Library-Fragment' => '1'],
        );

        foreach ([
            'petualagn' => $petualangan,
            'petualan' => $petualangan,
            'PeTuAlAnG JuAn' => $petualangan,
            'diari' => $diary,
            'jurl' => $diary,
            'akidha' => $akidah,
            'akidah siswa tr' => $akidah,
            'muhamad ramadhan' => $akidah,
            'juan rezel' => $petualangan,
        ] as $kata => $judul) {
            $cari($kata)->assertOk()->assertSee('<h3>'.$judul.'</h3>', false);
        }

        $cari('petualang juan')->assertSeeInOrder(['<h3>'.$petualangan.'</h3>', '<h3>'.$typo->judul.'</h3>'], false);
        $cari('akidah siswa zz')->assertOk()->assertSee('Buku Tidak Ditemukan');
        $cari('tr')->assertOk()->assertDontSee('<h3>'.$akidah.'</h3>', false);
    }

    private function buatPengguna(): Pengguna
    {
        return Pengguna::create([
            'username' => (string) Str::uuid(),
            'password_hash' => Str::random(),
            'jenis_akun' => 'siswa',
            'aktif' => true,
        ]);
    }

    private function buatBerkas(Pengguna $pengguna, string $mime, ?string $isi = null): Berkas
    {
        $path = 'perpustakaan/uji/'.Str::uuid();
        if ($isi !== null) {
            Storage::disk('local')->put($path, $isi);
        }

        return Berkas::create([
            'nama_asli' => 'berkas-uji',
            'path' => $path,
            'mime' => $mime,
            'ukuran_byte' => strlen($isi ?? ''),
            'diunggah_oleh' => $pengguna->id,
        ]);
    }

    private function buatBuku(Pengguna $pengguna, Berkas $naskah, array $data = []): Buku
    {
        return Buku::create([
            'judul' => (string) Str::uuid(),
            'penulis' => 'Penulis Uji',
            'sinopsis' => 'Ringkasan naskah uji',
            'status_publikasi' => 'aktif',
            'naskah_berkas_id' => $naskah->id,
            'dibuat_oleh' => $pengguna->id,
            ...$data,
        ]);
    }
}
