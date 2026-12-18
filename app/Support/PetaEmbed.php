<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

final class PetaEmbed
{
    public static function dari(?string $petaUrl, ?string $alamat): ?string
    {
        $embed = self::dariTautan($petaUrl);

        if ($embed !== null) {
            return $embed;
        }

        $alamat = trim((string) $alamat);

        return $alamat !== ''
            ? 'https://www.google.com/maps?q=' . rawurlencode($alamat) . '&z=16&output=embed'
            : null;
    }

    private static function dariTautan(?string $petaUrl): ?string
    {
        $raw = trim((string) $petaUrl);

        if ($raw === '') {
            return null;
        }

        if (! self::tampakSepertiTautan($raw)) {
            return self::buatEmbed($raw);
        }

        $url = self::normalisasiTautan($raw);

        if (self::sudahEmbed($url)) {
            return $url;
        }

        $query = self::ekstrakQuery($url);

        if ($query !== null) {
            return self::buatEmbed($query);
        }

        $terurai = Cache::remember(
            'peta-embed:' . md5($url),
            now()->addDay(),
            fn (): ?string => self::ikutiPengalihan($url)
        );

        if ($terurai === null) {
            return null;
        }

        if (self::sudahEmbed($terurai)) {
            return $terurai;
        }

        $query = self::ekstrakQuery($terurai);

        return $query !== null ? self::buatEmbed($query) : null;
    }

    private static function tampakSepertiTautan(string $raw): bool
    {
        if (preg_match('#^(https?:)?//#i', $raw)) {
            return true;
        }

        return (bool) preg_match('~^[a-z0-9.-]+\.[a-z]{2,}(?:[/?#].*)?$~i', $raw);
    }

    private static function normalisasiTautan(string $raw): string
    {
        if (str_starts_with($raw, '//')) {
            return 'https:' . $raw;
        }

        if (! preg_match('#^https?://#i', $raw)) {
            return 'https://' . ltrim($raw, '/');
        }

        return $raw;
    }

    private static function sudahEmbed(string $url): bool
    {
        return str_contains($url, 'output=embed') || (bool) preg_match('#/maps/embed#i', $url);
    }

    private static function buatEmbed(string $query): string
    {
        return 'https://www.google.com/maps?q=' . rawurlencode($query) . '&z=16&output=embed';
    }

    private static function ekstrakQuery(string $url): ?string
    {
        $url = html_entity_decode($url);

        if (preg_match('/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/', $url, $cocok)) {
            return $cocok[1] . ',' . $cocok[2];
        }

        if (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $url, $cocok)) {
            return $cocok[1] . ',' . $cocok[2];
        }

        parse_str((string) parse_url($url, PHP_URL_QUERY), $parameter);

        foreach (['q', 'query', 'destination', 'daddr', 'll'] as $kunci) {
            if (! empty($parameter[$kunci]) && is_string($parameter[$kunci])) {
                return trim($parameter[$kunci]);
            }
        }

        $path = (string) parse_url($url, PHP_URL_PATH);

        foreach (['search', 'place'] as $jenis) {
            if (preg_match('#/maps/' . $jenis . '/([^/?]+)#i', $path, $cocok)) {
                $nilai = trim(rawurldecode($cocok[1]));

                if ($nilai !== '') {
                    return $nilai;
                }
            }
        }

        return null;
    }

    private static function ikutiPengalihan(string $url): ?string
    {
        $saatIni = $url;

        for ($percobaan = 0; $percobaan < 5; $percobaan++) {
            try {
                $respons = Http::timeout(5)
                    ->withOptions(['allow_redirects' => false])
                    ->head($saatIni);

                if ($respons->status() >= 400) {
                    $respons = Http::timeout(5)
                        ->withOptions(['allow_redirects' => false])
                        ->get($saatIni);
                }
            } catch (Throwable) {
                return null;
            }

            $lokasi = $respons->header('Location');

            if (! is_string($lokasi) || trim($lokasi) === '') {
                return $saatIni;
            }

            $saatIni = self::absolutkan($saatIni, trim($lokasi));
        }

        return $saatIni;
    }

    private static function absolutkan(string $dasar, string $lokasi): string
    {
        if (preg_match('#^https?://#i', $lokasi)) {
            return $lokasi;
        }

        $bagian = parse_url($dasar);
        $skema = $bagian['scheme'] ?? 'https';
        $host = $bagian['host'] ?? '';

        if ($host === '') {
            return $lokasi;
        }

        if (str_starts_with($lokasi, '//')) {
            return $skema . ':' . $lokasi;
        }

        if (str_starts_with($lokasi, '/')) {
            return $skema . '://' . $host . $lokasi;
        }

        $direktori = isset($bagian['path']) ? rtrim(dirname($bagian['path']), '/') : '';

        return $skema . '://' . $host . $direktori . '/' . $lokasi;
    }
}
