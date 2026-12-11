<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konten_beranda', function (Blueprint $table): void {
            $table->id();
            $table->string('badge', 100)->nullable();
            $table->string('headline', 100)->nullable();
            $table->string('intro', 220)->nullable();
            $table->foreignId('banner_berkas_id')->nullable()->constrained('berkas')->nullOnDelete();
            $table->enum('status', ['draft', 'terbit'])->default('draft');
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamp('diubah_pada')->useCurrent();
            $table->timestamp('dihapus_pada')->nullable();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konten_beranda');
    }
};
