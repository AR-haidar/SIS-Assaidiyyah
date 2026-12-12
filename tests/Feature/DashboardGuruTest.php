<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use App\Models\Peran;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class DashboardGuruTest extends TestCase
{
    use DatabaseTransactions;

    public function test_ringkasan_hanya_menghitung_presensi_guru_yang_login(): void
    {
        $guru = $this->akun('guru');
        $pegawai = Pegawai::create(['pengguna_id' => $guru->id]);
        $rekan = Pegawai::create(['pengguna_id' => $this->akun('guru')->id]);

        foreach (['hadir', 'hadir', 'izin_tugas_luar', 'sakit'] as $index => $status) {
            $pegawai->presensi()->create([
                'tanggal' => '2026-11-0'.($index + 1),
                'status' => $status,
                'sumber' => 'manual',
            ]);
        }

        $pegawai->presensi()->create([
            'tanggal' => '2026-11-05', 'status' => 'hadir', 'sumber' => 'manual',
        ])->delete();
        $rekan->presensi()->create([
            'tanggal' => '2026-11-01', 'status' => 'sakit', 'sumber' => 'manual',
            'keterangan' => 'Catatan pribadi guru lain',
        ]);

        $this->actingAs($guru)->withSession(['peran_aktif' => 'guru']);
        $this->get('/guru/dashboard')->assertOk()
            ->assertSee('<strong>50 %</strong>', false)
            ->assertSee('<span>TOTAL HARI HADIR KERJA</span><strong>2 <small>Hari</small></strong>', false)
            ->assertSee('<span>IZIN &amp; DINAS LUAR<br>RESMI</span><strong>1 <small>Hari</small></strong>', false)
            ->assertSee('<span>SAKIT / ALASAN MEDIS</span><strong>1 <small>Hari</small></strong>', false)
            ->assertDontSee('Catatan pribadi guru lain');
    }

    public function test_guru_tetap_dapat_membuka_dashboard_tanpa_presensi(): void
    {
        $guru = $this->akun('guru');
        $this->actingAs($guru)->withSession(['peran_aktif' => 'guru']);
        $this->get('/guru')->assertRedirectToRoute('guru.dashboard');
        $this->get('/guru/dashboard')->assertOk()->assertViewHas('hariHadir', 0);

        Pegawai::create(['pengguna_id' => $guru->id]);

        $this->get('/guru/dashboard')->assertOk()
            ->assertSee('<strong>- %</strong>', false)
            ->assertViewHasAll(['hariHadir' => 0, 'hariIzin' => 0, 'hariSakit' => 0]);
    }

    public function test_dashboard_guru_memerlukan_login_dan_peran_guru(): void
    {
        $this->get('/guru/dashboard')->assertRedirectToRoute('login');

        $this->actingAs($this->akun('siswa'))->withSession(['peran_aktif' => 'siswa']);
        $this->get('/guru/dashboard')->assertForbidden();
        $this->withSession(['peran_aktif' => 'guru'])->get('/guru/dashboard')->assertForbidden();
    }

    public function test_pengumuman_hanya_menampilkan_sasaran_guru_yang_masih_tayang_dan_terurut(): void
    {
        $guru = $this->akun('guru');
        $guruId = $guru->peran()->firstOrFail()->id;
        $siswaId = $this->akun('siswa')->peran()->firstOrFail()->id;
        $waliKelasId = $this->akun('wali_kelas')->peran()->firstOrFail()->id;
        $keuanganId = $this->akun('keuangan')->peran()->firstOrFail()->id;
        $guru->peran()->attach($waliKelasId);
        $tahun = TahunAjaran::firstOrCreate(
            ['kode' => '2080/2081'],
            ['tanggal_mulai' => '2080-07-01', 'tanggal_selesai' => '2081-06-30'],
        );
        $rombel = Rombel::create(['tahun_ajaran_id' => $tahun->id, 'tingkat' => 5, 'nama' => 'Rombel Uji']);
        $kategoriGuru = $this->kategoriPengumuman('Agenda Pendidik');
        $kategoriLain = $this->kategoriPengumuman('Kategori Terbatas');

        $this->pengumuman($guru, 'Warta lama disematkan', ['disematkan' => true, 'tanggal_terbit' => now()->subDays(4)]);
        $iniUntukGuru = $this->pengumuman($guru, 'Warta terbaru khusus guru', [
            'kategori_id' => $kategoriGuru->id, 'isi' => '<p>Ringkasan kegiatan untuk pendidik.</p>',
        ], ['jenis_sasaran' => 'peran', 'peran_id' => $guruId]);
        $iniUntukGuru->sasaran()->create(['jenis_sasaran' => 'peran', 'peran_id' => $siswaId]);
        $this->pengumuman($guru, 'Warta lama untuk semua', ['tanggal_terbit' => now()->subDays(2)]);

        foreach (['Warta khusus siswa' => $siswaId, 'Warta khusus wali kelas' => $waliKelasId, 'Warta khusus keuangan' => $keuanganId] as $judul => $peranId) {
            $this->pengumuman($guru, $judul, ['kategori_id' => $kategoriLain->id], ['jenis_sasaran' => 'peran', 'peran_id' => $peranId]);
        }
        $this->pengumuman($guru, 'Warta khusus rombel', [], ['jenis_sasaran' => 'rombel', 'rombel_id' => $rombel->id]);
        $this->pengumuman($guru, 'Warta draf', ['status' => 'draft']);
        $this->pengumuman($guru, 'Warta arsip', ['status' => 'arsip']);
        $this->pengumuman($guru, 'Warta terjadwal', ['tanggal_terbit' => now()->addDay()]);
        $this->pengumuman($guru, 'Warta kedaluwarsa', ['tayang_selesai' => now()->subSecond()]);

        $this->actingAs($guru)->withSession(['peran_aktif' => 'guru']);
        $this->get('/guru/dashboard')->assertOk()
            ->assertSeeInOrder(['Warta lama disematkan', 'Warta terbaru khusus guru', 'Warta lama untuk semua'])
            ->assertViewHas('daftarPengumuman', fn ($daftar) => $daftar->count() === 3)
            ->assertSee('Ringkasan kegiatan untuk pendidik.')
            ->assertSee($iniUntukGuru->tanggal_terbit->translatedFormat('d M Y'))
            ->assertSee('Agenda Pendidik')
            ->assertDontSee('Kategori Terbatas')
            ->assertDontSee('Belum ada pengumuman aktif');
    }

    public function test_pencarian_pengumuman_guru_memprioritaskan_kecocokan_dan_dapat_difilter(): void
    {
        $guru = $this->akun('guru');
        $agenda = $this->kategoriPengumuman('Agenda Madrasah');
        $edaran = $this->kategoriPengumuman('Surat Edaran Uji');

        $this->pengumuman($guru, 'Madrasah', ['kategori_id' => $edaran->id]);
        $this->pengumuman($guru, 'Pengumuman Madrasah', ['kategori_id' => $agenda->id]);
        $this->pengumuman($guru, 'Madrsah', ['kategori_id' => $agenda->id, 'disematkan' => true]);
        $this->pengumuman($guru, 'Undangan Pekan Buku', ['kategori_id' => $edaran->id, 'isi' => 'Rangkaian kegiatan literasi.']);

        $this->actingAs($guru)->withSession(['peran_aktif' => 'guru']);
        $cari = fn (string $kata, array $filter = []) => $this->get(
            route('guru.dashboard', ['search' => $kata] + $filter),
            ['X-Guru-Announcement-Fragment' => '1'],
        )->assertOk()->assertHeader('Vary', 'X-Guru-Announcement-Fragment');

        $cari('MADRASAH')->assertSeeInOrder(
            ['<h3>Madrasah</h3>', '<h3>Pengumuman Madrasah</h3>', '<h3>Madrsah</h3>'], false,
        )->assertDontSee('Rekapitulasi Presensi Pegawai');
        $cari('madra')->assertSee('Pengumuman Madrasah');
        $cari('pengumamn')->assertSee('Pengumuman Madrasah');
        $cari('madrsah')->assertSee('<h3>Madrasah</h3>', false);
        $cari('kegitan')->assertSee('Undangan Pekan Buku');
        $cari('literasi')->assertSee('Undangan Pekan Buku');
        $cari('madrasah', ['category' => $agenda->id, 'status' => 'terbit'])
            ->assertSee('Pengumuman Madrasah')->assertDontSee('<h3>Madrasah</h3>', false);
        $cari('kegitan', ['category' => $agenda->id])->assertSee('Tidak ada pengumuman yang cocok');
        $cari('kata tidak cocok zzz')->assertSee('Tidak ada pengumuman yang cocok');
        $this->get(route('guru.dashboard', ['search' => 'madrasah', 'category' => $agenda->id]))
            ->assertOk()->assertSee('value="madrasah"', false)->assertSee('class="active" data-announcement-tab="'.$agenda->id.'"', false);
    }

    public function test_panel_membedakan_belum_ada_pengumuman_aktif_dari_hasil_pencarian_kosong(): void
    {
        $guru = $this->akun('guru');
        $this->pengumuman($guru, 'Masih draf', ['status' => 'draft']);
        $this->actingAs($guru)->withSession(['peran_aktif' => 'guru']);

        $this->get('/guru/dashboard')->assertOk()
            ->assertSee('Belum ada pengumuman aktif')->assertDontSee('Masih draf');
        $this->get('/guru/dashboard?search=warta', ['X-Guru-Announcement-Fragment' => '1'])->assertOk()
            ->assertSee('Belum ada pengumuman aktif')->assertDontSee('Tidak ada pengumuman yang cocok');
    }

    private function kategoriPengumuman(string $label): Referensi
    {
        return Referensi::create(['kelompok' => 'kategori_pengumuman', 'kode' => Str::uuid()->toString(), 'label' => $label]);
    }

    private function pengumuman(Pengguna $guru, string $judul, array $data = [], array $sasaran = ['jenis_sasaran' => 'publik']): Pengumuman
    {
        $pengumuman = Pengumuman::create($data + [
            'judul' => $judul, 'dibuat_oleh' => $guru->id, 'status' => 'terbit', 'tanggal_terbit' => now()->subHour(),
        ]);
        $pengumuman->sasaran()->create($sasaran);

        return $pengumuman;
    }

    private function akun(string $kodePeran): Pengguna
    {
        $pengguna = Pengguna::create([
            'username' => (string) Str::uuid(),
            'password_hash' => Str::random(),
            'jenis_akun' => $kodePeran === 'siswa' ? 'siswa' : 'staf',
        ]);
        $peran = Peran::firstOrCreate(['kode' => $kodePeran], ['nama' => ucfirst($kodePeran)]);
        $pengguna->peran()->attach($peran->id);

        return $pengguna;
    }
}
