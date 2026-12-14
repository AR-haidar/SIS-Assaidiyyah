<?php

namespace Tests\Feature\Pustakawan;

use App\Models\KategoriBuku;
use App\Models\Pengguna;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class KategoriBukuTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pustakawan_dapat_menambah_dan_menerima_data_kategori(): void
    {
        $this->masukSebagaiPustakawan();

        $this->get(route('pustakawan.kategori-buku.create'))
            ->assertOk()
            ->assertSee('action="'.route('pustakawan.kategori-buku.store').'" method="POST"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('name="nama"', false)
            ->assertSee('name="deskripsi"', false)
            ->assertSee('name="category_status"', false)
            ->assertSee('type="submit"', false);

        foreach (['active' => true, 'inactive' => false] as $status => $aktif) {
            $nama = (string) Str::uuid();

            $this->post(route('pustakawan.kategori-buku.store'), [
                'nama' => $nama,
                'deskripsi' => 'Kategori pengujian',
                'category_status' => $status,
            ])->assertRedirectToRoute('pustakawan.kategori-buku.index')->assertSessionHas('status');

            $kategori = KategoriBuku::where('nama', $nama)->firstOrFail();
            $this->assertSame($aktif, $kategori->aktif);

            $this->get(route('pustakawan.kategori-buku.index', ['q' => $nama]))
                ->assertOk()
                ->assertViewHas('kategoriBuku', fn ($daftar) => $daftar->contains($kategori))
                ->assertSee('<td>'.$nama.'</td>', false)
                ->assertSee('Kategori pengujian')
                ->assertSee('Kategori buku berhasil ditambahkan.');
        }
    }

    public function test_pencarian_kategori_mencocokkan_nama_dan_mempertahankan_kata_kunci(): void
    {
        $this->masukSebagaiPustakawan();
        $index = route('pustakawan.kategori-buku.index');
        $prefix = (string) Str::uuid();
        $nama = $prefix.' Cerita Islami';
        $lain = $prefix.' Kamus';
        KategoriBuku::create(['nama' => $nama]);
        KategoriBuku::create(['nama' => $lain]);
        $dihapus = KategoriBuku::create(['nama' => $prefix.' Cerita Dihapus']);
        $dihapus->delete();

        foreach ([$nama, $prefix.' cer', strtoupper($prefix.' cerita'), $prefix.' CERITA ISLAMI'] as $kata) {
            $this->get(route('pustakawan.kategori-buku.index', ['q' => $kata]))
                ->assertOk()
                ->assertSee('<td>'.$nama.'</td>', false)
                ->assertDontSee('<td>'.$lain.'</td>', false)
                ->assertDontSee('<td>'.$dihapus->nama.'</td>', false)
                ->assertSee('action="'.$index.'" method="GET"', false)
                ->assertSee('name="q" value="'.$kata.'"', false)
                ->assertSee('class="perpustakaan-list-toolbar perpustakaan-category-toolbar" role="search"', false)
                ->assertSee('<label class="perpustakaan-list-select">', false)
                ->assertSee('<div class="perpustakaan-list-scroll perpustakaan-category-table-scroll"', false);
        }

        foreach (['ceritaa', 'certia'] as $kata) {
            $this->get(route('pustakawan.kategori-buku.index', ['q' => $kata]))
                ->assertOk()
                ->assertSee('<td>'.$nama.'</td>', false)
                ->assertDontSee('<td>'.$lain.'</td>', false);
        }

        $this->get(route('pustakawan.kategori-buku.index', ['q' => $prefix.' tidak ada']))
            ->assertOk()->assertSee('Kategori Buku Tidak Ditemukan');

        $this->get(route('pustakawan.kategori-buku.index', ['q' => '']))
            ->assertOk()
            ->assertSee('name="q" value=""', false)
            ->assertViewHas('kategoriBuku', fn ($daftar) => $daftar->total() === KategoriBuku::count());
    }

    public function test_filter_status_kategori_bekerja_bersama_pencarian(): void
    {
        $this->masukSebagaiPustakawan();
        $kata = (string) Str::uuid();
        $aktif = KategoriBuku::create(['nama' => $kata.' Satu', 'aktif' => true]);
        $nonaktif = KategoriBuku::create(['nama' => $kata.' Dua', 'aktif' => false]);
        $dihapus = KategoriBuku::create(['nama' => $kata.' Tiga', 'aktif' => true]);
        $dihapus->delete();
        $sel = fn (KategoriBuku $kategori) => '<td>'.$kategori->nama.'</td>';

        $this->get(route('pustakawan.kategori-buku.index', ['q' => $kata, 'status' => '']))
            ->assertOk()->assertSee($sel($aktif), false)->assertSee($sel($nonaktif), false)
            ->assertDontSee($sel($dihapus), false)
            ->assertSee('<form id="pencarian-kategori"', false)
            ->assertSee('name="status" aria-label="Status kategori"', false)
            ->assertDontSee('popovertarget="filter-status-kategori"', false)
            ->assertSee('href="'.route('pustakawan.kategori-buku.index').'" class="perpustakaan-list-filter-action action-button action-button--quiet"', false)
            ->assertSee('Terapkan Filter')->assertSee('Reset');

        foreach (['active' => [$aktif, $nonaktif], 'inactive' => [$nonaktif, $aktif]] as $status => [$cocok, $lain]) {
            $tanpaKata = route('pustakawan.kategori-buku.index', ['status' => $status]);
            $this->get(route('pustakawan.kategori-buku.index', ['q' => $kata, 'status' => $status]))
                ->assertOk()->assertSee($sel($cocok), false)->assertDontSee($sel($lain), false)
                ->assertDontSee($sel($dihapus), false)
                ->assertViewHas('filter', ['q' => $kata, 'status' => $status]);

            $this->get($tanpaKata)->assertOk()->assertSee('name="q" value=""', false)
                ->assertViewHas('kategoriBuku', fn ($daftar) => $daftar->isNotEmpty()
                    && $daftar->every(fn ($kategori) => $kategori->aktif === ($status === 'active')));
        }
    }

    public function test_live_search_kategori_mengurutkan_kecocokan_dan_menoleransi_typo(): void
    {
        $this->masukSebagaiPustakawan();
        $persis = KategoriBuku::create(['nama' => 'Petualangan']);
        $sebagian = KategoriBuku::create(['nama' => 'Anekdot Petualangan']);
        $typo = KategoriBuku::create(['nama' => 'Antologi Petualongan']);
        $nonaktif = KategoriBuku::create(['nama' => 'Petualangan Lama', 'aktif' => false]);
        $lain = KategoriBuku::create(['nama' => 'Puisi']);
        $dihapus = KategoriBuku::create(['nama' => 'Petualangan Dihapus']);
        $dihapus->delete();
        $sel = fn (KategoriBuku $kategori) => '<td>'.$kategori->nama.'</td>';
        $cari = fn (string $q, string $status = 'active') => $this->get(
            route('pustakawan.kategori-buku.index', ['q' => $q, 'status' => $status]),
            ['X-Category-List-Fragment' => '1'],
        );

        $cari('  pEtUaLaNgAn  ')->assertOk()->assertHeader('X-Category-Total', '3')
            ->assertSeeInOrder([$sel($persis), $sel($sebagian), $sel($typo)], false)
            ->assertDontSee($sel($nonaktif), false)->assertDontSee($sel($dihapus), false)
            ->assertDontSee('<html', false);
        $cari('tuala')->assertOk()->assertSee($sel($persis), false);

        foreach (['petualagn', 'petualangn', 'petualangann', 'petualangam'] as $kata) {
            $cari($kata)->assertOk()->assertSee($sel($persis), false)->assertDontSee($sel($lain), false);
        }

        $cari('petualagn', 'inactive')->assertOk()->assertSee($sel($nonaktif), false)->assertDontSee($sel($persis), false);
        $cari('')->assertOk()->assertSee($sel($lain), false)->assertDontSee($sel($nonaktif), false);

        $akhiran = (string) Str::uuid();
        foreach (['Akidah', 'Cerita Islami', 'Diary'] as $nama) {
            KategoriBuku::create(['nama' => $nama.' '.$akhiran]);
        }

        foreach (['akidha' => 'Akidah', 'cerita islmi' => 'Cerita Islami', 'diari' => 'Diary', 'cerit islami' => 'Cerita Islami'] as $kata => $nama) {
            $cari($kata)->assertOk()->assertSee('<td>'.$nama.' '.$akhiran.'</td>', false);
        }
        $cari('cerita il')->assertOk()->assertSee('<td>Cerita Islami '.$akhiran.'</td>', false);
        $cari('cerita zz')->assertOk()->assertDontSee('<td>Cerita Islami '.$akhiran.'</td>', false);
    }

    public function test_pagination_kategori_mempertahankan_pencarian_dan_status(): void
    {
        $this->masukSebagaiPustakawan();
        $awalan = 'Cerita Islami '.(string) Str::uuid();
        $kata = str_replace('Islami', 'Islmi', $awalan);

        foreach (range(1, 13) as $nomor) {
            KategoriBuku::create(['nama' => sprintf('%s %02d', $awalan, $nomor)]);
        }

        KategoriBuku::create(['nama' => $awalan.' Nonaktif', 'aktif' => false]);

        $pertama = $this->get(route('pustakawan.kategori-buku.index', ['q' => $kata, 'status' => 'active']))
            ->assertOk()
            ->assertViewHas('kategoriBuku', fn ($daftar) => $daftar->count() === 12 && $daftar->total() === 13);
        $berikutnya = $pertama->viewData('kategoriBuku')->nextPageUrl();
        $pertama->assertSee('href="'.e($berikutnya).'"', false);

        $this->get($berikutnya)
            ->assertOk()
            ->assertSee('name="q" value="'.$kata.'"', false)
            ->assertViewHas('filter', ['q' => $kata, 'status' => 'active'])
            ->assertSee('<td>'.$awalan.' 13</td>', false);
    }

    public function test_edit_memuat_kategori_yang_dipilih_dan_menyimpan_perubahan(): void
    {
        $this->masukSebagaiPustakawan();
        $nama = (string) Str::uuid();
        $kategori = KategoriBuku::create(['nama' => $nama, 'deskripsi' => 'Deskripsi lama', 'aktif' => false]);
        $lain = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $edit = route('pustakawan.kategori-buku.edit', $kategori);
        $update = route('pustakawan.kategori-buku.update', $kategori);
        $index = route('pustakawan.kategori-buku.index');

        $this->get(route('pustakawan.kategori-buku.index', ['q' => $nama]), ['X-Category-List-Fragment' => '1'])
            ->assertOk()->assertSee('href="'.$edit.'"', false)
            ->assertSee('aria-label="Edit '.$nama.'"', false)
            ->assertSee('aria-label="Hapus '.$nama.'"', false)
            ->assertSee('action="'.route('pustakawan.kategori-buku.destroy', $kategori).'" data-confirm-dialog="konfirmasi-hapus-kategori"', false);
        $this->get($edit)->assertOk()
            ->assertSee('action="'.$update.'" method="POST"', false)
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('name="nama" value="'.$nama.'"', false)
            ->assertSee('Deskripsi lama')
            ->assertSee('value="inactive" checked', false)
            ->assertSee('data-confirm-dialog="konfirmasi-edit-kategori"', false)
            ->assertSee('Simpan perubahan kategori?')
            ->assertSee('form="hapus-kategori"', false)
            ->assertSee('action="'.route('pustakawan.kategori-buku.destroy', $kategori).'"', false)
            ->assertSee('data-confirm-dialog="konfirmasi-hapus-kategori"', false)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee('href="'.$index.'" class="action-button" data-confirm-dialog="konfirmasi-batal-kategori">Batal', false)
            ->assertDontSee($lain->nama);

        $data = ['nama' => $nama, 'deskripsi' => 'Deskripsi terbaru', 'category_status' => 'active'];
        $this->put($update, $data)->assertRedirect($index)
            ->assertSessionHas('status', 'Kategori buku berhasil diperbarui.');
        $this->assertDatabaseHas('kategori_buku', ['id' => $kategori->id, 'nama' => $nama, 'deskripsi' => 'Deskripsi terbaru', 'aktif' => true]);
        $this->get($index)->assertOk()
            ->assertSee('class="feedback-toast" data-feedback-toast', false)
            ->assertSee('Kategori buku berhasil diperbarui.')
            ->assertSee('Deskripsi terbaru');

        $namaBaru = (string) Str::uuid();
        $this->put($update, ['nama' => $namaBaru, 'category_status' => 'inactive'] + $data)->assertRedirect($index);
        $this->assertDatabaseHas('kategori_buku', ['id' => $kategori->id, 'nama' => $namaBaru, 'aktif' => false]);
        $this->assertDatabaseHas('kategori_buku', ['id' => $lain->id, 'nama' => $lain->nama]);
    }

    public function test_update_menolak_nama_duplikat_spasi_dan_status_tidak_valid(): void
    {
        $this->masukSebagaiPustakawan();
        $kategori = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $lain = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $edit = route('pustakawan.kategori-buku.edit', $kategori);
        $update = route('pustakawan.kategori-buku.update', $kategori);
        $data = ['nama' => $kategori->nama, 'deskripsi' => 'Tidak boleh disimpan', 'category_status' => 'active'];

        foreach (['   ', str_repeat('a', 101), $lain->nama] as $invalid) {
            $this->from($edit)->put($update, ['nama' => $invalid] + $data)
                ->assertRedirect($edit)->assertSessionHasErrors('nama');
        }
        $this->from($edit)->put($update, ['category_status' => 'lainnya'] + $data)
            ->assertRedirect($edit)->assertSessionHasErrors('category_status')->assertSessionMissing('status');
        $this->get($edit)->assertOk()
            ->assertSee('class="feedback-toast feedback-toast--error" data-feedback-toast', false)
            ->assertDontSee('class="feedback-toast" data-feedback-toast', false)
            ->assertSee('Status kategori buku harus aktif atau nonaktif.');
        $this->assertDatabaseHas('kategori_buku', ['id' => $kategori->id, 'nama' => $kategori->nama, 'deskripsi' => null]);

        $kategori->delete();
        $this->get($edit)->assertNotFound();
        $this->put($update, $data)->assertNotFound();
    }

    public function test_kegagalan_sistem_saat_update_mempertahankan_data_lama_tanpa_pesan_sukses(): void
    {
        $this->masukSebagaiPustakawan();
        $kategori = KategoriBuku::create(['nama' => (string) Str::uuid(), 'deskripsi' => 'Data lama', 'aktif' => true]);
        KategoriBuku::updated(function () {
            throw new QueryException('pgsql', 'update kategori_buku', [], new RuntimeException('Kegagalan database uji'));
        });

        $edit = route('pustakawan.kategori-buku.edit', $kategori);
        $pesan = 'Kategori buku gagal diperbarui. Silakan coba lagi.';
        $this->put(route('pustakawan.kategori-buku.update', $kategori), [
            'nama' => (string) Str::uuid(), 'deskripsi' => 'Perubahan gagal', 'category_status' => 'inactive',
        ])->assertRedirect($edit)->assertSessionHasErrors(['simpan' => $pesan])->assertSessionMissing('status');
        $this->get($edit)->assertOk()->assertSee($pesan)->assertSee('Perubahan gagal');
        $this->assertDatabaseHas('kategori_buku', [
            'id' => $kategori->id, 'nama' => $kategori->nama, 'deskripsi' => 'Data lama', 'aktif' => true,
        ]);
    }

    public function test_edit_dan_update_hanya_dapat_diakses_pustakawan(): void
    {
        $kategori = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $edit = route('pustakawan.kategori-buku.edit', $kategori);
        $update = route('pustakawan.kategori-buku.update', $kategori);

        $this->get($edit)->assertRedirectToRoute('login');
        $this->put($update)->assertRedirectToRoute('login');
        $this->actingAs(new Pengguna)->withSession(['peran_aktif' => 'siswa']);
        $this->get($edit)->assertForbidden();
        $this->put($update)->assertForbidden();
    }

    public function test_input_tidak_valid_ditolak_termasuk_nama_kategori_yang_dihapus(): void
    {
        $this->masukSebagaiPustakawan();
        $kategori = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $kategori->delete();

        $this->from(route('pustakawan.kategori-buku.create'))
            ->post(route('pustakawan.kategori-buku.store'), [
                'nama' => $kategori->nama,
                'category_status' => 'lainnya',
            ])
            ->assertRedirectToRoute('pustakawan.kategori-buku.create')
            ->assertSessionHasErrors(['nama', 'deskripsi', 'category_status']);

        $this->get(route('pustakawan.kategori-buku.create'))
            ->assertOk()
            ->assertSee('Nama kategori buku sudah digunakan.')
            ->assertSee('Deskripsi kategori buku wajib diisi.')
            ->assertSee('Status kategori buku harus aktif atau nonaktif.')
            ->assertSee('value="'.$kategori->nama.'"', false);
    }

    public function test_penghapusan_lunak_mempertahankan_kategori_yang_terkait_buku(): void
    {
        $this->masukSebagaiPustakawan();
        $kategori = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $kategoriTerpakai = KategoriBuku::create(['nama' => (string) Str::uuid()]);
        $penggunaId = DB::table('pengguna')->insertGetId([
            'username' => (string) Str::uuid(),
            'password_hash' => Str::random(),
            'jenis_akun' => 'staf',
        ]);
        $bukuId = DB::table('buku')->insertGetId([
            'judul' => 'Buku pengujian',
            'penulis' => 'Penulis pengujian',
            'dibuat_oleh' => $penggunaId,
        ]);
        $pivot = ['buku_id' => $bukuId, 'kategori_buku_id' => $kategoriTerpakai->id];
        DB::table('buku_kategori')->insert($pivot);

        $this->delete(route('pustakawan.kategori-buku.destroy', $kategori))
            ->assertRedirectToRoute('pustakawan.kategori-buku.index')->assertSessionHas('status');
        $this->assertSoftDeleted($kategori);

        $this->delete(route('pustakawan.kategori-buku.destroy', $kategoriTerpakai))
            ->assertRedirectToRoute('pustakawan.kategori-buku.index')->assertSessionHasErrors('kategori_buku');
        $this->assertNotSoftDeleted($kategoriTerpakai);
        $this->assertDatabaseHas('buku_kategori', $pivot);
        $this->assertDatabaseHas('buku', ['id' => $bukuId]);
    }

    public function test_pengunjung_dan_pengguna_tanpa_peran_pustakawan_ditolak(): void
    {
        $index = route('pustakawan.kategori-buku.index');
        $this->get($index)->assertRedirectToRoute('login');

        $this->actingAs(new Pengguna)->withSession(['peran_aktif' => 'siswa']);
        $this->get($index)->assertForbidden();
        $this->post(route('pustakawan.kategori-buku.store'))->assertForbidden();
        $this->delete(route('pustakawan.kategori-buku.destroy', 1))->assertForbidden();
    }

    private function masukSebagaiPustakawan(): void
    {
        $pengguna = new class(['username' => 'pustakawan-uji']) extends Pengguna
        {
            public function punyaPeran(string ...$kode): bool
            {
                return $kode === ['pustakawan'];
            }
        };

        $this->withoutVite();
        $this->actingAs($pengguna)->withSession(['peran_aktif' => 'pustakawan']);
    }
}
