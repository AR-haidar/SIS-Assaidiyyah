<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sekolah', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('npsn', 20)->nullable();
            $table->string('nsm', 20)->nullable();
            $table->string('status_sekolah', 100)->nullable();
            $table->string('akreditasi', 50)->nullable();
            $table->string('yayasan', 200)->nullable();
            $table->string('nomor_sk_operasional', 150)->nullable();
            $table->foreignId('sk_berkas_id')->nullable()->constrained('berkas')->nullOnDelete();
            $table->text('deskripsi_singkat')->nullable();
            $table->text('visi')->nullable();
            $table->string('jenjang', 20)->nullable();
            $table->string('status_akreditasi', 50)->nullable();
            $table->text('alamat')->nullable();
            $table->string('kelurahan', 120)->nullable();
            $table->string('kecamatan', 120)->nullable();
            $table->string('kota_kabupaten', 120)->nullable();
            $table->string('provinsi', 120)->nullable();
            $table->string('kode_pos', 20)->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('website', 200)->nullable();
            $table->foreignId('foto_gedung_berkas_id')->nullable()->constrained('berkas')->nullOnDelete();
            $table->decimal('target_kehadiran_pegawai', 5, 2)->default(95.00);
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamp('diubah_pada')->useCurrent();
            $table->timestamp('dihapus_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sekolah');
    }
};
