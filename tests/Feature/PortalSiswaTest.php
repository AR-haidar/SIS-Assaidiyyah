<?php

namespace Tests\Feature;

use App\Enums\JenisAkun;
use App\Enums\JenisBerkasSiswa;
use App\Enums\JenisKelamin;
use App\Enums\NamaSemester;
use App\Enums\StatusDataSiswa;
use App\Enums\StatusPengumuman;
use App\Enums\StatusPresensiSiswa;
use App\Models\Berkas;
use App\Models\JenisTagihan;
use App\Models\Pegawai;
use App\Models\PengaturanKeuangan;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use App\Models\Peran;
use App\Models\PresensiSiswa;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\SiswaRombel;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalSiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_seluruh_halaman_dan_alur_role_siswa_berjalan_normal(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        Sekolah::query()->create([
            'nama' => 'MI Assaidiyyah Cipanas',
            'npsn' => '60708123',
            'alamat' => 'Jl. Raya Cipanas No. 1',
        ]);

        $peranSiswa = Peran::query()->firstOrCreate(['kode' => 'siswa'], ['nama' => 'Siswa']);
        $peranGuru = Peran::query()->firstOrCreate(['kode' => 'guru'], ['nama' => 'Guru']);

        $statusMasuk = Referensi::query()->firstOrCreate(
            ['kelompok' => 'status_masuk_siswa', 'kode' => 'siswa_baru'],
            ['label' => 'Siswa Baru', 'urutan' => 1, 'aktif' => true],
        );
        $statusKesiswaan = Referensi::query()->firstOrCreate(
            ['kelompok' => 'status_kesiswaan', 'kode' => 'aktif'],
            ['label' => 'Aktif', 'urutan' => 1, 'aktif' => true],
        );
        $pekerjaanAyah = Referensi::query()->firstOrCreate(
            ['kelompok' => 'pekerjaan_orang_tua', 'kode' => 'wiraswasta'],
            ['label' => 'Wiraswasta', 'urutan' => 1, 'aktif' => true],
        );
        $metodeTransfer = Referensi::query()->firstOrCreate(
            ['kelompok' => 'metode_pembayaran', 'kode' => 'transfer_bank'],
            ['label' => 'Transfer Bank', 'urutan' => 1, 'aktif' => true],
        );
        Referensi::query()->firstOrCreate(
            ['kelompok' => 'metode_pembayaran', 'kode' => 'qris'],
            ['label' => 'QRIS', 'urutan' => 2, 'aktif' => true],
        );

        $ta = TahunAjaran::query()->create([
            'kode' => '2026/2027',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2027-06-30',
            'aktif' => true,
        ]);

        $semester = Semester::query()->create([
            'tahun_ajaran_id' => $ta->getKey(),
            'nama' => NamaSemester::Ganjil,
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'aktif' => true,
        ]);

        $akunWali = Pengguna::query()->create([
            'username' => 'wali_siswa_uji',
            'password_hash' => Hash::make('password123'),
            'jenis_akun' => JenisAkun::Staf,
            'nama_lengkap' => 'Ustadzah Fatimah',
            'aktif' => true,
        ]);
        $akunWali->peran()->attach($peranGuru->getKey());

        $wali = Pegawai::query()->create([
            'pengguna_id' => $akunWali->getKey(),
            'nama_lengkap' => 'Ustadzah Fatimah',
        ]);

        $rombel = Rombel::query()->create([
            'tahun_ajaran_id' => $ta->getKey(),
            'tingkat' => 5,
            'nama' => '5A',
            'wali_kelas_id' => $wali->getKey(),
        ]);

        $akunSiswa = Pengguna::query()->create([
            'username' => '0012345678',
            'password_hash' => Hash::make('123456'),
            'jenis_akun' => JenisAkun::Siswa,
            'nama_lengkap' => 'Muhammad Pratama',
            'aktif' => true,
        ]);
        $akunSiswa->peran()->attach($peranSiswa->getKey());

        $siswa = Siswa::query()->create([
            'pengguna_id' => $akunSiswa->getKey(),
            'nis' => '2026001',
            'nisn' => '0012345678',
            'nik' => '3203011234567890',
            'nama_lengkap' => 'Muhammad Pratama',
            'tempat_lahir' => 'Cianjur',
            'tanggal_lahir' => '2015-05-10',
            'jenis_kelamin' => JenisKelamin::L,
            'alamat' => 'Kp. Cipanas RT 01 RW 02',
            'tahun_masuk' => 2024,
            'status_masuk_id' => $statusMasuk->getKey(),
            'status_kesiswaan_id' => $statusKesiswaan->getKey(),
            'status_data' => StatusDataSiswa::Terverifikasi,
            'nama_ayah' => 'Bapak Pratama',
            'nik_ayah' => '3203011002820001',
            'pekerjaan_ayah_id' => $pekerjaanAyah->getKey(),
            'nama_ibu' => 'Ibu Pratama',
            'nik_ibu' => '3203014503840001',
            'nama_wali' => 'Bapak Ahmad',
            'no_whatsapp_orang_tua' => '081234567890',
        ]);

        SiswaRombel::query()->create([
            'siswa_id' => $siswa->getKey(),
            'rombel_id' => $rombel->getKey(),
        ]);

        // Pasfoto di disk public
        $pathFoto = 'siswa/1/pasfoto/test.png';
        Storage::disk('public')->put($pathFoto, UploadedFile::fake()->image('foto.png')->get());
        $berkasFoto = Berkas::query()->create([
            'nama_asli' => 'foto.png',
            'path' => $pathFoto,
            'disk' => 'public',
            'mime' => 'image/png',
            'ukuran_byte' => 1024,
            'diunggah_oleh' => $akunWali->getKey(),
        ]);
        $siswa->setBerkas(JenisBerkasSiswa::Pasfoto, $berkasFoto->getKey());

        // Presensi
        PresensiSiswa::query()->create([
            'siswa_id' => $siswa->getKey(),
            'rombel_id' => $rombel->getKey(),
            'tanggal' => '2026-12-15',
            'status' => StatusPresensiSiswa::Hadir,
            'dicatat_oleh' => $akunWali->getKey(),
        ]);

        // Pengumuman + lampiran
        $pathLampiran = 'pengumuman/lampiran/edaran.pdf';
        Storage::disk('local')->put($pathLampiran, '%PDF-1.4 dummy');
        $berkasLampiran = Berkas::query()->create([
            'nama_asli' => 'Surat-Edaran-PAS.pdf',
            'path' => $pathLampiran,
            'disk' => 'local',
            'mime' => 'application/pdf',
            'ukuran_byte' => 512,
            'diunggah_oleh' => $akunWali->getKey(),
        ]);

        $pengumuman = Pengumuman::query()->create([
            'judul' => 'Jadwal PAS Semester Ganjil',
            'isi' => 'Pelaksanaan PAS dimulai hari Senin.',
            'nomor_surat' => '010/MI-ASS/XII/2026',
            'status' => StatusPengumuman::Terbit,
            'tanggal_terbit' => now('Asia/Jakarta')->toDateString(),
            'tayang_selesai' => now('Asia/Jakarta')->addDays(7)->toDateString(),
            'dibuat_oleh' => $akunWali->getKey(),
        ]);
        $pengumuman->lampiran()->attach($berkasLampiran->getKey());
        DB::table('pengumuman_sasaran')->insert([
            'pengumuman_id' => $pengumuman->getKey(),
            'jenis_sasaran' => 'rombel',
            'rombel_id' => $rombel->getKey(),
            'dibuat_pada' => now(),
            'diubah_pada' => now(),
        ]);

        // Pengaturan Keuangan (Rekening + QRIS) & Tagihan
        $pathQris = 'keuangan/qris/qris.png';
        Storage::disk('local')->put($pathQris, UploadedFile::fake()->image('qris.png')->get());
        $berkasQris = Berkas::query()->create([
            'nama_asli' => 'qris.png',
            'path' => $pathQris,
            'disk' => 'local',
            'mime' => 'image/png',
            'ukuran_byte' => 1024,
            'diunggah_oleh' => $akunWali->getKey(),
        ]);
        PengaturanKeuangan::query()->create([
            'bank_nama' => 'Bank BSI',
            'bank_nomor_rekening' => '7123456789',
            'bank_pemilik_rekening' => 'MI Assaidiyyah',
            'qris_berkas_id' => $berkasQris->getKey(),
        ]);

        $jenisTagihan = JenisTagihan::query()->create([
            'nama' => 'Infaq Bulanan',
            'bulanan' => true,
            'aktif' => true,
        ]);
        $tagihan = Tagihan::query()->create([
            'siswa_id' => $siswa->getKey(),
            'jenis_tagihan_id' => $jenisTagihan->getKey(),
            'tahun_ajaran_id' => $ta->getKey(),
            'periode_bulan' => '2026-12-01',
            'nominal' => 150000,
            'jatuh_tempo' => '2026-12-25',
        ]);

        $client = $this->actingAs($akunSiswa)->withSession(['peran_aktif' => 'siswa']);

        // 1. Dashboard Siswa (nama sekolah dinamis, pasfoto URL, pengumuman hari ini WIB, nomor surat, lampiran, perpustakaan link)
        $client->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertSee('MI Assaidiyyah Cipanas')
            ->assertSee(route('siswa.profil.pasfoto'))
            ->assertSee('Jadwal PAS Semester Ganjil')
            ->assertSee('010/MI-ASS/XII/2026')
            ->assertSee('Surat-Edaran-PAS.pdf')
            ->assertSee('Perpustakaan Digital');

        // 2. Streaming Pasfoto (dari disk public)
        $client->get(route('siswa.profil.pasfoto'))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        // 3. Unduh/Lihat Lampiran Pengumuman
        $client->get(route('siswa.pengumuman.lampiran', ['pengumuman' => $pengumuman, 'berkas' => $berkasLampiran]))
            ->assertOk();

        // 4. Data Diri Siswa (semua kolom nyata terhubung + tanggal ID)
        $client->get(route('siswa.profil.show'))
            ->assertOk()
            ->assertSee('2024')
            ->assertSee('Siswa Baru')
            ->assertSee('Bapak Pratama')
            ->assertSee('3203011002820001')
            ->assertSee('Ibu Pratama')
            ->assertSee('3203014503840001')
            ->assertSee('Bapak Ahmad')
            ->assertSee('Kp. Cipanas RT 01 RW 02')
            ->assertSee('10 Mei 2015');

        // 5. Absensi Siswa (default + filter semester & bulan + hari/bulan Indonesia)
        $client->get(route('siswa.absensi.index'))
            ->assertOk()
            ->assertSee('Selasa, 15 Des 2026');

        $client->get(route('siswa.absensi.index', ['semester' => $semester->nama->value, 'bulan' => 12]))
            ->assertOk()
            ->assertSee('Selasa, 15 Des 2026');

        // 6. Tagihan & Detail Tagihan (termasuk Rekening Transfer Sekolah tanpa error $pengaturanKeuangan!)
        $client->get(route('siswa.tagihan.index'))
            ->assertOk()
            ->assertSee('Infaq Bulanan');

        $client->get(route('siswa.tagihan.show', $tagihan))
            ->assertOk()
            ->assertSee('Bank BSI')
            ->assertSee('7123456789');

        // 7. Metode Transfer Bank & QRIS + Ajukan Pembayaran
        $client->get(route('siswa.tagihan.pembayaran', ['tagihan' => $tagihan, 'metode' => 'transfer_bank']))
            ->assertOk()
            ->assertSee('Bank BSI')
            ->assertSee('7123456789');

        $client->get(route('siswa.tagihan.pembayaran', ['tagihan' => $tagihan, 'metode' => 'qris']))
            ->assertOk()
            ->assertSee(route('siswa.tagihan.qris'));

        $client->get(route('siswa.tagihan.qris'))
            ->assertOk();

        $client->post(route('siswa.tagihan.konfirmasi-pembayaran', ['tagihan' => $tagihan, 'metode' => 'transfer_bank']), [
            'nominal' => 150000,
            'metode_pembayaran_id' => $metodeTransfer->getKey(),
            'bukti_berkas' => UploadedFile::fake()->image('struk.jpg'),
        ])->assertRedirect(route('siswa.tagihan.show', ['tagihan' => $tagihan]));

        // 8. Akses Perpustakaan Digital dari akun siswa
        $client->get(route('publik.perpustakaan.index'))
            ->assertOk();
    }
}
