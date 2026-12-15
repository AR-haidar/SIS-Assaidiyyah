<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('presensi_pegawai', function (Blueprint $table): void {
            $table->time('jam_masuk')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('presensi_pegawai', function (Blueprint $table): void {
            $table->dropColumn('jam_masuk');
        });
    }
};
