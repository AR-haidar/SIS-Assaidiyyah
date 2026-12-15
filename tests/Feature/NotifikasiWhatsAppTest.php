<?php

namespace Tests\Feature;

use App\Enums\JenisAkun;
use App\Enums\JenisKelamin;
use App\Enums\StatusDataSiswa;
use App\Enums\StatusVerifikasi;
use App\Enums\SumberPembayaran;
use App\Models\JenisTagihan;
use App\Models\Pegawai;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\SiswaRombel;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NotifikasiWhatsAppTest extends TestCase
{
    use RefreshDatabase;

    private function buatPenggunaPeran(string $kodePeran, string $username): Pengguna
    {
        $peran = Peran::query()->firstOrCreate(
            ['kode' => $kodePeran],
            ['nama' => ucfirst(str_replace('_', ' ', $kodePeran))],
        );

        $pengguna = Pengguna::query()->create([
            'username' => $username,
            'password_hash' => Hash::make('password123'),
            'jenis_akun' => $kodePeran === 'siswa' ? JenisAkun::Siswa : JenisAkun::Staf,
            'nama_lengkap' => 'Akun '.$username,
            'aktif' => true,
        ]);

        $pengguna->peran()->syncWithoutDetaching([$peran->getKey()]);

        return $pengguna;
    }

    public function test_normalisasi_nomor_whatsapp_indonesia(): void
    {
        $service = app(WhatsAppService::class);

        $this->assertSame('6281234567890', $service->normalisasiNomor('0812-3456-7890'));
        $this->assertSame('6281234567890', $service->normalisasiNomor('+62 812 3456 7890'));
        $this->assertSame('6281234567890', $service->normalisasiNomor('81234567890'));
        $this->assertSame('6281234567890', $service->normalisasiNomor('6281234567890'));
        $this->assertNull($service->normalisasiNomor(''));
        $this->assertNull($service->normalisasiNomor('12345'));
        $this->assertNull($service->normalisasiNomor(null));
    }

    public function test_pengumuman_terbit_mengirim_wa_sesuai_sasaran_dan_checkbox(): void
    {
        config([
            'services.whatsapp.enabled' => true,
            'services.whatsapp.driver' => 'fonnte',
            'services.whatsapp.fonnte_token' => 'token-uji-123',
            'services.whatsapp.fonnte_url' => 'https://api.fonnte.com/send',
        ]);

        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true, 'detail' => 'success'], 200),
        ]);

        Sekolah::query()->create([
            'nama' => 'MI Assaidiyyah',
            'npsn' => '60708123',
            'alamat' => 'Jl. Pendidikan No. 1',
        ]);

        $operator = $this->buatPenggunaPeran('operator', 'op_wa_test');
        $akunGuru = $this->buatPenggunaPeran('guru', 'guru_wa_test');
        $akunSiswaA = $this->buatPenggunaPeran('siswa', 'siswa_wa_a');
        $akunSiswaB = $this->buatPenggunaPeran('siswa', 'siswa_wa_b');

        $pegawaiGuru = Pegawai::query()->create([
            'pengguna_id' => $akunGuru->getKey(),
            'nama_lengkap' => 'Ustadz Ahmad',
            'no_hp_wa' => '081111111111',
        ]);

        $siswaA = Siswa::query()->create([
            'pengguna_id' => $akunSiswaA->getKey(),
            'nama_lengkap' => 'Aisyah',
            'nisn' => '9000000001',
            'nik' => '3203019000000001',
            'jenis_kelamin' => JenisKelamin::P,
            'status_data' => StatusDataSiswa::Terverifikasi,
            'no_whatsapp_orang_tua' => '082222222222',
        ]);

        $siswaB = Siswa::query()->create([
            'pengguna_id' => $akunSiswaB->getKey(),
            'nama_lengkap' => 'Budi',
            'nisn' => '9000000002',
            'nik' => '3203019000000002',
            'jenis_kelamin' => JenisKelamin::L,
            'status_data' => StatusDataSiswa::Terverifikasi,
            'no_whatsapp_orang_tua' => '+62 833-3333-3333',
        ]);

        $ta = TahunAjaran::query()->create([
            'kode' => '2026/2027',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2027-06-30',
            'aktif' => true,
        ]);

        $rombel = Rombel::query()->create([
            'tahun_ajaran_id' => $ta->getKey(),
            'tingkat' => 5,
            'nama' => '5A',
            'wali_kelas_id' => $pegawaiGuru->getKey(),
        ]);

        SiswaRombel::query()->create([
            'siswa_id' => $siswaA->getKey(),
            'rombel_id' => $rombel->getKey(),
        ]);

        // 1. Terbit ke rombel:5A -> kirim ke ortu Aisyah & wali kelas (bukan Budi)
        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->post(route('operator.pengumuman.store'), [
                'judul' => 'Rapat Wali Murid Kelas 5A',
                'isi' => 'Mohon kehadiran orang tua murid kelas 5A pada hari Sabtu.',
                'status' => 'terbit',
                'sasaran' => ['rombel:'.$rombel->getKey()],
                'kirim_whatsapp' => '1',
            ])
            ->assertRedirect(route('operator.pengumuman.index'));

        Http::assertSentCount(1);
        Http::assertSent(function (HttpClientRequest $request): bool {
            $target = (string) $request['target'];
            $message = (string) $request['message'];

            return $request->hasHeader('Authorization', 'token-uji-123')
                && str_contains($target, '628222222222')
                && str_contains($target, '628111111111')
                && ! str_contains($target, '628333333333')
                && str_contains($message, 'Rapat Wali Murid Kelas 5A')
                && str_contains($message, 'MI Assaidiyyah');
        });

        // 2. Terbit dengan kirim_whatsapp=0 -> tidak kirim WA
        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->post(route('operator.pengumuman.store'), [
                'judul' => 'Pengumuman Tanpa WA',
                'isi' => 'Hanya tayang di portal.',
                'status' => 'terbit',
                'sasaran' => ['semua'],
                'kirim_whatsapp' => '0',
            ])
            ->assertRedirect(route('operator.pengumuman.index'));

        Http::assertSentCount(1);

        // 3. Status draf -> tidak kirim WA walau kirim_whatsapp=1
        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->post(route('operator.pengumuman.store'), [
                'judul' => 'Draf Libur',
                'isi' => 'Belum terbit.',
                'status' => 'draft',
                'sasaran' => ['semua'],
                'kirim_whatsapp' => '1',
            ])
            ->assertRedirect(route('operator.pengumuman.index'));

        Http::assertSentCount(1);

        // 4. Status terjadwal (tanggal masa depan) -> tidak langsung blast hari ini
        $this->actingAs($operator)
            ->withSession(['peran_aktif' => 'operator'])
            ->post(route('operator.pengumuman.store'), [
                'judul' => 'Jadwal Ujian Bulan Depan',
                'isi' => 'Tayang minggu depan.',
                'status' => 'terjadwal',
                'tanggal_terbit' => now()->addDays(5)->format('Y-m-d'),
                'sasaran' => ['semua'],
                'kirim_whatsapp' => '1',
            ])
            ->assertRedirect(route('operator.pengumuman.index'));

        Http::assertSentCount(1);
    }

    public function test_tagihan_baru_dan_verifikasi_pembayaran_mengirim_wa_ke_orang_tua(): void
    {
        config([
            'services.whatsapp.enabled' => true,
            'services.whatsapp.driver' => 'fonnte',
            'services.whatsapp.fonnte_token' => 'token-keuangan-456',
            'services.whatsapp.fonnte_url' => 'https://api.fonnte.com/send',
        ]);

        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true], 200),
        ]);

        $keuangan = $this->buatPenggunaPeran('keuangan', 'keu_wa_test');
        $akunSiswa = $this->buatPenggunaPeran('siswa', 'siswa_keu_wa');

        $siswa = Siswa::query()->create([
            'pengguna_id' => $akunSiswa->getKey(),
            'nama_lengkap' => 'Farhan Pratama',
            'nisn' => '9111111111',
            'nik' => '3203019111111111',
            'jenis_kelamin' => JenisKelamin::L,
            'status_data' => StatusDataSiswa::Terverifikasi,
            'no_whatsapp_orang_tua' => '085678901234',
        ]);

        $ta = TahunAjaran::query()->create([
            'kode' => '2026/2027',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2027-06-30',
            'aktif' => true,
        ]);

        $jenis = JenisTagihan::query()->create([
            'nama' => 'Infaq Bulanan',
            'bulanan' => true,
            'aktif' => true,
        ]);

        $metodeTransfer = Referensi::query()->firstOrCreate(
            ['kelompok' => 'metode_pembayaran', 'kode' => 'transfer_bank'],
            ['label' => 'Transfer Bank', 'urutan' => 1, 'aktif' => true],
        );

        // 1. Buat tagihan baru -> WA info tagihan terkirim
        $this->actingAs($keuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.tagihan.massal'), [
                'jenis_tagihan_id' => $jenis->getKey(),
                'tahun_ajaran_id' => $ta->getKey(),
                'siswa_ids' => [$siswa->getKey()],
                'periode_bulan' => '2026-12-01',
                'nominal' => 150000,
                'jatuh_tempo' => '2026-12-20',
            ])
            ->assertRedirect(route('keuangan.tagihan.index'));

        $tagihan = Tagihan::query()->where('siswa_id', $siswa->getKey())->firstOrFail();

        Http::assertSent(function (HttpClientRequest $request): bool {
            return $request['target'] === '6285678901234'
                && str_contains((string) $request['message'], 'INFO TAGIHAN')
                && str_contains((string) $request['message'], 'Farhan Pratama')
                && str_contains((string) $request['message'], '150.000');
        });

        // 2. Verifikasi ditolak -> WA perbaikan terkirim lengkap dengan alasan
        $pembayaranDitolak = Pembayaran::query()->create([
            'tagihan_id' => $tagihan->getKey(),
            'nominal' => 150000,
            'metode_pembayaran_id' => $metodeTransfer->getKey(),
            'tanggal_pengajuan' => now(),
            'sumber' => SumberPembayaran::PengajuanWali,
            'status_verifikasi' => StatusVerifikasi::Menunggu,
        ]);

        $this->actingAs($keuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.pembayaran.verifikasi', $pembayaranDitolak), [
                'status_verifikasi' => StatusVerifikasi::Ditolak->value,
                'alasan_penolakan' => 'Foto bukti transfer buram.',
            ])
            ->assertRedirect();

        Http::assertSent(function (HttpClientRequest $request): bool {
            return $request['target'] === '6285678901234'
                && str_contains((string) $request['message'], 'PEMBAYARAN PERLU PERBAIKAN')
                && str_contains((string) $request['message'], 'Foto bukti transfer buram.');
        });

        // 3. Verifikasi disetujui pada tagihan kedua -> WA lunas terkirim
        $tagihanKedua = Tagihan::query()->create([
            'siswa_id' => $siswa->getKey(),
            'jenis_tagihan_id' => $jenis->getKey(),
            'tahun_ajaran_id' => $ta->getKey(),
            'periode_bulan' => '2027-01-01',
            'nominal' => 150000,
            'jatuh_tempo' => '2027-01-20',
        ]);

        $pembayaranDisetujui = Pembayaran::query()->create([
            'tagihan_id' => $tagihanKedua->getKey(),
            'nominal' => 150000,
            'metode_pembayaran_id' => $metodeTransfer->getKey(),
            'tanggal_pengajuan' => now(),
            'sumber' => SumberPembayaran::PengajuanWali,
            'status_verifikasi' => StatusVerifikasi::Menunggu,
        ]);

        $this->actingAs($keuangan)
            ->withSession(['peran_aktif' => 'keuangan'])
            ->post(route('keuangan.pembayaran.verifikasi', $pembayaranDisetujui), [
                'status_verifikasi' => StatusVerifikasi::Disetujui->value,
                'tanggal_pembayaran' => '2026-12-10',
            ])
            ->assertRedirect();

        Http::assertSent(function (HttpClientRequest $request): bool {
            return $request['target'] === '6285678901234'
                && str_contains((string) $request['message'], 'PEMBAYARAN DITERIMA')
                && str_contains((string) $request['message'], 'TERVERIFIKASI / LUNAS');
        });
    }

    public function test_kegagalan_gateway_tidak_menggagalkan_penyimpanan_pengumuman(): void
    {
        config([
            'services.whatsapp.enabled' => true,
            'services.whatsapp.driver' => 'fonnte',
            'services.whatsapp.fonnte_token' => 'token-gagal',
            'services.whatsapp.fonnte_url' => 'https://api.fonnte.com/send',
        ]);

        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => false, 'reason' => 'invalid token'], 200),
        ]);

        $kepala = $this->buatPenggunaPeran('kepala', 'kepala_wa_fail');
        $akunSiswa = $this->buatPenggunaPeran('siswa', 'siswa_wa_fail');

        Siswa::query()->create([
            'pengguna_id' => $akunSiswa->getKey(),
            'nama_lengkap' => 'Nadia',
            'nisn' => '9222222222',
            'nik' => '3203019222222222',
            'jenis_kelamin' => JenisKelamin::P,
            'status_data' => StatusDataSiswa::Terverifikasi,
            'no_whatsapp_orang_tua' => '081987654321',
        ]);

        $this->actingAs($kepala)
            ->withSession(['peran_aktif' => 'kepala'])
            ->post(route('kepala.pengumuman.store'), [
                'judul' => 'Pengumuman Tetap Tersimpan',
                'isi' => 'Walau gateway error, data tetap masuk.',
                'status' => 'terbit',
                'sasaran' => ['murid'],
                'kirim_whatsapp' => '1',
            ])
            ->assertRedirect(route('kepala.pengumuman.index'));

        $this->assertDatabaseHas('pengumuman', [
            'judul' => 'Pengumuman Tetap Tersimpan',
        ]);
    }
}
