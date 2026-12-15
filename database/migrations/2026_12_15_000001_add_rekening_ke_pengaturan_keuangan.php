<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_keuangan', function (Blueprint $table): void {
            $table->string('bank_nama', 80)->nullable();
            $table->string('bank_nomor_rekening', 40)->nullable();
            $table->string('bank_pemilik_rekening', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan_keuangan', function (Blueprint $table): void {
            $table->dropColumn(['bank_nama', 'bank_nomor_rekening', 'bank_pemilik_rekening']);
        });
    }
};
