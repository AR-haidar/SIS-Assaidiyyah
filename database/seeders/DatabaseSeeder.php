<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PeranSeeder::class,
            ReferensiSeeder::class,
            JenisTagihanSeeder::class,
        ]);

        if (app()->environment('local')) {
            $this->call([
                AkademikKepegawaianSeeder::class,
                ProfilSekolahSeeder::class,
                KesiswaanSeeder::class,
                PresensiSeeder::class,
                KeuanganSeeder::class,
                PengumumanPerpustakaanSeeder::class,
                LandingHumasSeeder::class,
            ]);
        }
    }
}
