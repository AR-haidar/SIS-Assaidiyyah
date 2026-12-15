
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplikat = DB::table('buku_kategori')
            ->select('buku_id')
            ->groupBy('buku_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplikat) {
            throw new \RuntimeException(
                'Masih terdapat buku dengan lebih dari satu kategori. '
                . 'Periksa data sebelum menjalankan migration.'
            );
        }

        Schema::table('buku_kategori', function (Blueprint $table) {
            $table->unique(
                'buku_id',
                'uq_buku_kategori_satu_buku'
            );
        });
    }

    public function down(): void
    {
        Schema::table('buku_kategori', function (Blueprint $table) {
            $table->dropUnique('uq_buku_kategori_satu_buku');
        });
    }
};