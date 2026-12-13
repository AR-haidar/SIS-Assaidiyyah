<?php

use Database\Seeders\AkademikKepegawaianSeeder;
use Database\Seeders\KesiswaanSeeder;
use Database\Seeders\KeuanganSeeder;
use Database\Seeders\LandingHumasSeeder;
use Database\Seeders\PengumumanPerpustakaanSeeder;
use Database\Seeders\PresensiSeeder;
use Database\Seeders\ProfilSekolahSeeder;

require dirname(__DIR__, 2).'/vendor/autoload.php';

foreach ([
    AkademikKepegawaianSeeder::class,
    KesiswaanSeeder::class,
    ProfilSekolahSeeder::class,
    PresensiSeeder::class,
    KeuanganSeeder::class,
    PengumumanPerpustakaanSeeder::class,
    LandingHumasSeeder::class,
] as $seeder) {
    try {
        (new $seeder)->run();
    } catch (RuntimeException $exception) {
        if ($exception->getMessage() !== 'Run demo fixtures through DatabaseSeeder on an empty local demo database.') {
            throw $exception;
        }

        continue;
    }

    throw new RuntimeException($seeder.' allowed direct execution.');
}

echo "Demo seeders reject direct execution without accessing a database.\n";
