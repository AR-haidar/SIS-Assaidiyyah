<?php

namespace App\Services\Keuangan;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Throwable;

class ValidasiQrisService
{
    /**
     * Validasi file gambar agar dipastikan mengandung kode QRIS resmi Bank Indonesia (EMVCo).
     *
     * @return array{
     *     valid: bool,
     *     payload: ?string,
     *     merchant_name: ?string,
     *     merchant_city: ?string,
     *     nmid: ?string,
     *     alasan: ?string
     * }
     */
    public function validasiGambar(string $pathGambar): array
    {
        if (! is_file($pathGambar) || ! is_readable($pathGambar)) {
            return $this->gagal('Berkas gambar QRIS tidak dapat dibaca.');
        }

        $payload = $this->bacaQrDariGambar($pathGambar);

        if ($payload === null || trim($payload) === '') {
            return $this->gagal(
                'Gambar tidak mengandung kode QR yang terbaca. Pastikan Anda mengunggah gambar QRIS resmi yang jelas dan tidak terpotong.'
            );
        }

        return $this->validasiPayload($payload);
    }

    /**
     * Validasi payload teks berdasarkan standar EMVCo QRIS Indonesia + checksum CRC-16/CCITT-FALSE.
     *
     * @return array{
     *     valid: bool,
     *     payload: ?string,
     *     merchant_name: ?string,
     *     merchant_city: ?string,
     *     nmid: ?string,
     *     alasan: ?string
     * }
     */
    public function validasiPayload(string $payload): array
    {
        $teks = trim($payload);
        if (strlen($teks) < 40 || ! str_starts_with($teks, '000201')) {
            return $this->gagal(
                'Kode QR pada gambar ini bukan merupakan QRIS resmi (standar Bank Indonesia). Pastikan Anda mengunggah gambar QRIS pembayaran.'
            );
        }

        $tags = $this->parseTlv($teks);
        if ($tags === null) {
            return $this->gagal(
                'Format kode QR tidak sesuai standar QRIS EMVCo. Unggah gambar QRIS pembayaran resmi.'
            );
        }

        // Tag 00: Payload Format Indicator = "01"
        if (($tags['00'] ?? null) !== '01') {
            return $this->gagal('Format indikator QRIS tidak valid.');
        }

        // Tag 58: Country Code = "ID"
        if (strtoupper((string) ($tags['58'] ?? '')) !== 'ID') {
            return $this->gagal('Kode QR bukan merupakan QRIS Indonesia (kode negara bukan ID).');
        }

        // Tag 53: Transaction Currency = "360" (IDR)
        if (($tags['53'] ?? null) !== '360') {
            return $this->gagal('Kode QR bukan merupakan QRIS mata uang Rupiah (IDR).');
        }

        // Tag 59: Merchant Name wajib ada
        $merchantName = trim((string) ($tags['59'] ?? ''));
        if ($merchantName === '') {
            return $this->gagal('Informasi nama merchant pada QRIS tidak ditemukan.');
        }

        // Tag 26-51: Merchant Account Information harus memiliki identifier QRIS / penyelenggara
        $punyaAkunQris = false;
        $nmid = null;
        for ($id = 26; $id <= 51; $id++) {
            $kode = sprintf('%02d', $id);
            if (! isset($tags[$kode])) {
                continue;
            }
            $subTags = $this->parseTlv($tags[$kode]);
            if ($subTags === null) {
                continue;
            }
            $gui = strtoupper(trim((string) ($subTags['00'] ?? '')));
            if ($gui !== '' && str_contains($gui, '.')) {
                $punyaAkunQris = true;
            }
            if ($kode === '51' && ! empty($subTags['02'])) {
                $nmid = trim((string) $subTags['02']);
            }
        }

        if (! $punyaAkunQris) {
            return $this->gagal('Informasi akun penyelenggara QRIS tidak ditemukan pada kode QR.');
        }

        // Tag 63: CRC-16/CCITT-FALSE wajib berada di ujung payload dan cocok
        $crcTersimpan = strtoupper((string) ($tags['63'] ?? ''));
        if (
            strlen($crcTersimpan) !== 4
            || ! ctype_xdigit($crcTersimpan)
            || ! str_ends_with(strtoupper($teks), '6304'.$crcTersimpan)
        ) {
            return $this->gagal('Checksum CRC pada kode QRIS tidak valid.');
        }

        $crcHitung = $this->hitungCrc16(substr($teks, 0, -4));
        if ($crcHitung !== $crcTersimpan) {
            return $this->gagal('Checksum CRC kode QRIS tidak cocok. Pastikan gambar QRIS asli dan tidak rusak.');
        }

        return [
            'valid' => true,
            'payload' => $teks,
            'merchant_name' => $merchantName,
            'merchant_city' => trim((string) ($tags['60'] ?? '')) ?: null,
            'nmid' => $nmid,
            'alasan' => null,
        ];
    }

