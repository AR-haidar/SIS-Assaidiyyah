<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaturanKeuangan extends Model
{
    protected $table = 'pengaturan_keuangan';

    public const UPDATED_AT = 'diubah_pada';

    public const CREATED_AT = null;

    protected $fillable = [
        'qris_berkas_id',
        'bank_nama',
        'bank_nomor_rekening',
        'bank_pemilik_rekening',
    ];

    public function qris(): BelongsTo
    {
        return $this->belongsTo(Berkas::class, 'qris_berkas_id');
    }
}
