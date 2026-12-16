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

        if (app()->environment('local') || env('SEED_DEMO_DATA')) {
            $this->call([
                AkademikKepegawaianSeeder::class,
                ProfilSekolahSeeder::class,
                KesiswaanSeeder::class,
                PresensiSeeder::class,
                KeuanganSeeder::class,
                PengumumanPerpustakaanSeeder::class,
                LandingHumasSeeder::class,
                AkunDemoSeeder::class,
                PerpustakaanSeeder::class,
                DataUjiKeuanganSeeder::class,
            ]);
        }
    }
}
