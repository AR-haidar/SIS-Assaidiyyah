<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

final class PencarianPustakawan
{
    public static function terapkan(Builder $query, string $kata, string ...$kolom): void
    {
        self::terapkanPadaKolom($query, $kata, $kolom);
    }

    /** @param list<string> $kolom */
    public static function terapkanPadaKolom(Builder $query, string $kata, array $kolom, bool $hurufHilangDanTertukar = false): void
    {
        if ($kata === '') {
            return;
        }

        $pola = self::polaSebagian($kata);
        $frasa = self::polaFrasa($kata);
        $typo = self::polaTypo($kata, $hurufHilangDanTertukar);
        $persis = $sebagian = $bentukTypo = [];
        $parameterSebagian = $parameterTypo = [];

        foreach ($kolom as $nama) {
            $field = $query->getQuery()->getGrammar()->wrap($nama);
            $persis[] = "lower({$field}) = lower(?)";
            $sebagian[] = "{$field} ILIKE ?";
            $parameterSebagian[] = $pola;

            if ($frasa !== null) {
                $sebagian[] = "CASE WHEN {$field} ILIKE ? THEN {$field} ~* ? ELSE false END";
                array_push($parameterSebagian, ...$frasa);
            }

            if ($typo === null) {
                continue;
            }

            if ($typo['potongan'] === []) {
                $bentukTypo[] = "{$field} ~* ?";
            } else {
                $bentukTypo[] = "CASE WHEN {$field} ILIKE ANY (ARRAY[?, ?, ?]) THEN {$field} ~* ? ELSE false END";
                array_push($parameterTypo, ...$typo['potongan']);
            }
            $parameterTypo[] = $typo['regex'];
        }

        $sqlPersis = implode(' OR ', $persis);
        $sqlSebagian = implode(' OR ', $sebagian);
        $sqlPencarian = implode(' OR ', [...$sebagian, ...$bentukTypo]);

        $query->whereRaw("({$sqlPencarian})", [...$parameterSebagian, ...$parameterTypo])
            ->orderByRaw(
                "CASE WHEN ({$sqlPersis}) THEN 0 WHEN ({$sqlSebagian}) THEN 1 ELSE 2 END",
                [...array_fill(0, count($kolom), $kata), ...$parameterSebagian],
            );
    }

    /** @return array{string, string}|null */
    private static function polaFrasa(string $kata): ?array
    {
        $bagian = preg_split('/\s+/u', $kata, -1, PREG_SPLIT_NO_EMPTY) ?: [$kata];
        if (count($bagian) < 2) {
            return null;
        }

        // Kata yang disingkat boleh dilengkapi, tetapi urutan katanya tetap.
        $awalKata = preg_match('/\A[\p{L}\p{N}]/u', $kata) === 1 ? '\\m' : '';
        $frasa = $awalKata.implode('[[:alnum:]]*[[:space:]]+', array_map(preg_quote(...), $bagian));

        return [self::polaSebagian($bagian[0]), $frasa];
    }

    private static function polaSebagian(string $kata): string
    {
        return '%'.addcslashes($kata, '\\%_').'%';
    }

    /** @return array{regex: string, potongan: list<string>}|null */
    private static function polaTypo(string $kata, bool $hurufHilangDanTertukar): ?array
    {
        $huruf = mb_str_split($kata);
        if (count($huruf) > 64 || preg_match_all('/[\p{L}\p{N}]/u', $kata) < 4) {
            return null;
        }

        $literal = array_map(preg_quote(...), $huruf);
        $alfanumerik = array_map(static fn (string $karakter): bool => preg_match('/[\p{L}\p{N}]/u', $karakter) === 1, $huruf);
        $gabungan = $hurufHilangDanTertukar && preg_match('/\A[\p{L}\p{N}]{8,}\z/u', $kata) === 1;
        $varian = [];

        foreach ($literal as $i => $karakter) {
            $awal = implode('', array_slice($literal, 0, $i));
            $sisa = implode('', array_slice($literal, $i + 1));
            $varian[] = $awal.'[[:alnum:]]'.$karakter.$sisa;

            if ($alfanumerik[$i]) {
                $varian[] = $awal.$sisa;
                $varian[] = $awal.'[[:alnum:]]'.$sisa;
                if ($alfanumerik[$i + 1] ?? false) {
                    $berikut = $literal[$i + 1];
                    $akhir = implode('', array_slice($literal, $i + 2));
                    $varian[] = $awal.$berikut.$karakter.$akhir;

                    if ($gabungan) {
                        // Huruf yang hilang berada di sekitar pasangan yang tertukar.
                        $varian[] = $awal.'[[:alnum:]]'.$berikut.$karakter.$akhir;
                        $varian[] = $awal.$berikut.'[[:alnum:]]'.$karakter.$akhir;
                        $varian[] = $awal.$berikut.$karakter.'[[:alnum:]]'.$akhir;
                    }
                }
            }
        }

        $varian[] = implode('', $literal).'[[:alnum:]]';
        $awalKata = $alfanumerik[0] ? '\\m' : '';
        // Awalan pendek boleh dicocokkan jika didahului kata lain dalam frasa.
        $cariAwalan = preg_match('/(?:[\p{L}\p{N}]{4}|[\p{L}\p{N}]\s+[\p{L}\p{N}]{2,3})\z/u', $kata) === 1;
        $akhirKata = end($alfanumerik) && ! $cariAwalan ? '\\M' : '';

        // Satu perubahan, termasuk pertukaran huruf, menyisakan minimal satu potongan utuh.
        $panjangPotongan = intdiv(count($huruf), 3);
        $potongan = $panjangPotongan >= 3 ? array_slice(array_chunk($huruf, $panjangPotongan), 0, 3) : [];

        return [
            'regex' => $awalKata.'(?:'.implode('|', array_unique($varian)).')'.$akhirKata,
            'potongan' => array_map(static fn (array $bagian): string => self::polaSebagian(implode('', $bagian)), $potongan),
        ];
    }
}
