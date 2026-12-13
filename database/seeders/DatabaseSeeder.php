<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    private static bool $seedingDemo = false;

    public static function requireDemoRun(): void
    {
        if (! self::$seedingDemo) {
            throw new RuntimeException('Run demo fixtures through DatabaseSeeder on an empty local demo database.');
        }
    }

    public function run(): void
    {
        $base = [PeranSeeder::class, ReferensiSeeder::class, JenisTagihanSeeder::class];
        if (! app()->environment('local')) {
            $this->call($base);

            return;
        }

        if (! filter_var(env('DEMO_SEED', false), FILTER_VALIDATE_BOOL)) {
            throw new RuntimeException('Set DEMO_SEED=true only for a dedicated local demo database.');
        }

        if (DB::connection()->getTablePrefix() !== '') {
            throw new RuntimeException('Demo seed requires a dedicated database without a table prefix.');
        }

        DB::transaction(function () use ($base) {
            foreach (Schema::getTableListing(Schema::getCurrentSchemaName(), false) as $table) {
                if ($table !== 'migrations' && DB::table($table)->exists()) {
                    throw new RuntimeException('Demo seed requires empty tables: '.$table);
                }
            }

            self::$seedingDemo = true;
            try {
                $this->call([...$base, AkademikKepegawaianSeeder::class, ProfilSekolahSeeder::class,
                    KesiswaanSeeder::class, PresensiSeeder::class, KeuanganSeeder::class,
                    PengumumanPerpustakaanSeeder::class, LandingHumasSeeder::class]);
            } finally {
                self::$seedingDemo = false;
            }
        });
    }
}
