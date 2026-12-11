<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontak_sekolah', function (Blueprint $table): void {
            $table->id();
            $table->text('alamat')->nullable();
            $table->string('wilayah', 120)->nullable();
            $table->string('kode_pos', 15)->nullable();
            $table->string('peta_url', 255)->nullable();
            $table->string('telepon', 50)->nullable();
            $table->string('whatsapp', 50)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('email_spmb', 120)->nullable();
            $table->string('jam_layanan', 255)->nullable();
            $table->text('catatan_layanan')->nullable();
            $table->string('facebook', 255)->nullable();
            $table->string('instagram', 120)->nullable();
            $table->string('youtube', 255)->nullable();
            $table->string('tiktok', 120)->nullable();
            $table->enum('status', ['draft', 'terbit'])->default('draft');
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamp('diubah_pada')->useCurrent();
            $table->timestamp('dihapus_pada')->nullable();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontak_sekolah');
    }
};
