<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Berkas extends Model
{
    use SoftDeletes;

    public const CREATED_AT = 'diunggah_pada';

    public const UPDATED_AT = 'diubah_pada';

    public const DELETED_AT = 'dihapus_pada';

    protected $table = 'berkas';

    protected $fillable = [
        'nama_asli',
        'path',
        'disk',
        'mime',
        'ukuran_byte',
        'diunggah_oleh',
    ];

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diunggah_oleh');
    }

    public function diskPenyimpanan(): string
    {
        if (is_string($this->disk) && $this->disk !== '') {
            return $this->disk;
        }

        if ($this->path !== '' && Storage::disk('public')->exists($this->path)) {
            return 'public';
        }

        return 'local';
    }

    public function tersediaDiPenyimpanan(): bool
    {
        if (! is_string($this->path) || $this->path === '') {
            return false;
        }

        return Storage::disk($this->diskPenyimpanan())->exists($this->path);
    }

    public function urlPublik(): ?string
    {
        if (! $this->tersediaDiPenyimpanan()) {
            return null;
        }

        if ($this->diskPenyimpanan() === 'public') {
            return '/storage/'.ltrim($this->path, '/');
        }

        return null;
    }
}
