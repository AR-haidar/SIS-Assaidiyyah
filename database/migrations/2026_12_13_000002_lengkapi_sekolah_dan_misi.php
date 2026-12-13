<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = ['npsn' => 20, 'nsm' => 20, 'status_sekolah' => 100, 'akreditasi' => 50, 'yayasan' => 200, 'nomor_sk_operasional' => 150, 'kelurahan' => 120, 'kecamatan' => 120, 'kota_kabupaten' => 120, 'provinsi' => 120, 'kode_pos' => 20, 'website' => 200];
        Schema::table('sekolah', function (Blueprint $table) use ($columns) {
            foreach ($columns as $name => $length) {
                if (! Schema::hasColumn('sekolah', $name)) {
                    $table->string($name, $length)->nullable();
                }
            }
            if (! Schema::hasColumn('sekolah', 'sk_berkas_id')) {
                $table->foreignId('sk_berkas_id')->nullable()->constrained('berkas')->nullOnDelete();
            }
        });

        Schema::table('misi_sekolah', function (Blueprint $table) {
            $table->smallInteger('urutan')->default(1)->change();
            if (! Schema::hasIndex('misi_sekolah', ['urutan'])) {
                $table->index('urutan');
            }
        });
    }

    public function down(): void {}
};
