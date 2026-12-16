<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Referensi extends Model
{
    use SoftDeletes;

    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diubah_pada';

    public const DELETED_AT = 'dihapus_pada';

    public const METODE_PEMBAYARAN_SISWA = ['transfer_bank', 'qris'];

    protected $table = 'referensi';

    protected $fillable = [
        'kelompok',
        'kode',
        'label',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function scopeKelompok(Builder $query, string $kelompok): Builder
    {
        return $query->where('kelompok', $kelompok)->where('aktif', true)->orderBy('urutan');
    }

    /**
     * Pastikan referensi metode pembayaran QRIS tersedia dan aktif
     * (menangani database lama yang di-seed sebelum kode 'qris' ditambahkan).
     */
    public static function pastikanMetodeQris(): self
    {
        $referensi = self::withTrashed()->firstOrNew([
            'kelompok' => 'metode_pembayaran',
            'kode' => 'qris',
        ]);

        if (! $referensi->exists || ! $referensi->aktif || $referensi->trashed()) {
            $referensi->label = $referensi->label ?: 'QRIS';
            $referensi->urutan = $referensi->urutan ?: 4;
            $referensi->aktif = true;
            $referensi->dihapus_pada = null;
            $referensi->save();
        }

        return $referensi;
    }

    /**
     * @return Attribute<string, never>
     */
    protected function nama(): Attribute
    {
        return Attribute::make(
            get: fn (): string => (string) $this->label,
        );
    }
}
