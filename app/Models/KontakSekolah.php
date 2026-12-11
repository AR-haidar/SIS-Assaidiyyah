<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KontakSekolah extends Model
{
    use SoftDeletes;

    protected $table = 'kontak_sekolah';

    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diubah_pada';

    public const DELETED_AT = 'dihapus_pada';

    protected $fillable = [
        'alamat',
        'wilayah',
        'kode_pos',
        'peta_url',
        'telepon',
        'whatsapp',
        'email',
        'email_spmb',
        'jam_layanan',
        'catatan_layanan',
        'facebook',
        'instagram',
        'youtube',
        'tiktok',
        'status',
    ];
}
