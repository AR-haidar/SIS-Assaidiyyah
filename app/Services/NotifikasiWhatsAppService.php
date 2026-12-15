<?php

namespace App\Services;

use App\Enums\StatusPengumuman;
use App\Enums\StatusVerifikasi;
use App\Models\Pegawai;
use App\Models\Pembayaran;
use App\Models\Pengumuman;
use App\Models\Peran;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Support\LogAktivitas;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NotifikasiWhatsAppService
{
    private ?string $namaSekolahCache = null;

    public function __construct(
        private readonly WhatsAppService $whatsapp,
    ) {}

    /**
     * Kirim notifikasi pengumuman ke seluruh nomor WA yang sesuai dengan sasaran.
     *
     * @return array{total: int, terkirim: int, gagal: int, dilewati: int, dijadwalkan: bool, driver: string}
     */
    public function kirimPengumuman(Pengumuman $pengumuman): array
    {
        $driver = $this->whatsapp->driver();

        if ($pengumuman->status !== StatusPengumuman::Terbit) {
            return [
                'total' => 0,
                'terkirim' => 0,
                'gagal' => 0,
                'dilewati' => 0,
                'dijadwalkan' => false,
                'driver' => $driver,
            ];
        }

        $hariIniWib = now('Asia/Jakarta')->toDateString();
        $tanggalTerbitStr = $pengumuman->tanggal_terbit?->format('Y-m-d');

        if ($tanggalTerbitStr !== null && $tanggalTerbitStr > $hariIniWib) {
            return [
                'total' => 0,
                'terkirim' => 0,
                'gagal' => 0,
                'dilewati' => 0,
                'dijadwalkan' => true,
                'driver' => $driver,
            ];
        }

        $pengumuman->loadMissing('kategori');
        $daftarNomor = $this->kumpulkanNomorSasaranPengumuman($pengumuman);
        $pesan = $this->susunPesanPengumuman($pengumuman);

        $hasil = $this->whatsapp->kirimMassal($daftarNomor, $pesan);
        $hasil['dijadwalkan'] = false;

        if ($hasil['total'] > 0) {
            $this->catatLogAman(
                aksi: 'kirim_wa_pengumuman',
                objek: $pengumuman,
                ringkasan: "Notifikasi WA pengumuman '{$pengumuman->judul}' ({$hasil['driver']}): {$hasil['terkirim']}/{$hasil['total']} terkirim.",
            );
        }

        return $hasil;
    }

    /**
     * Kirim notifikasi tagihan baru secara personal ke WA orang tua setiap siswa.
     *
     * @param  array<int, Tagihan>  $daftarTagihan
     * @return array{total: int, terkirim: int, gagal: int, dilewati: int, driver: string}
     */
    public function kirimTagihanBaru(array $daftarTagihan): array
    {
        $driver = $this->whatsapp->driver();
        $total = 0;
        $terkirim = 0;
        $gagal = 0;
        $dilewati = 0;

        foreach ($daftarTagihan as $tagihan) {
            if (! $tagihan instanceof Tagihan) {
                continue;
            }

            $tagihan->loadMissing(['siswa', 'jenisTagihan', 'tahunAjaran']);
            $nomorMentah = $tagihan->siswa?->no_whatsapp_orang_tua;

            if ($this->whatsapp->normalisasiNomor($nomorMentah) === null) {
                $dilewati++;

                continue;
            }

            $total++;
            $pesan = $this->susunPesanTagihanBaru($tagihan);
            $hasil = $this->whatsapp->kirim($nomorMentah, $pesan);

            if ($hasil['ok']) {
                $terkirim++;
            } else {
                $gagal++;
            }
        }

        if ($total > 0) {
            $tagihanPertama = $daftarTagihan[0] ?? null;
            $this->catatLogAman(
                aksi: 'kirim_wa_tagihan',
                objek: $tagihanPertama instanceof Tagihan ? $tagihanPertama : null,
                ringkasan: "Notifikasi WA tagihan baru ({$driver}): {$terkirim}/{$total} terkirim, {$dilewati} tanpa nomor WA.",
            );
        }

        return [
            'total' => $total,
            'terkirim' => $terkirim,
            'gagal' => $gagal,
            'dilewati' => $dilewati,
            'driver' => $driver,
        ];
    }

    /**
     * Kirim notifikasi hasil verifikasi / pencatatan pembayaran ke WA orang tua siswa.
     *
     * @return array{ok: bool, driver: string, target: ?string, detail: string}
     */
    public function kirimStatusPembayaran(Pembayaran $pembayaran): array
    {
        $driver = $this->whatsapp->driver();
        $status = $pembayaran->status_verifikasi;

        if (! in_array($status, [StatusVerifikasi::Disetujui, StatusVerifikasi::Ditolak], true)) {
            return [
                'ok' => false,
                'driver' => $driver,
                'target' => null,
                'detail' => 'Status pembayaran belum final.',
            ];
        }

        $pembayaran->loadMissing(['tagihan.siswa', 'tagihan.jenisTagihan', 'tagihan.tahunAjaran', 'metodePembayaran']);
        $nomorMentah = $pembayaran->tagihan?->siswa?->no_whatsapp_orang_tua;
        $pesan = $this->susunPesanStatusPembayaran($pembayaran);

        $hasil = $this->whatsapp->kirim($nomorMentah, $pesan);

        if ($hasil['target'] !== null) {
            $labelStatus = $status === StatusVerifikasi::Disetujui ? 'disetujui' : 'ditolak';
            $this->catatLogAman(
                aksi: 'kirim_wa_pembayaran',
                objek: $pembayaran,
                ringkasan: "Notifikasi WA pembayaran #{$pembayaran->getKey()} ({$labelStatus}, {$driver}): ".($hasil['ok'] ? 'terkirim' : 'gagal').'.',
            );
        }

        return $hasil;
    }

    /**
     * @return array<int, string>
     */
    public function kumpulkanNomorSasaranPengumuman(Pengumuman $pengumuman): array
    {
        $rows = DB::table('pengumuman_sasaran')
            ->where('pengumuman_id', $pengumuman->getKey())
            ->get();

        if ($rows->isEmpty()) {
            return [];
        }

        $nomorKandidat = [];
        $semuaSiswaSudahDiambil = false;
        $semuaPegawaiSudahDiambil = false;

        $ambilSemuaSiswa = function () use (&$nomorKandidat, &$semuaSiswaSudahDiambil): void {
            if ($semuaSiswaSudahDiambil) {
                return;
            }
            $semuaSiswaSudahDiambil = true;

            $nomor = Siswa::query()
                ->whereNotNull('no_whatsapp_orang_tua')
                ->where('no_whatsapp_orang_tua', '!=', '')
                ->pluck('no_whatsapp_orang_tua')
                ->all();

            array_push($nomorKandidat, ...$nomor);
        };

        $ambilSemuaPegawai = function () use (&$nomorKandidat, &$semuaPegawaiSudahDiambil): void {
            if ($semuaPegawaiSudahDiambil) {
                return;
            }
            $semuaPegawaiSudahDiambil = true;

            $nomor = Pegawai::query()
                ->whereNotNull('no_hp_wa')
                ->where('no_hp_wa', '!=', '')
                ->pluck('no_hp_wa')
                ->all();

            array_push($nomorKandidat, ...$nomor);
        };

        $peranKodeMap = Peran::query()->pluck('kode', 'id');

        foreach ($rows as $row) {
            if ($row->jenis_sasaran === 'publik') {
                $ambilSemuaSiswa();
                $ambilSemuaPegawai();

                continue;
            }

            if ($row->jenis_sasaran === 'peran' && $row->peran_id) {
                $kode = $peranKodeMap->get($row->peran_id);

                if ($kode === 'siswa') {
                    $ambilSemuaSiswa();
                } else {
                    $nomorPegawai = Pegawai::query()
                        ->whereNotNull('no_hp_wa')
                        ->where('no_hp_wa', '!=', '')
                        ->whereHas('pengguna.peran', fn ($q) => $q->where('peran.id', (int) $row->peran_id))
                        ->pluck('no_hp_wa')
                        ->all();

                    array_push($nomorKandidat, ...$nomorPegawai);
                }

                continue;
            }

            if ($row->jenis_sasaran === 'rombel' && $row->rombel_id) {
                $rombelId = (int) $row->rombel_id;

                $nomorSiswaRombel = Siswa::query()
                    ->whereNotNull('no_whatsapp_orang_tua')
                    ->where('no_whatsapp_orang_tua', '!=', '')
                    ->whereHas('keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombelId))
                    ->pluck('no_whatsapp_orang_tua')
                    ->all();

                array_push($nomorKandidat, ...$nomorSiswaRombel);

                $waliWa = Rombel::query()
                    ->with('waliKelas:id,no_hp_wa')
                    ->find($rombelId)
                    ?->waliKelas
                    ?->no_hp_wa;

                if (is_string($waliWa) && trim($waliWa) !== '') {
                    $nomorKandidat[] = $waliWa;
                }
            }
        }

        $unik = [];
        foreach ($nomorKandidat as $mentah) {
            $normal = $this->whatsapp->normalisasiNomor(is_string($mentah) ? $mentah : null);
            if ($normal !== null) {
                $unik[$normal] = $normal;
            }
        }

        return array_values($unik);
    }

    private function susunPesanPengumuman(Pengumuman $pengumuman): string
    {
        $namaSekolah = $this->namaSekolah();
        $judul = trim((string) $pengumuman->judul);
        $isiBersih = trim(preg_replace("/\r\n|\r/", "\n", strip_tags((string) $pengumuman->isi)) ?? '');
        $isiRingkas = Str::limit($isiBersih, 900, '...');

        $baris = [
            "*[PENGUMUMAN — {$namaSekolah}]*",
            '',
            "*{$judul}*",
        ];

        if (filled($pengumuman->nomor_surat)) {
            $baris[] = 'Nomor Surat: '.trim((string) $pengumuman->nomor_surat);
        }

        if ($pengumuman->kategori?->label) {
            $baris[] = 'Kategori: '.$pengumuman->kategori->label;
        }

        if ($isiRingkas !== '') {
            $baris[] = '';
            $baris[] = $isiRingkas;
        }

        $baris[] = '';
        $baris[] = "Informasi selengkapnya dapat dilihat melalui portal SIS {$namaSekolah}.";

        return implode("\n", $baris);
    }

    private function susunPesanTagihanBaru(Tagihan $tagihan): string
    {
        $namaSekolah = $this->namaSekolah();
        $namaSiswa = $tagihan->siswa?->nama_lengkap ?? 'Siswa';
        $jenis = $tagihan->jenisTagihan?->nama ?? 'Tagihan Madrasah';
        $nominal = 'Rp '.number_format((float) $tagihan->nominal, 0, ',', '.');
        $jatuhTempo = $tagihan->jatuh_tempo
            ? Carbon::parse($tagihan->jatuh_tempo)->locale('id')->translatedFormat('d F Y')
            : '-';

        $periode = $tagihan->periode_bulan
            ? Carbon::parse($tagihan->periode_bulan)->locale('id')->translatedFormat('F Y')
            : ('TA '.($tagihan->tahunAjaran?->kode ?? '-'));

        return implode("\n", [
            "*[INFO TAGIHAN — {$namaSekolah}]*",
            '',
            "Yth. Orang Tua/Wali dari *{$namaSiswa}*,",
            '',
            'Tagihan baru telah diterbitkan dengan rincian:',
            "• Jenis Tagihan: {$jenis}",
            "• Periode: {$periode}",
            "• Nominal: *{$nominal}*",
            "• Jatuh Tempo: {$jatuhTempo}",
            '',
            'Mohon melakukan pembayaran melalui portal siswa atau loket keuangan madrasah sebelum tanggal jatuh tempo. Terima kasih.',
        ]);
    }

    private function susunPesanStatusPembayaran(Pembayaran $pembayaran): string
    {
        $namaSekolah = $this->namaSekolah();
        $tagihan = $pembayaran->tagihan;
        $namaSiswa = $tagihan?->siswa?->nama_lengkap ?? 'Siswa';
        $jenis = $tagihan?->jenisTagihan?->nama ?? 'Tagihan Madrasah';
        $nominal = 'Rp '.number_format((float) $pembayaran->nominal, 0, ',', '.');
        $periode = $tagihan?->periode_bulan
            ? Carbon::parse($tagihan->periode_bulan)->locale('id')->translatedFormat('F Y')
            : ('TA '.($tagihan?->tahunAjaran?->kode ?? '-'));

        if ($pembayaran->status_verifikasi === StatusVerifikasi::Disetujui) {
            $tanggalBayar = $pembayaran->tanggal_pembayaran
                ? Carbon::parse($pembayaran->tanggal_pembayaran)->locale('id')->translatedFormat('d F Y')
                : now()->locale('id')->translatedFormat('d F Y');

            return implode("\n", [
                "*[PEMBAYARAN DITERIMA — {$namaSekolah}]*",
                '',
                "Yth. Orang Tua/Wali dari *{$namaSiswa}*,",
                '',
                'Pembayaran Anda telah *TERVERIFIKASI / LUNAS*:',
                "• Jenis Tagihan: {$jenis}",
                "• Periode: {$periode}",
                "• Nominal: *{$nominal}*",
                "• Tanggal Bayar: {$tanggalBayar}",
                '',
                'Terima kasih atas kerja samanya.',
            ]);
        }

        $alasan = trim((string) ($pembayaran->alasan_penolakan ?: 'Bukti pembayaran perlu diperiksa kembali.'));

        return implode("\n", [
            "*[PEMBAYARAN PERLU PERBAIKAN — {$namaSekolah}]*",
            '',
            "Yth. Orang Tua/Wali dari *{$namaSiswa}*,",
            '',
            'Pengajuan pembayaran berikut belum dapat diverifikasi:',
            "• Jenis Tagihan: {$jenis}",
            "• Periode: {$periode}",
            "• Nominal: *{$nominal}*",
            "• Catatan: {$alasan}",
            '',
            'Silakan cek kembali bukti pembayaran dan ajukan ulang melalui portal siswa atau hubungi bagian keuangan madrasah. Terima kasih.',
        ]);
    }

    private function namaSekolah(): string
    {
        if ($this->namaSekolahCache === null) {
            $this->namaSekolahCache = trim((string) (Sekolah::query()->value('nama') ?: config('app.name', 'MI Assaidiyyah')));
        }

        return $this->namaSekolahCache;
    }

    private function catatLogAman(string $aksi, ?\Illuminate\Database\Eloquent\Model $objek, string $ringkasan): void
    {
        try {
            LogAktivitas::catat(
                modul: 'notifikasi_wa',
                aksi: $aksi,
                objek: $objek,
                ringkasan: $ringkasan,
            );
        } catch (\Throwable) {
            // Jangan sampai pencatatan log mengganggu proses utama.
        }
    }
}
