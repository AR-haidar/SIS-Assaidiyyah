<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KontenBeranda extends Model
{
    use SoftDeletes;

    protected $table = 'konten_beranda';

    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diubah_pada';

    public const DELETED_AT = 'dihapus_pada';

    protected $fillable = [
        'badge',
        'headline',
        'intro',
        'banner_berkas_id',
        'status',
    ];

    /**
     * @return BelongsTo<Berkas, $this>
     */
    public function banner(): BelongsTo
    {
        return $this->belongsTo(Berkas::class, 'banner_berkas_id');
    }
}
