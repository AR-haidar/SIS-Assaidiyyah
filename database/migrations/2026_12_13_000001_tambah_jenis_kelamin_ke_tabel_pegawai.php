<?php

use App\Enums\JenisKelamin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pegawai', 'jenis_kelamin')) {
            Schema::table('pegawai', function (Blueprint $table): void {
                $table->enum('jenis_kelamin', array_column(JenisKelamin::cases(), 'value'))->nullable();
            });
        }
    }

    public function down(): void
    {
        // Pertahankan kolom dan nilainya karena kolom juga bisa berasal dari migrasi dasar.
    }
};
