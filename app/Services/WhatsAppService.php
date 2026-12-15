<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function aktif(): bool
    {
        return (bool) config('services.whatsapp.enabled', true)
            && $this->driver() !== 'null';
    }

    public function driver(): string
    {
        return strtolower(trim((string) config('services.whatsapp.driver', 'log')));
    }

    public function normalisasiNomor(?string $nomor): ?string
    {
        if ($nomor === null) {
            return null;
        }

        $hanyaDigit = preg_replace('/\D+/', '', $nomor);
        if (! is_string($hanyaDigit) || $hanyaDigit === '') {
            return null;
        }

        $kodeNegara = preg_replace('/\D+/', '', (string) config('services.whatsapp.country_code', '62')) ?: '62';

        if (str_starts_with($hanyaDigit, '0')) {
            $hanyaDigit = $kodeNegara.substr($hanyaDigit, 1);
        } elseif (str_starts_with($hanyaDigit, '8')) {
            $hanyaDigit = $kodeNegara.$hanyaDigit;
        }

        if (! preg_match('/^'.$kodeNegara.'[0-9]{8,13}$/', $hanyaDigit)) {
            return null;
        }

        return $hanyaDigit;
    }

    /**
     * @return array{ok: bool, driver: string, target: ?string, detail: string}
     */
    public function kirim(?string $target, string $pesan): array
    {
        $driver = $this->driver();
        $nomor = $this->normalisasiNomor($target);

        if ($nomor === null) {
            return [
                'ok' => false,
                'driver' => $driver,
                'target' => null,
                'detail' => 'Nomor WhatsApp tidak valid atau kosong.',
            ];
        }

        if (! $this->aktif()) {
            return [
                'ok' => false,
                'driver' => $driver,
                'target' => $nomor,
                'detail' => 'Pengiriman WhatsApp sedang dinonaktifkan.',
            ];
        }

        if ($driver === 'log') {
            Log::info('[WhatsApp:simulasi] Pesan dicatat (driver=log).', [
                'target' => $nomor,
                'pesan' => $pesan,
            ]);

            return [
                'ok' => true,
                'driver' => 'log',
                'target' => $nomor,
                'detail' => 'Tercatat pada log simulasi.',
            ];
        }

        if ($driver === 'fonnte') {
            return $this->kirimViaFonnte($nomor, $pesan);
        }

        Log::warning('[WhatsApp] Driver tidak dikenal.', ['driver' => $driver]);

        return [
            'ok' => false,
            'driver' => $driver,
            'target' => $nomor,
            'detail' => "Driver WhatsApp '{$driver}' tidak didukung.",
        ];
    }

    /**
     * @param  array<int, string|null>  $daftarNomor
     * @return array{total: int, terkirim: int, gagal: int, dilewati: int, driver: string}
     */
    public function kirimMassal(array $daftarNomor, string $pesan): array
    {
        $driver = $this->driver();
        $dilewati = 0;
        $valid = [];

        foreach ($daftarNomor as $mentah) {
            $nomor = $this->normalisasiNomor(is_string($mentah) ? $mentah : null);
            if ($nomor === null) {
                $dilewati++;

                continue;
            }
            $valid[$nomor] = $nomor;
        }

        $daftarValid = array_values($valid);
        $total = count($daftarValid);

        if ($total === 0) {
            return [
                'total' => 0,
                'terkirim' => 0,
                'gagal' => 0,
                'dilewati' => $dilewati,
                'driver' => $driver,
            ];
        }

        if (! $this->aktif()) {
            return [
                'total' => $total,
                'terkirim' => 0,
                'gagal' => 0,
                'dilewati' => $dilewati + $total,
                'driver' => $driver,
            ];
        }

        if ($driver === 'log') {
            Log::info('[WhatsApp:simulasi] Broadcast massal dicatat (driver=log).', [
                'jumlah_penerima' => $total,
                'daftar_target' => $daftarValid,
                'pesan' => $pesan,
            ]);

            return [
                'total' => $total,
                'terkirim' => $total,
                'gagal' => 0,
                'dilewati' => $dilewati,
                'driver' => 'log',
            ];
        }

        if ($driver === 'fonnte') {
            $terkirim = 0;
            $gagal = 0;

            foreach (array_chunk($daftarValid, 50) as $batch) {
                $hasilBatch = $this->kirimViaFonnte(implode(',', $batch), $pesan);
                if ($hasilBatch['ok']) {
                    $terkirim += count($batch);
                } else {
                    $gagal += count($batch);
                }
            }

            return [
                'total' => $total,
                'terkirim' => $terkirim,
                'gagal' => $gagal,
                'dilewati' => $dilewati,
                'driver' => 'fonnte',
            ];
        }

        return [
            'total' => $total,
            'terkirim' => 0,
            'gagal' => $total,
            'dilewati' => $dilewati,
            'driver' => $driver,
        ];
    }

    /**
     * @return array{ok: bool, driver: string, target: string, detail: string}
     */
    private function kirimViaFonnte(string $target, string $pesan): array
    {
        $token = trim((string) config('services.whatsapp.fonnte_token', ''));
        $url = trim((string) config('services.whatsapp.fonnte_url', 'https://api.fonnte.com/send'));
        $countryCode = trim((string) config('services.whatsapp.country_code', '62'));
        $delay = trim((string) config('services.whatsapp.delay', '2'));
        $timeout = max(3, (int) config('services.whatsapp.timeout', 10));

        if ($token === '') {
            Log::warning('[WhatsApp:fonnte] FONNTE_TOKEN belum diisi pada .env.');

            return [
                'ok' => false,
                'driver' => 'fonnte',
                'target' => $target,
                'detail' => 'FONNTE_TOKEN belum dikonfigurasi.',
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
                ->withOptions([
                    'verify' => $this->tentukanOpsiVerifySsl(),
                ])
                ->timeout($timeout)
                ->asForm()
                ->post($url, [
                    'target' => $target,
                    'message' => $pesan,
                    'countryCode' => $countryCode,
                    'delay' => $delay,
                ]);

            $body = $response->json();
            $fonnteOk = $response->successful()
                && (! is_array($body) || (($body['status'] ?? true) !== false));

            if (! $fonnteOk) {
                $alasan = is_array($body) ? (string) ($body['reason'] ?? $body['detail'] ?? 'Respons ditolak Fonnte.') : $response->body();
                Log::warning('[WhatsApp:fonnte] Gagal mengirim pesan.', [
                    'http_status' => $response->status(),
                    'alasan' => $alasan,
                ]);

                return [
                    'ok' => false,
                    'driver' => 'fonnte',
                    'target' => $target,
                    'detail' => $alasan,
                ];
            }

            Log::info('[WhatsApp:fonnte] Pesan berhasil diteruskan ke gateway Fonnte.', [
                'target_count' => substr_count($target, ',') + 1,
            ]);

            return [
                'ok' => true,
                'driver' => 'fonnte',
                'target' => $target,
                'detail' => 'Terkirim melalui Fonnte.',
            ];
        } catch (\Throwable $e) {
            Log::error('[WhatsApp:fonnte] Terjadi kesalahan koneksi gateway.', [
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'driver' => 'fonnte',
                'target' => $target,
                'detail' => $e->getMessage(),
            ];
        }
    }

    private function tentukanOpsiVerifySsl(): bool|string
    {
        if (! (bool) config('services.whatsapp.verify_ssl', true)) {
            return false;
        }

        $caCustom = trim((string) config('services.whatsapp.ca_bundle', ''));
        if ($caCustom !== '' && is_file($caCustom) && is_readable($caCustom)) {
            return $caCustom;
        }

        $curlCa = trim((string) ini_get('curl.cainfo'));
        $opensslCa = trim((string) ini_get('openssl.cafile'));
        if (($curlCa !== '' && is_file($curlCa)) || ($opensslCa !== '' && is_file($opensslCa))) {
            return true;
        }

        if (PHP_OS_FAMILY === 'Windows') {
            $kandidatBundle = [
                'C:\\Program Files\\Git\\mingw64\\etc\\ssl\\certs\\ca-bundle.crt',
                'C:\\Program Files\\Git\\usr\\ssl\\certs\\ca-bundle.crt',
                'C:\\laragon\\etc\\ssl\\cacert.pem',
                'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
            ];

            foreach ($kandidatBundle as $path) {
                if (is_file($path) && is_readable($path)) {
                    return $path;
                }
            }
        }

        return true;
    }
}