    /**
     * Hitung CRC-16/CCITT-FALSE (polinomial 0x1021, initial 0xFFFF) sesuai spesifikasi EMVCo.
     */
    public function hitungCrc16(string $data): string
    {
        $crc = 0xFFFF;
        $panjang = strlen($data);

        for ($i = 0; $i < $panjang; $i++) {
            $crc ^= (ord($data[$i]) << 8);
            for ($bit = 0; $bit < 8; $bit++) {
                if (($crc & 0x8000) !== 0) {
                    $crc = (($crc << 1) ^ 0x1021) & 0xFFFF;
                } else {
                    $crc = ($crc << 1) & 0xFFFF;
                }
            }
        }

        return strtoupper(sprintf('%04X', $crc));
    }

    /**
     * Parse struktur Tag-Length-Value (TLV) standar EMVCo.
     *
     * @return array<string, string>|null
     */
    private function parseTlv(string $data): ?array
    {
        $hasil = [];
        $posisi = 0;
        $total = strlen($data);

        while ($posisi < $total) {
            if ($posisi + 4 > $total) {
                return null;
            }

            $tag = substr($data, $posisi, 2);
            $panjangStr = substr($data, $posisi + 2, 2);

            if (! ctype_digit($tag) || ! ctype_digit($panjangStr)) {
                return null;
            }

            $panjang = (int) $panjangStr;
            $posisi += 4;

            if ($posisi + $panjang > $total) {
                return null;
            }

            $hasil[$tag] = substr($data, $posisi, $panjang);
            $posisi += $panjang;
        }

        return $hasil;
    }

