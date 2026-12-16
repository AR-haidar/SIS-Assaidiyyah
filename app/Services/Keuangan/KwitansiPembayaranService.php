<?php

namespace App\Services\Keuangan;

use App\Enums\StatusVerifikasi;
use App\Models\Pembayaran;
use App\Models\Sekolah;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class KwitansiPembayaranService
{
    public function streamPdf(Pembayaran $pembayaran): Response
    {
        abort_unless($pembayaran->status_verifikasi === StatusVerifikasi::Disetujui, 404);

        $pembayaran->loadMissing([
            'tagihan.siswa.rombel',
            'tagihan.jenisTagihan',
            'tagihan.tahunAjaran',
            'metodePembayaran',
            'verifikator',
        ]);

        $tagihan = $pembayaran->tagihan;
        $siswa = $tagihan?->siswa;
        $rombel = $siswa?->rombel->firstWhere('tahun_ajaran_id', $tagihan?->tahun_ajaran_id)
            ?? $siswa?->rombel->first();
        $sekolah = Sekolah::query()->first();

        $tanggalSah = $pembayaran->tanggal_pembayaran ?? $pembayaran->diverifikasi_pada ?? $pembayaran->tanggal_pengajuan ?? now('Asia/Jakarta');
        $nomorKwitansi = sprintf(
            'KWT-%s-%05d',
            $tanggalSah->timezone('Asia/Jakarta')->format('Ym'),
            (int) $pembayaran->getKey(),
        );

        $nominalBulat = (int) round((float) $pembayaran->nominal);
        $terbilang = ucfirst(trim($this->terbilang($nominalBulat))).' rupiah';

        $pdf = Pdf::loadView('keuangan.kwitansi-pembayaran-pdf', [
            'nomorKwitansi' => $nomorKwitansi,
            'sekolah' => $sekolah,
            'namaSekolah' => $sekolah?->nama ?: "MI Assa'idiyyah",
            'pembayaran' => $pembayaran,
            'tagihan' => $tagihan,
            'siswa' => $siswa,
            'kelas' => $rombel?->nama ?? '-',
            'terbilang' => $terbilang,
            'dicetakPada' => now('Asia/Jakarta'),
        ])->setPaper('a5', 'landscape');

        return $pdf->stream(strtolower($nomorKwitansi).'.pdf');
    }

    public function terbilang(int $angka): string
    {
        if ($angka === 0) {
            return 'nol';
        }

        if ($angka < 0) {
            return 'minus '.$this->terbilang(abs($angka));
        }

        $satuan = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

        if ($angka < 12) {
            return $satuan[$angka];
        }
        if ($angka < 20) {
            return $this->terbilang($angka - 10).' belas';
        }
        if ($angka < 100) {
            return trim($this->terbilang(intdiv($angka, 10)).' puluh '.$this->terbilang($angka % 10));
        }
        if ($angka < 200) {
            return trim('seratus '.$this->terbilang($angka - 100));
        }
        if ($angka < 1000) {
            return trim($this->terbilang(intdiv($angka, 100)).' ratus '.$this->terbilang($angka % 100));
        }
        if ($angka < 2000) {
            return trim('seribu '.$this->terbilang($angka - 1000));
        }
        if ($angka < 1_000_000) {
            return trim($this->terbilang(intdiv($angka, 1000)).' ribu '.$this->terbilang($angka % 1000));
        }
        if ($angka < 1_000_000_000) {
            return trim($this->terbilang(intdiv($angka, 1_000_000)).' juta '.$this->terbilang($angka % 1_000_000));
        }
        if ($angka < 1_000_000_000_000) {
            return trim($this->terbilang(intdiv($angka, 1_000_000_000)).' miliar '.$this->terbilang($angka % 1_000_000_000));
        }

        return (string) $angka;
    }
}
