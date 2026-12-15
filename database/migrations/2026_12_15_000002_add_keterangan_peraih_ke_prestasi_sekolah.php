<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prestasi_sekolah', function (Blueprint $table): void {
            $table->string('keterangan_peraih', 120)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('prestasi_sekolah', function (Blueprint $table): void {
            $table->dropColumn('keterangan_peraih');
        });
    }
};
