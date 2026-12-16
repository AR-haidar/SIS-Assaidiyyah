<?php

namespace Tests\Feature;

use App\Enums\StatusPengumuman;
use App\Enums\StatusPresensiPegawai;
use App\Enums\StatusValidasiPresensi;
use App\Enums\StatusVerifikasi;
use App\Enums\SumberPembayaran;
use App\Enums\SumberPresensi;
use App\Models\JenisTagihan;
use App\Models\Pegawai;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use App\Models\Peran;
use App\Models\PresensiPegawai;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Services\Keuangan\ValidasiQrisService;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalKeuanganTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_perbaikan_role_keuangan_berjalan_normal(): void
    {
        $peranKeuangan = Peran::query()->create(['kode' => 'keuangan', 'nama' => 'Keuangan']);
        $peranGuru = Peran::query()->create(['kode' => 'guru', 'nama' => 'Guru']);
        $peranSiswa = Peran::query()->create(['kode' => 'siswa', 'nama' => 'Siswa']);

        Sekolah::query()->create([
            'nama' => "MI Assa'idiyyah Cipanas",
            'npsn' => '60707200',
            'alamat' => 'Cipanas',
        ]);

        $staf = Pengguna::query()->create([
            'username' => 'staf_keuangan_test',
            'password_hash' => Hash::make('rahasia123'),
            'jenis_akun' => 'staf',
            'aktif' => true,
        ]);
        $staf->peran()->attach($peranKeuangan);

        $akunGuru = Pengguna::query()->create([
            'username' => 'guru_absen_test',
            'password_hash' => Hash::make('rahasia123'),
            'jenis_akun' => 'staf',
            'aktif' => true,
        ]);
        $akunGuru->peran()->attach($peranGuru);

        $pegawaiGuru = Pegawai::query()->create([
            'pengguna_id' => $akunGuru->id,
            'nama_lengkap' => 'Ustadz Ahmad Fauzi',
            'aktif' => true,
        ]);

        PresensiPegawai::query()->create([
            'pegawai_id' => $pegawaiGuru->id,
            'tanggal' => '2026-12-10',
            'jam_masuk' => '07:15:00',
            'status' => StatusPresensiPegawai::Hadir,
            'status_validasi' => StatusValidasiPresensi::Valid,
            'sumber' => SumberPresensi::Manual,
        ]);

        // 1. Edit pengumuman memuat sasaran yang tersimpan & daftar bebas mojibake
        $kategori = Referensi::query()->create([
            'kelompok' => 'kategori_pengumuman',
            'kode' => 'keuangan',
            'label' => 'Keuangan',
            'urutan' => 1,
            'aktif' => true,
        ]);

        $pengumuman = Pengumuman::query()->create([
            'judul' => 'Pengumuman Pembayaran SPP Desember',
            'isi' => 'Harap segera melunasi tagihan.',
            'kategori_id' => $kategori->id,
            'status' => StatusPengumuman::Terbit,
            'tanggal_terbit' => '2026-12-10 08:00:00',
            'dibuat_oleh' => $staf->id,
        ]);

        DB::table('pengumuman_sasaran')->insert([
            'pengumuman_id' => $pengumuman->id,
            'jenis_sasaran' => 'peran',
            'peran_id' => $peranSiswa->id,
            'dibuat_pada' => now(),
            'diubah_pada' => now(),
        ]);

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.pengumuman.index'))
            ->assertOk()
            ->assertSeeText('Pengumuman Pembayaran Infaq Desember')
            ->assertSeeText('10 Des 2026')
            ->assertDontSee('â€”', false)
            ->assertDontSee('â€œ', false)
            ->assertDontSeeText('Pengumuman Pembayaran SPP Desember');

        $editResponse = $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.pengumuman.edit', $pengumuman))
            ->assertOk();

        $this->assertMatchesRegularExpression(
            '/<input[^>]*name="sasaran\[\]"[^>]*value="murid"[^>]*checked/i',
            $editResponse->getContent(),
        );

        // 2. Detail absensi guru menampilkan kolom Waktu (WIB) & sidebar tetap aktif
        $detailAbsensi = $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.rekap_absensi_guru.show', $pegawaiGuru->id))
            ->assertOk()
            ->assertSeeText('Waktu')
            ->assertSeeText('07:15 WIB')
            ->assertSeeText('10 Des 2026');

        $this->assertMatchesRegularExpression(
            '/keuangan\/rekap-absensi-guru"[^>]*class="sidebar-nav-item active"/s',
            $detailAbsensi->getContent(),
        );

        // 3. Istilah Infaq & tanggal Indonesia di pilih metode dan metode pembayaran
        $tahunAjaran = TahunAjaran::query()->create([
            'kode' => '2026/2027',
            'aktif' => true,
        ]);
        $rombel = Rombel::query()->create([
            'tahun_ajaran_id' => $tahunAjaran->id,
            'tingkat' => 4,
            'nama' => '4A',
        ]);
        $siswa = Siswa::query()->create([
            'nama_lengkap' => 'Budi Santoso',
            'nisn' => '0099887766',
        ]);
        $rombel->siswa()->attach($siswa->id);

        $jenisSpp = JenisTagihan::query()->create([
            'nama' => 'SPP',
            'bulanan' => true,
            'aktif' => true,
        ]);
        Referensi::query()->create([
            'kelompok' => 'metode_pembayaran',
            'kode' => 'tunai',
            'label' => 'Tunai',
            'urutan' => 1,
            'aktif' => true,
        ]);

        $tagihan = Tagihan::query()->create([
            'siswa_id' => $siswa->id,
            'jenis_tagihan_id' => $jenisSpp->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'periode_bulan' => '2026-12-01',
            'nominal' => 150000,
            'jatuh_tempo' => '2026-12-20',
        ]);

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.pembayaran.pilih-metode', $tagihan))
            ->assertOk()
            ->assertSeeText('Infaq')
            ->assertSeeText('Desember 2026')
            ->assertDontSeeText('SPP');

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.pembayaran.metode', ['tagihan' => $tagihan, 'metode' => 'tunai']))
            ->assertOk()
            ->assertSeeText('Infaq')
            ->assertSeeText('20 Des 2026')
            ->assertDontSeeText('SPP');

        // 4. Notifikasi status memakai banner inline (konsisten dengan Operator/Kepala) dan tidak dobel
        $htmlPengaturan = $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan', 'status' => 'Pengaturan pembayaran berhasil disimpan.'])
            ->get(route('keuangan.pembayaran.pengaturan'))
            ->assertOk()
            ->assertSee('keuangan-status-alert is-success', false)
            ->assertSeeText('Pengaturan pembayaran berhasil disimpan.')
            ->getContent();

        // 5. Input tagihan menampilkan format Rupiah dan backend menerima nominal berformat ribuan
        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.tagihan.create'))
            ->assertOk()
            ->assertSee('keuangan-nominal-display', false)
            ->assertSeeText('Rp');

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.tagihan.massal'), [
                'tahun_ajaran_id' => $tahunAjaran->id,
                'jenis_tagihan_id' => $jenisSpp->id,
                'siswa_ids' => [$siswa->id],
                'periode_bulan' => '2027-01',
                'jatuh_tempo' => '2027-01-15',
                'nominal' => 'Rp 250.000',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tagihan', [
            'siswa_id' => $siswa->id,
            'jenis_tagihan_id' => $jenisSpp->id,
            'nominal' => 250000,
        ]);
    }

    public function test_upload_qris_menolak_gambar_biasa_dan_qr_non_qris_serta_menerima_qris_valid(): void
    {
        Storage::fake('local');

        $peranKeuangan = Peran::query()->create(['kode' => 'keuangan', 'nama' => 'Keuangan']);
        $staf = Pengguna::query()->create([
            'username' => 'staf_qris_test',
            'password_hash' => Hash::make('rahasia123'),
            'jenis_akun' => 'staf',
            'aktif' => true,
        ]);
        $staf->peran()->attach($peranKeuangan);

        // 1. Foto biasa tanpa QR harus ditolak
        $fotoBiasa = UploadedFile::fake()->image('bukan-qris.png', 300, 300);
        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.pembayaran.simpan-pengaturan'), [
                'qris' => $fotoBiasa,
            ])
            ->assertSessionHasErrors('qris');

        // 2. QR Code biasa (URL website, bukan QRIS EMVCo) harus ditolak
        $qrUrlPath = tempnam(sys_get_temp_dir(), 'qr_url_').'.png';
        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64' => false,
            'eccLevel' => EccLevel::M,
            'scale' => 6,
            'imageTransparent' => false,
        ]);
        file_put_contents($qrUrlPath, (new QRCode($options))->render('https://mi-assaidiyyah.sch.id'));

        try {
            $fileQrUrl = new UploadedFile($qrUrlPath, 'qr-biasa.png', 'image/png', null, true);
            $this->actingAs($staf)
                ->withSession(['peran_aktif' => 'keuangan'])
                ->post(route('keuangan.pembayaran.simpan-pengaturan'), [
                    'qris' => $fileQrUrl,
                ])
                ->assertSessionHasErrors('qris');
        } finally {
            @unlink($qrUrlPath);
        }

        // 3. QRIS resmi EMVCo Indonesia (dengan CRC-16 valid) harus diterima
        $service = app(ValidasiQrisService::class);
        $tanpaCrc = '00020101021126610014COM.GO-JEK.WWW01189360091430000000010210G0000000010303UMI'
            .'51440014ID.CO.QRIS.WWW0215ID10200000000010303UMI'
            .'5204829953033605802ID5914MI ASSAIDIYYAH6007CIANJUR6105432536304';
        $payloadQris = $tanpaCrc.$service->hitungCrc16($tanpaCrc);

        $qrValidPath = tempnam(sys_get_temp_dir(), 'qr_valid_').'.png';
        file_put_contents($qrValidPath, (new QRCode($options))->render($payloadQris));

        try {
            $fileQrValid = new UploadedFile($qrValidPath, 'qris-resmi.png', 'image/png', null, true);
            $this->actingAs($staf)
                ->withSession(['peran_aktif' => 'keuangan'])
                ->post(route('keuangan.pembayaran.simpan-pengaturan'), [
                    'bank_nama' => 'Bank BSI',
                    'bank_nomor_rekening' => '7123456789',
                    'bank_pemilik_rekening' => 'MI Assaidiyyah',
                    'qris' => $fileQrValid,
                ])
                ->assertSessionHasNoErrors()
                ->assertSessionHas('status', fn (string $msg) => str_contains($msg, 'MI ASSAIDIYYAH'));
        } finally {
            @unlink($qrValidPath);
        }

        // 4. Poster QRIS beresolusi besar (1800x2400 berbingkai) tidak boleh kehabisan memori & tetap terbaca
        $posterPath = tempnam(sys_get_temp_dir(), 'qr_poster_').'.png';
        $poster = imagecreatetruecolor(1800, 2400);
        $putih = imagecolorallocate($poster, 255, 255, 255);
        $merah = imagecolorallocate($poster, 210, 35, 42);
        imagefill($poster, 0, 0, $putih);
        imagefilledrectangle($poster, 0, 0, 1800, 340, $merah);

        $qrRaw = (new QRCode($options))->render($payloadQris);
        $qrImg = imagecreatefromstring($qrRaw);
        imagecopyresampled($poster, $qrImg, 250, 520, 0, 0, 1300, 1300, imagesx($qrImg), imagesy($qrImg));
        imagedestroy($qrImg);
        imagepng($poster, $posterPath, 6);
        imagedestroy($poster);

        try {
            $filePoster = new UploadedFile($posterPath, 'poster-qris-hd.png', 'image/png', null, true);
            $this->actingAs($staf)
                ->withSession(['peran_aktif' => 'keuangan'])
                ->post(route('keuangan.pembayaran.simpan-pengaturan'), [
                    'bank_nama' => 'Bank BSI',
                    'bank_nomor_rekening' => '7123456789',
                    'bank_pemilik_rekening' => 'MI Assaidiyyah',
                    'qris' => $filePoster,
                ])
                ->assertSessionHasNoErrors()
                ->assertSessionHas('status', fn (string $msg) => str_contains($msg, 'MI ASSAIDIYYAH'));

            // Referensi metode pembayaran 'qris' otomatis tersedia & aktif
            $this->assertDatabaseHas('referensi', [
                'kelompok' => 'metode_pembayaran',
                'kode' => 'qris',
                'aktif' => true,
            ]);
        } finally {
            @unlink($posterPath);
        }
    }

    public function test_kelola_tagihan_kwitansi_pdf_ekspor_dan_sinkronisasi_lintas_role(): void
    {
        $peranKeuangan = Peran::query()->create(['kode' => 'keuangan', 'nama' => 'Keuangan']);
        $peranSiswa = Peran::query()->create(['kode' => 'siswa', 'nama' => 'Siswa']);
        $peranKepala = Peran::query()->create(['kode' => 'kepala', 'nama' => 'Kepala Sekolah']);
        $peranWali = Peran::query()->create(['kode' => 'wali_kelas', 'nama' => 'Wali Kelas']);

        Sekolah::query()->create([
            'nama' => "MI Assa'idiyyah Cipanas",
            'npsn' => '60707200',
            'alamat' => 'Jl. Raya Cipanas No. 1',
            'telepon' => '0263-512345',
        ]);

        $staf = Pengguna::query()->create([
            'username' => 'staf_mantap',
            'password_hash' => Hash::make('rahasia123'),
            'jenis_akun' => 'staf',
            'aktif' => true,
        ]);
        $staf->peran()->attach($peranKeuangan);

        $kepala = Pengguna::query()->create([
            'username' => 'kepala_mantap',
            'password_hash' => Hash::make('rahasia123'),
            'jenis_akun' => 'staf',
            'aktif' => true,
        ]);
        $kepala->peran()->attach($peranKepala);

        $akunWali = Pengguna::query()->create([
            'username' => 'wali_mantap',
            'password_hash' => Hash::make('rahasia123'),
            'jenis_akun' => 'staf',
            'aktif' => true,
        ]);
        $akunWali->peran()->attach($peranWali);
        $pegawaiWali = Pegawai::query()->create([
            'pengguna_id' => $akunWali->id,
            'nama_lengkap' => 'Bu Siti Wali',
            'aktif' => true,
        ]);

        $tahun = TahunAjaran::query()->create(['kode' => '2026/2027', 'aktif' => true]);
        $rombel = Rombel::query()->create([
            'tahun_ajaran_id' => $tahun->id,
            'wali_kelas_id' => $pegawaiWali->id,
            'tingkat' => 5,
            'nama' => '5A',
        ]);

        $akunSiswa1 = Pengguna::query()->create([
            'username' => 'siswa_satu',
            'password_hash' => Hash::make('rahasia123'),
            'jenis_akun' => 'siswa',
            'aktif' => true,
        ]);
        $akunSiswa1->peran()->attach($peranSiswa);
        $siswa1 = Siswa::query()->create([
            'pengguna_id' => $akunSiswa1->id,
            'nama_lengkap' => 'Ahmad Dani',
            'nisn' => '0011223344',
        ]);
        $rombel->siswa()->attach($siswa1->id);

        $akunSiswa2 = Pengguna::query()->create([
            'username' => 'siswa_dua',
            'password_hash' => Hash::make('rahasia123'),
            'jenis_akun' => 'siswa',
            'aktif' => true,
        ]);
        $akunSiswa2->peran()->attach($peranSiswa);
        $siswa2 = Siswa::query()->create([
            'pengguna_id' => $akunSiswa2->id,
            'nama_lengkap' => 'Siti Aisyah',
            'nisn' => '0055667788',
        ]);
        $rombel->siswa()->attach($siswa2->id);

        $jenisSpp = JenisTagihan::query()->create(['nama' => 'SPP', 'bulanan' => true, 'aktif' => true]);
        $jenisBebas = JenisTagihan::query()->create(['nama' => 'Kegiatan', 'bulanan' => false, 'aktif' => true]);
        $metodeTunai = Referensi::query()->create([
            'kelompok' => 'metode_pembayaran',
            'kode' => 'tunai',
            'label' => 'Tunai',
            'urutan' => 1,
            'aktif' => true,
        ]);

        $tagihanBelum = Tagihan::query()->create([
            'siswa_id' => $siswa1->id,
            'jenis_tagihan_id' => $jenisSpp->id,
            'tahun_ajaran_id' => $tahun->id,
            'periode_bulan' => '2026-12-01',
            'nominal' => 100000,
            'jatuh_tempo' => '2026-12-10',
        ]);

        // 1. Edit tagihan belum bayar (format Rupiah) berhasil
        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->put(route('keuangan.tagihan.update', $tagihanBelum), [
                'nominal' => 'Rp 175.000',
                'jatuh_tempo' => '2026-12-25',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $this->assertSame(175000.0, (float) $tagihanBelum->fresh()->nominal);

        // 2. Proteksi hapus jenis tagihan yang masih dipakai, sementara yang belum dipakai boleh dihapus
        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->delete(route('keuangan.jenis-tagihan.destroy', $jenisSpp))
            ->assertSessionHas('error');
        $this->assertNotSoftDeleted($jenisSpp);

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->delete(route('keuangan.jenis-tagihan.destroy', $jenisBebas))
            ->assertSessionHas('status');
        $this->assertSoftDeleted($jenisBebas);

        // 3. Hapus tagihan belum bayar berhasil
        $tagihanHapus = Tagihan::query()->create([
            'siswa_id' => $siswa2->id,
            'jenis_tagihan_id' => $jenisSpp->id,
            'tahun_ajaran_id' => $tahun->id,
            'periode_bulan' => '2026-11-01',
            'nominal' => 120000,
            'jatuh_tempo' => '2026-11-20',
        ]);

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->delete(route('keuangan.tagihan.destroy', $tagihanHapus))
            ->assertRedirect();
        $this->assertSoftDeleted($tagihanHapus);

        // 4. Tagihan lunas terkunci dari edit/hapus, dan kwitansi PDF bisa diunduh Keuangan & Siswa pemilik (403 untuk siswa lain)
        $pembayaranLunas = Pembayaran::query()->create([
            'tagihan_id' => $tagihanBelum->id,
            'nominal' => 175000,
            'metode_pembayaran_id' => $metodeTunai->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pembayaran' => '2026-12-16',
            'sumber' => SumberPembayaran::InputPetugas,
            'status_verifikasi' => StatusVerifikasi::Disetujui,
            'diverifikasi_oleh' => $staf->id,
            'diverifikasi_pada' => now(),
        ]);

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->put(route('keuangan.tagihan.update', $tagihanBelum), [
                'nominal' => 200000,
                'jatuh_tempo' => '2026-12-30',
            ])
            ->assertSessionHas('error');

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->delete(route('keuangan.tagihan.destroy', $tagihanBelum))
            ->assertSessionHas('error');

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.tagihan.show', $tagihanBelum))
            ->assertOk()
            ->assertSeeText('Diverifikasi Oleh')
            ->assertSeeText('Unduh Kwitansi (PDF)');

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.pembayaran.kwitansi', $pembayaranLunas))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($akunSiswa1)
            ->withSession(['peran_aktif' => 'siswa'])
            ->get(route('siswa.tagihan.kwitansi', $tagihanBelum))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($akunSiswa2)
            ->withSession(['peran_aktif' => 'siswa'])
            ->get(route('siswa.tagihan.kwitansi', $tagihanBelum))
            ->assertForbidden();

        // 5. Ekspor laporan PDF terfilter rombel & Kepala Sekolah memetakan SPP ke Infaq + Wali Kelas jalan lintas DB
        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.laporan.unduh', [
                'format' => 'pdf',
                'tahun_ajaran_id' => $tahun->id,
                'rombel_id' => $rombel->id,
                'status' => 'lunas',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($kepala)
            ->withSession(['peran_aktif' => 'kepala'])
            ->get(route('kepala.rekap_pembayaran.index'))
            ->assertOk()
            ->assertSeeText('175.000');

        $this->actingAs($akunWali)
            ->withSession(['peran_aktif' => 'wali_kelas'])
            ->get('/wali-kelas/keuangan-spp?q=ahmad')
            ->assertOk()
            ->assertSeeText('Ahmad Dani');
    }
}