    /**
     * Baca string QR dari gambar dengan beberapa strategi (hemat memori & mendukung poster QRIS beresolusi tinggi).
     */
    private function bacaQrDariGambar(string $pathGambar): ?string
    {
        $info = @getimagesize($pathGambar);
        $lebarAsli = is_array($info) ? (int) ($info[0] ?? 0) : 0;
        $tinggiAsli = is_array($info) ? (int) ($info[1] ?? 0) : 0;

        // Hanya decode langsung jika dimensi sudah kecil (<= 650px) agar LuminanceSource tidak kehabisan memori PHP 128M.
        if ($lebarAsli > 0 && $tinggiAsli > 0 && max($lebarAsli, $tinggiAsli) <= 650) {
            $langsung = $this->cobaDecodeFile($pathGambar);
            if ($langsung !== null) {
                return $langsung;
            }
        }

        $sumber = $this->bukaGambarGd($pathGambar, is_array($info) ? (int) ($info[2] ?? 0) : 0);
        if ($sumber === null) {
            // Fallback terakhir jika GD gagal membuka file berukuran kecil
            return max($lebarAsli, $tinggiAsli) <= 800 ? $this->cobaDecodeFile($pathGambar) : null;
        }

        $lebar = imagesx($sumber);
        $tinggi = imagesy($sumber);

        // Variasi area & skala aman memori (maks 600-720px agar < 20MB RAM di PHP)
        $kandidat = [
            // Gambar penuh skala sedang (paling sering langsung terbaca)
            ['x' => 0.0, 'y' => 0.0, 'w' => 1.0, 'h' => 1.0, 'max' => 640],
            // Area tengah umum poster QRIS portrait (kotak QR di tengah)
            ['x' => 0.06, 'y' => 0.14, 'w' => 0.88, 'h' => 0.72, 'max' => 600],
            // Area tengah lebih rapat
            ['x' => 0.12, 'y' => 0.20, 'w' => 0.76, 'h' => 0.62, 'max' => 600],
            // Area tengah bawah (poster dengan header besar)
            ['x' => 0.08, 'y' => 0.25, 'w' => 0.84, 'h' => 0.65, 'max' => 600],
            // Fallback sedikit lebih tajam untuk QRIS padat beresolusi besar
            ['x' => 0.0, 'y' => 0.0, 'w' => 1.0, 'h' => 1.0, 'max' => 760],
        ];

        try {
            foreach ($kandidat as $k) {
                $tempFile = tempnam(sys_get_temp_dir(), 'qris_');
                if ($tempFile === false) {
                    continue;
                }
                $pngPath = $tempFile.'.png';
                @rename($tempFile, $pngPath);

                try {
                    $srcX = (int) round($lebar * $k['x']);
                    $srcY = (int) round($tinggi * $k['y']);
                    $srcW = max(1, (int) round($lebar * $k['w']));
                    $srcH = max(1, (int) round($tinggi * $k['h']));

                    $skala = min(1.0, $k['max'] / max($srcW, $srcH));
                    $dstW = max(1, (int) round($srcW * $skala));
                    $dstH = max(1, (int) round($srcH * $skala));

                    $kanvas = imagecreatetruecolor($dstW, $dstH);
                    if ($kanvas === false) {
                        continue;
                    }

                    // Isi latar putih untuk PNG/WebP transparan
                    $putih = imagecolorallocate($kanvas, 255, 255, 255);
                    imagefill($kanvas, 0, 0, $putih);
                    imagecopyresampled($kanvas, $sumber, 0, 0, $srcX, $srcY, $dstW, $dstH, $srcW, $srcH);
                    imagefilter($kanvas, IMG_FILTER_GRAYSCALE);
                    imagefilter($kanvas, IMG_FILTER_CONTRAST, -15);
                    imagepng($kanvas, $pngPath, 6);
                    imagedestroy($kanvas);

                    $hasil = $this->cobaDecodeFile($pngPath);
                    if ($hasil !== null) {
                        return $hasil;
                    }
                } finally {
                    @unlink($pngPath);
                    @unlink($tempFile);
                    gc_collect_cycles();
                }
            }
        } finally {
            imagedestroy($sumber);
        }

        return null;
    }

    private function bukaGambarGd(string $path, int $imageType): mixed
    {
        if (! function_exists('imagepng')) {
            return null;
        }

        $img = match ($imageType) {
            IMAGETYPE_JPEG => function_exists('imagecreatefromjpeg') ? @imagecreatefromjpeg($path) : false,
            IMAGETYPE_PNG => function_exists('imagecreatefrompng') ? @imagecreatefrompng($path) : false,
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };

        if ($img === false && function_exists('imagecreatefromstring')) {
            $biner = @file_get_contents($path);
            if ($biner !== false) {
                $img = @imagecreatefromstring($biner);
            }
        }

        return $img !== false ? $img : null;
    }

    private function cobaDecodeFile(string $path): ?string
    {
        try {
            $options = new QROptions([
                'readerUseImagickIfAvailable' => false,
                'readerGrayscale' => true,
                'readerIncreaseContrast' => true,
            ]);
            $result = (new QRCode($options))->readFromFile($path);
            $teks = trim((string) $result);

            return $teks !== '' ? $teks : null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array{
     *     valid: bool,
     *     payload: ?string,
     *     merchant_name: ?string,
     *     merchant_city: ?string,
     *     nmid: ?string,
     *     alasan: string
     * }
     */
    private function gagal(string $alasan): array
    {
        return [
            'valid' => false,
            'payload' => null,
            'merchant_name' => null,
            'merchant_city' => null,
            'nmid' => null,
            'alasan' => $alasan,
        ];
    }
}
