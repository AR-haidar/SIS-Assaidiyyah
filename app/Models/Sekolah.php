<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sekolah extends Model
{
    use SoftDeletes;

    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diubah_pada';

    public const DELETED_AT = 'dihapus_pada';

    protected $table = 'sekolah';

    protected $fillable = [
        'nama',
        'deskripsi_singkat',
        'visi',
        'jenjang',
        'status_sekolah',
        'akreditasi',
        'status_akreditasi',
        'npsn',
        'yayasan',
        'nomor_sk_operasional',
        'sk_berkas_id',
        'foto_gedung_berkas_id',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kota_kabupaten',
        'provinsi',
        'kode_pos',
        'telepon',
        'email',
        'website',
        'target_kehadiran_pegawai',
    ];

    protected $casts = [
        'target_kehadiran_pegawai' => 'decimal:2',
    ];

    public function fotoGedung(): BelongsTo
    {
        return $this->belongsTo(Berkas::class, 'foto_gedung_berkas_id');
    }

    public function berkasSk(): BelongsTo
    {
        return $this->belongsTo(Berkas::class, 'sk_berkas_id');
    }

    public function skBerkas(): BelongsTo
    {
        return $this->belongsTo(Berkas::class, 'sk_berkas_id');
    }
}
