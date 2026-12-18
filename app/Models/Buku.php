<?php

namespace App\Models;

use App\Enums\StatusPublikasiBuku;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Buku extends Model
{
    use SoftDeletes;

    public const MAKS_SAMPUL_MB = 5;

    public const MAKS_NASKAH_MB = 50;

    public const MAKS_JUDUL_KARAKTER = 250;

    public const MAKS_NAMA_KARAKTER = 150;

    public const MAKS_SINOPSIS_KARAKTER = 1000;

    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diubah_pada';

    public const DELETED_AT = 'dihapus_pada';

    protected $table = 'buku';

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'sinopsis',
        'sampul_berkas_id',
        'naskah_berkas_id',
        'status_publikasi',
        'dibuat_oleh',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'status_publikasi' => StatusPublikasiBuku::class,
    ];

    public function sampul(): BelongsTo
    {
        return $this->belongsTo(Berkas::class, 'sampul_berkas_id');
    }

    public function naskah(): BelongsTo
    {
        return $this->belongsTo(Berkas::class, 'naskah_berkas_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'dibuat_oleh');
    }

    public function kategori(): BelongsToMany
    {
        return $this->belongsToMany(KategoriBuku::class, 'buku_kategori', 'buku_id', 'kategori_buku_id')
            ->withTimestamps('dibuat_pada', 'diubah_pada');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_publikasi', StatusPublikasiBuku::Aktif);
    }

    public function scopeUntukKatalog(Builder $query): Builder
    {
        return $query->aktif()
            ->whereHas('naskah', fn (Builder $naskah) => $naskah->whereIn('mime', ['application/pdf', 'application/epub+zip']));
    }

    public static function untukPratinjau(): ?self
    {
        return static::query()
            ->untukKatalog()
            ->with('sampul')
            ->whereNotNull('sampul_berkas_id')
            ->whereHas('sampul', fn (Builder $sampul) => $sampul->whereIn('mime', ['image/jpeg', 'image/png', 'image/webp']))
            ->latest(self::CREATED_AT)
            ->orderByDesc('id')
            ->get()
            ->first(fn (self $buku) => (bool) $buku->sampul?->tersediaDiPenyimpanan());
    }
}
