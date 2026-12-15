<?php

namespace App\Support;

final class IstilahTagihan
{
    public static function gunakanInfaq(string $teks): string
    {
        return preg_replace('/\bSPP\b/iu', 'Infaq', $teks) ?? $teks;
    }

    /** @return list<string> */
    public static function variasiPencarian(string $teks): array
    {
        $infaq = self::gunakanInfaq($teks);
        $spp = preg_replace('/\bInfaq\b/iu', 'SPP', $infaq) ?? $infaq;

        return array_values(array_unique([$teks, $infaq, $spp]));
    }
}
