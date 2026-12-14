<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_keuangan', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('qris_berkas_id')->nullable()->constrained('berkas');
            $table->timestamp('diubah_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_keuangan');
    }
};
