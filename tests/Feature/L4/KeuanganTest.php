<?php

namespace Tests\Feature\L4;

use App\Enums\JenisAkun;
use App\Enums\JenisKelamin;
use App\Enums\StatusDataSiswa;
use App\Enums\StatusPengumuman;
use App\Enums\StatusVerifikasi;
use App\Enums\SumberPembayaran;
use App\Models\JenisTagihan;
use App\Models\Pembayaran;
use App\Models\Pengumuman;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\Referensi;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Services\Keuangan\LaporanPembayaran;
use Database\Seeders\ReferensiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KeuanganTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: Pengguna, 1: Pengguna, 2: Siswa, 3: TahunAjaran, 4: Referensi}
     */
    private function siapkanDataKeuangan(): array
    {
        $peranKeuangan = Peran::query()->firstOrCreate(['kode' => 'keuangan'], ['nama' => 'Keuangan']);
        $peranSiswa = Peran::query()->firstOrCreate(['kode' => 'siswa'], ['nama' => 'Siswa']);

        $stafKeuangan = Pengguna::query()->create([
            'username' => 'staf_keuangan_l4',
            'password_hash' => Hash::make('password123'),
            'jenis_akun' => JenisAkun::Staf,
            'nama_lengkap' => 'Staf Keuangan L4',
            'aktif' => true,
        ]);
        $stafKeuangan->peran()->syncWithoutDetaching([$peranKeuangan->getKey()]);

        $akunSiswa = Pengguna::query()->create([
            'username' => '5111111111',
            'password_hash' => Hash::make('123456'),
            'jenis_akun' => JenisAkun::Siswa,
            'nama_lengkap' => 'Siswa Uji Keuangan',
            'aktif' => true,
        ]);
        $akunSiswa->peran()->syncWithoutDetaching([$peranSiswa->getKey()]);

        $siswa = Siswa::query()->create([
            'pengguna_id' => $akunSiswa->getKey(),
            'nama_lengkap' => 'Siswa Uji Keuangan',
            'nisn' => '5111111111',
            'nik' => '3203015111111111',
            'jenis_kelamin' => JenisKelamin::L,
            'status_data' => StatusDataSiswa::Terverifikasi,
        ]);

        $ta = TahunAjaran::query()->create([
            'kode' => '2026/2027',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2027-06-30',
            'aktif' => true,
        ]);

        $metodeTransfer = Referensi::query()->firstOrCreate(
            ['kelompok' => 'metode_pembayaran', 'kode' => 'transfer_bank'],
            ['label' => 'Transfer Bank', 'urutan' => 1, 'aktif' => true],
        );

        return [$stafKeuangan, $akunSiswa, $siswa, $ta, $metodeTransfer];
    }

    public function test_pembuatan_tagihan_massal_tanpa_duplikasi_dan_pengajuan_serta_verifikasi_pembayaran(): void
    {
        Storage::fake('local');

        [$stafKeuangan, $akunSiswa, $siswa, $ta, $metodeTransfer] = $this->siapkanDataKeuangan();

        $this->seed(ReferensiSeeder::class);
        $metodeQris = Referensi::query()->kelompok('metode_pembayaran')->where('kode', 'qris')->firstOrFail();
        $metodeTunai = Referensi::query()->kelompok('metode_pembayaran')->where('kode', 'tunai')->firstOrFail();

        $this->actingAs($stafKeuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.jenis-tagihan.store'), [
                'nama' => 'SPP Bulanan',
                'bulanan' => true,
                'aktif' => true,
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $jenisSpp = JenisTagihan::query()->where('nama', 'SPP Bulanan')->firstOrFail();

        $payloadTagihanNov = [
            'jenis_tagihan_id' => $jenisSpp->getKey(),
            'tahun_ajaran_id' => $ta->getKey(),
            'siswa_ids' => [$siswa->getKey()],
            'periode_bulan' => '2026-11-15',
            'nominal' => 250000,
            'jatuh_tempo' => '2026-11-25',
        ];

        $this->actingAs($stafKeuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.tagihan.massal'), $payloadTagihanNov)
            ->assertRedirect();

        // Pemanggilan ulang pada periode bulan yang sama tidak menggandakan tagihan
        $this->actingAs($stafKeuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.tagihan.massal'), $payloadTagihanNov)
            ->assertRedirect();

        $this->assertDatabaseCount('tagihan', 1);

        $tagihanNov = Tagihan::query()->firstOrFail();
        $this->assertSame('2026-11-01', $tagihanNov->periode_bulan?->format('Y-m-d'));

        $detailKeuangan = route('keuangan.tagihan.show', ['tagihan' => $tagihanNov, 'status' => 'belum_bayar']);
        $filterDaftar = ['status' => 'belum_bayar'];
        $asalPembayaran = ['asal' => 'pembayaran', 'daftar' => $filterDaftar];
        $urlInputTagihan = route('keuangan.tagihan.create', $asalPembayaran);
        $this->get(route('keuangan.pembayaran.index', ['status' => 'belum_bayar']))
            ->assertOk()
            ->assertSeeText('Infaq Bulanan')
            ->assertDontSeeText('SPP Bulanan')
            ->assertSee($detailKeuangan)
            ->assertSee($urlInputTagihan)
            ->assertDontSeeText('Lunasi')
            ->assertDontSee('name="metode_pembayaran_id"', false);
        $this->get($urlInputTagihan)
            ->assertOk()
            ->assertSeeText('Infaq Bulanan')
            ->assertDontSeeText('SPP Bulanan')
            ->assertSee(route('keuangan.pembayaran.index', $filterDaftar).'#daftar-pembayaran');
        $this->get(route('keuangan.jenis-tagihan.index', $asalPembayaran))
            ->assertOk()
            ->assertSee('value="Infaq Bulanan"', false)
            ->assertDontSee('value="SPP Bulanan"', false)
            ->assertSee($urlInputTagihan);
        $this->put(route('keuangan.jenis-tagihan.update', $jenisSpp), [
            'nama' => 'Infaq Bulanan',
            'bulanan' => true,
            'aktif' => true,
        ])->assertSessionHasNoErrors();
        $this->assertSame('SPP Bulanan', $jenisSpp->refresh()->nama);

        $this->get($detailKeuangan)
            ->assertOk()
            ->assertSeeText('Detail Tagihan')
            ->assertSeeText('Infaq Bulanan')
            ->assertSeeText('Belum Dibayar')
            ->assertSeeText('Lunasi')
            ->assertSee(route('keuangan.tagihan.pembayaran.store', $tagihanNov))
            ->assertSee(route('keuangan.pembayaran.index', ['status' => 'belum_bayar']).'#daftar-pembayaran');

        $urlDetail = route('siswa.tagihan.show', $tagihanNov);

        $this->actingAs($akunSiswa)
            ->withSession(['peran_aktif' => 'siswa'])
            ->get('/siswa/tagihan-spp')
            ->assertOk()
            ->assertSeeText('Periode')
            ->assertSeeText('Semua Jenis')
            ->assertSeeText('Semua Status')
            ->assertSeeText('Infaq Bulanan')
            ->assertDontSeeText('SPP Bulanan')
            ->assertSee($urlDetail)
            ->assertSeeText('Bayar');

        $this->get($urlDetail)
            ->assertOk()
            ->assertViewHas('opsiMetodePembayaran', fn ($opsi) => $opsi->pluck('kode')->all() === ['transfer_bank', 'qris'])
            ->assertSeeText('Pembayaran Tagihan')
            ->assertSeeText('Infaq Bulanan')
            ->assertDontSeeText('SPP Bulanan')
            ->assertSeeText('November 2026')
            ->assertSeeText('Transfer Bank')
            ->assertSeeText('QRIS')
            ->assertDontSeeText('Tunai')
            ->assertDontSeeText('E-Wallet')
            ->assertSeeText('Lanjutkan')
            ->assertDontSeeText('Unggah Bukti Pembayaran')
            ->assertDontSee('name="bukti_berkas"', false)
            ->assertSee(route('siswa.tagihan.pembayaran', $tagihanNov));

        $this->from($urlDetail)
            ->post(route('siswa.tagihan.ajukan-pembayaran', $tagihanNov), [
                'nominal' => 250000,
                'metode_pembayaran_id' => $metodeTunai->getKey(),
                'bukti_berkas' => UploadedFile::fake()->create('bukti-tunai.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect($urlDetail)
            ->assertSessionHasErrors('metode_pembayaran_id');

        $this->from($urlDetail)
            ->post(route('siswa.tagihan.ajukan-pembayaran', $tagihanNov), [
                'nominal' => 250000,
                'metode_pembayaran_id' => $metodeQris->getKey(),
                'bukti_berkas' => UploadedFile::fake()->create('bukti-spp.txt', 10, 'text/plain'),
            ])
            ->assertRedirect($urlDetail)
            ->assertSessionHasErrors('bukti_berkas');

        $this->assertDatabaseCount('pembayaran', 0);

        // Pengajuan dengan lampiran dari form lama masih dapat diverifikasi dan dibuka.
        $this->actingAs($akunSiswa)
            ->withSession(['peran_aktif' => 'siswa'])
            ->post(route('siswa.tagihan.ajukan-pembayaran', $tagihanNov), [
                'nominal' => 250000,
                'metode_pembayaran_id' => $metodeQris->getKey(),
                'bukti_berkas' => UploadedFile::fake()->create('bukti-spp.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $pembayaran = Pembayaran::query()->where('tagihan_id', $tagihanNov->getKey())->firstOrFail();
        $this->assertSame($metodeQris->getKey(), $pembayaran->metode_pembayaran_id);
        $this->assertSame(SumberPembayaran::PengajuanWali, $pembayaran->sumber);
        $this->assertSame(StatusVerifikasi::Menunggu, $pembayaran->status_verifikasi);
        $this->assertNotNull($pembayaran->bukti_berkas_id);

        $urlBukti = route('siswa.tagihan.bukti', [$tagihanNov, $pembayaran]);
        $this->get($urlDetail)
            ->assertOk()
            ->assertSeeText('Menunggu Verifikasi')
            ->assertSee($urlBukti)
            ->assertDontSee(route('siswa.tagihan.pembayaran', $tagihanNov));

        // Staf keuangan menyetujui pembayaran
        $this->actingAs($stafKeuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.tagihan.show', $tagihanNov))
            ->assertOk()
            ->assertSeeText('Setujui Pembayaran')
            ->assertDontSeeText('Lunasi');
        $this->get(route('keuangan.pembayaran.show', ['pembayaran' => $pembayaran, 'asal' => 'dashboard', 'jenis' => $jenisSpp->getKey()]))
            ->assertOk()
            ->assertSeeText('Kembali ke Dashboard Keuangan')
            ->assertSee(route('keuangan.dashboard', ['jenis' => $jenisSpp->getKey()]));
        $this->get(route('keuangan.dashboard', ['jenis' => $jenisSpp->getKey(), 'q' => $siswa->nisn]))
            ->assertOk()
            ->assertSeeText($siswa->nama_lengkap)
            ->assertSeeText('Infaq Bulanan')
            ->assertSee('data-status="menunggu"', false)
            ->assertDontSeeText('SPP Bulanan');
        $this->get(route('keuangan.dashboard', ['q' => 'nama tidak terdaftar']))
            ->assertOk()
            ->assertSeeText('Tidak ada pembayaran yang sesuai.')
            ->assertDontSeeText($siswa->nama_lengkap);

        $this->actingAs($stafKeuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.pembayaran.verifikasi', $pembayaran), [
                'status_verifikasi' => StatusVerifikasi::Disetujui->value,
                'tanggal_pembayaran' => '2026-11-23',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $pembayaran->refresh();
        $this->assertSame(StatusVerifikasi::Disetujui, $pembayaran->status_verifikasi);
        $this->assertSame($stafKeuangan->getKey(), $pembayaran->diverifikasi_oleh);

        $laporan = app(LaporanPembayaran::class)->susun(['jenis' => $jenisSpp->id]);
        $this->assertSame('Infaq Bulanan', $laporan['baris']->sole()['jenis']);

        $jenisBuku = JenisTagihan::query()->create(['nama' => 'Uang Buku', 'bulanan' => false, 'aktif' => false]);
        $tagihanBuku = $tagihanNov->replicate()->fill([
            'jenis_tagihan_id' => $jenisBuku->id,
            'periode_bulan' => null,
        ]);
        $tagihanBuku->save();

        $this->actingAs($akunSiswa)
            ->withSession(['peran_aktif' => 'siswa'])
            ->get(route('siswa.tagihan.index', ['status' => 'disetujui', 'jenis_tagihan_id' => $jenisSpp->id]))
            ->assertOk()
            ->assertViewHas('daftarTagihan', fn ($daftar) => $daftar->getCollection()->modelKeys() === [$tagihanNov->id])
            ->assertSeeText('Uang Buku')
            ->assertSee('value="'.$jenisSpp->id.'" selected', false)
            ->assertSeeText('Lihat Detail');

        $this->get(route('siswa.tagihan.index', ['status' => 'belum', 'jenis_tagihan_id' => $jenisBuku->id]))
            ->assertOk()
            ->assertViewHas('daftarTagihan', fn ($daftar) => $daftar->getCollection()->modelKeys() === [$tagihanBuku->id]);

        $this->get($urlDetail)
            ->assertOk()
            ->assertSeeText('Detail Tagihan')
            ->assertSeeText('Lunas')
            ->assertSeeText('Rincian Pembayaran & Verifikasi')
            ->assertSeeText('Tanggal Verifikasi')
            ->assertSeeText('bukti-spp.pdf')
            ->assertSeeText('Lihat Bukti')
            ->assertDontSee(route('siswa.tagihan.pembayaran', $tagihanNov));

        $this->get($urlBukti)
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertStreamed();
        $this->get(route('siswa.tagihan.bukti', [$tagihanBuku, $pembayaran]))->assertNotFound();

        // Pembayaran kedua pada tagihan yang sudah disetujui harus ditolak validasi
        $this->actingAs($stafKeuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.tagihan.pembayaran.store', $tagihanNov), [
                'nominal' => 10000,
                'metode_pembayaran_id' => $metodeTransfer->getKey(),
                'langsung_setujui' => true,
            ])
            ->assertSessionHasErrors('nominal');

        // Buat tagihan periode berikutnya dan uji input langsung oleh petugas
        $this->actingAs($stafKeuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.tagihan.massal'), [
                'jenis_tagihan_id' => $jenisSpp->getKey(),
                'tahun_ajaran_id' => $ta->getKey(),
                'siswa_ids' => [$siswa->getKey()],
                'periode_bulan' => '2026-12-01',
                'nominal' => 250000,
                'jatuh_tempo' => '2026-12-20',
            ])
            ->assertRedirect();

        $tagihanDes = Tagihan::query()->whereDate('periode_bulan', '2026-12-01')->firstOrFail();
        $detailKeuanganDes = route('keuangan.tagihan.show', $tagihanDes);

        $this->actingAs($stafKeuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->from($detailKeuanganDes)
            ->post(route('keuangan.tagihan.pembayaran.store', $tagihanDes), [
                'nominal' => 250000,
                'metode_pembayaran_id' => $metodeTunai->getKey(),
                'langsung_setujui' => true,
            ])
            ->assertRedirect($detailKeuanganDes)
            ->assertSessionHas('status');

        $pembayaranDes = Pembayaran::query()->where('tagihan_id', $tagihanDes->getKey())->firstOrFail();
        $this->assertSame($metodeTunai->getKey(), $pembayaranDes->metode_pembayaran_id);
        $this->assertSame(SumberPembayaran::InputPetugas, $pembayaranDes->sumber);
        $this->assertSame(StatusVerifikasi::Disetujui, $pembayaranDes->status_verifikasi);
        $this->get($detailKeuanganDes)
            ->assertOk()
            ->assertSeeText('Detail Pembayaran')
            ->assertDontSeeText('Lunasi');
        $this->get(route('keuangan.dashboard', ['q' => $siswa->nama_lengkap]))
            ->assertOk()
            ->assertSee('data-status="disetujui"', false)
            ->assertSeeText($siswa->nama_lengkap);

        $siswaLain = $siswa->replicate(['pengguna_id', 'nis', 'nisn', 'nik']);
        $siswaLain->save();
        $tagihanDes->update(['siswa_id' => $siswaLain->getKey()]);

        $this->actingAs($akunSiswa)
            ->withSession(['peran_aktif' => 'siswa'])
            ->get(route('siswa.tagihan.show', $tagihanDes))
            ->assertForbidden();

        $tagihanNov->update(['siswa_id' => $siswaLain->getKey()]);
        $this->get($urlBukti)->assertForbidden();
    }

    public function test_siswa_melanjutkan_ke_halaman_metode_dan_mengirim_konfirmasi(): void
    {
        Storage::fake('local');
        [, $akunSiswa, $siswa, $tahunAjaran, $transfer] = $this->siapkanDataKeuangan();
        $this->seed(ReferensiSeeder::class);
        $qris = Referensi::query()->kelompok('metode_pembayaran')->where('kode', 'qris')->firstOrFail();
        config(['pembayaran_siswa.transfer' => ['bank' => 'Bank Uji', 'nomor' => '0012345678', 'pemilik' => 'Madrasah Uji']]);
        $jenis = JenisTagihan::query()->create(['nama' => 'Infaq Bulanan', 'bulanan' => true, 'aktif' => true]);
        $tagihan = $siswa->tagihan()->create([
            'jenis_tagihan_id' => $jenis->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'periode_bulan' => '2026-11-01',
            'nominal' => 150324,
            'jatuh_tempo' => '2026-11-25',
        ]);
        $daftar = ['status' => 'belum'];
        $parameter = ['tagihan' => $tagihan] + $daftar;
        $urlTransfer = route('siswa.tagihan.pembayaran', $parameter + ['metode' => 'transfer_bank']);
        $urlQris = route('siswa.tagihan.pembayaran', $parameter + ['metode' => 'qris']);

        $this->actingAs($akunSiswa)->withSession(['peran_aktif' => 'siswa'])
            ->get($urlTransfer)
            ->assertOk()
            ->assertSeeText('Detail Transfer Bank')
            ->assertSeeText('0012345678')
            ->assertSeeText('Rp 150.324')
            ->assertSeeText('Unggah Bukti Transfer')
            ->assertSee(route('siswa.tagihan.show', ['tagihan' => $tagihan, 'metode' => 'transfer_bank'] + $daftar));

        $this->get($urlQris)
            ->assertOk()
            ->assertSeeText('Detail QRIS Pembayaran')
            ->assertSeeText('Gambar QRIS resmi belum tersedia.')
            ->assertSeeText('Unggah Bukti Transaksi QRIS');
        $this->get(route('siswa.tagihan.pembayaran', $parameter + ['metode' => 'tunai']))->assertNotFound();
        $this->assertDatabaseCount('pembayaran', 0);

        $tujuanQris = route('siswa.tagihan.konfirmasi-pembayaran', $parameter + ['metode' => 'qris']);
        $this->from($urlQris)->post($tujuanQris, [
            'nominal' => 150324,
            'metode_pembayaran_id' => $qris->id,
            'bukti_berkas' => UploadedFile::fake()->create('bukti-qris.pdf', 120, 'application/pdf'),
        ])->assertRedirect($urlQris)->assertSessionHasErrors('bukti_berkas');

        $tujuanTransfer = route('siswa.tagihan.konfirmasi-pembayaran', $parameter + ['metode' => 'transfer_bank']);
        $this->from($urlTransfer)->post($tujuanTransfer, [
            'nominal' => 150324,
            'metode_pembayaran_id' => $transfer->id,
            'bukti_berkas' => UploadedFile::fake()->create('bukti-transfer.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('siswa.tagihan.show', $parameter))->assertSessionHasNoErrors();

        $pembayaran = $tagihan->pembayaran()->sole();
        $this->assertSame(StatusVerifikasi::Menunggu, $pembayaran->status_verifikasi);
        $this->assertNotNull($pembayaran->bukti_berkas_id);
        $this->get($urlTransfer)->assertRedirect(route('siswa.tagihan.show', $parameter));

        $tagihanQris = $tagihan->replicate()->fill(['periode_bulan' => '2026-12-01']);
        $tagihanQris->save();
        $this->post(route('siswa.tagihan.konfirmasi-pembayaran', [$tagihanQris, 'qris']), [
            'nominal' => 150324,
            'metode_pembayaran_id' => $qris->id,
            'bukti_berkas' => UploadedFile::fake()->create('bukti-qris.webp', 120, 'image/webp'),
        ])->assertRedirect(route('siswa.tagihan.show', $tagihanQris))->assertSessionHasNoErrors();
        $this->assertSame($qris->id, $tagihanQris->pembayaran()->sole()->metode_pembayaran_id);
    }

    public function test_siswa_dapat_mengajukan_pembayaran_tanpa_lampiran(): void
    {
        [$staf, $akunSiswa, $siswa, $tahunAjaran, $metode] = $this->siapkanDataKeuangan();
        $jenis = JenisTagihan::query()->create(['nama' => 'Infaq Bulanan', 'bulanan' => true, 'aktif' => true]);
        $tagihan = Tagihan::query()->create([
            'siswa_id' => $siswa->id,
            'jenis_tagihan_id' => $jenis->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'periode_bulan' => '2026-11-01',
            'nominal' => 150000,
            'jatuh_tempo' => '2026-11-25',
        ]);
        $urlDetail = route('siswa.tagihan.show', $tagihan);

        $this->actingAs($akunSiswa)
            ->withSession(['peran_aktif' => 'siswa'])
            ->from($urlDetail)
            ->post(route('siswa.tagihan.ajukan-pembayaran', $tagihan), [
                'nominal' => 150000,
                'metode_pembayaran_id' => $metode->id,
            ])
            ->assertRedirect($urlDetail)
            ->assertSessionHasNoErrors();

        $pembayaran = $tagihan->pembayaran()->sole();
        $this->assertSame(StatusVerifikasi::Menunggu, $pembayaran->status_verifikasi);
        $this->assertNull($pembayaran->bukti_berkas_id);
        $this->get($urlDetail)
            ->assertOk()
            ->assertSeeText('Menunggu Verifikasi')
            ->assertDontSeeText('File Bukti Pembayaran');

        $this->actingAs($staf)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.pembayaran.verifikasi', $pembayaran), [
                'status_verifikasi' => StatusVerifikasi::Disetujui->value,
                'tanggal_pembayaran' => '2026-11-23',
            ])
            ->assertSessionHasNoErrors();
        $this->assertSame(StatusVerifikasi::Disetujui, $pembayaran->refresh()->status_verifikasi);
    }

    public function test_pengumuman_lama_tampil_dengan_istilah_infaq_di_tiga_portal(): void
    {
        [$staf, $siswa] = $this->siapkanDataKeuangan();
        $peranHumas = Peran::query()->firstOrCreate(['kode' => 'humas'], ['nama' => 'Humas']);
        $staf->peran()->attach($peranHumas);

        $pengumuman = Pengumuman::query()->create([
            'judul' => 'Informasi Pembayaran SPP',
            'isi' => 'Rincian pembayaran SPP bulanan.',
            'status' => StatusPengumuman::Terbit,
            'tanggal_terbit' => now(),
            'dibuat_oleh' => $staf->id,
        ]);
        $pengumuman->sasaran()->create(['jenis_sasaran' => 'publik']);

        $this->actingAs($staf)->withSession(['peran_aktif' => 'keuangan'])
            ->get(route('keuangan.pengumuman.index', ['q' => 'Infaq']))
            ->assertOk()
            ->assertSeeText('Informasi Pembayaran Infaq')
            ->assertDontSeeText('Informasi Pembayaran SPP');

        $this->withSession(['peran_aktif' => 'humas'])
            ->get('/humas/dashboard')
            ->assertOk()
            ->assertSeeText('Informasi Pembayaran Infaq')
            ->assertDontSeeText('Informasi Pembayaran SPP');

        $this->actingAs($siswa)->withSession(['peran_aktif' => 'siswa'])
            ->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertViewHas('daftarPengumuman', fn ($daftar) => $daftar->contains($pengumuman))
            ->assertSee('<h4>Informasi Pembayaran Infaq</h4>', false)
            ->assertSee('<p>Rincian pembayaran Infaq bulanan.</p>', false)
            ->assertDontSee('Informasi Pembayaran SPP');
    }
}
