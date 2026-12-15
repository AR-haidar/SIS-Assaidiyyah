<?php

namespace App\Support;

use App\Models\Pengguna;
use App\Models\Pengumuman;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class PengumumanDashboard
{
    /**
     * @return Collection<int, Pengumuman>
     */
    public static function ambil(
        Pengguna $pengguna,
        ?int $rombelId = null,
        bool $semuaSasaran = false,
        int $limit = 5,
    ): Collection {
        $query = Pengumuman::query()
            ->with(['kategori', 'sasaran.peran', 'sasaran.rombel', 'lampiran'])
            ->terbit();

        if (! $semuaSasaran) {
            $peranIds = $pengguna->peran()->pluck('peran.id')->all();

            $query->where(function (Builder $target) use ($peranIds, $rombelId): void {
                $target->whereDoesntHave('sasaran')
                    ->orWhereHas('sasaran', function (Builder $sasaran) use ($peranIds, $rombelId): void {
                        $sasaran->where('jenis_sasaran', 'publik');

                        if ($peranIds !== []) {
                            $sasaran->orWhere(function (Builder $peran) use ($peranIds): void {
                                $peran->where('jenis_sasaran', 'peran')
                                    ->whereIn('peran_id', $peranIds);
                            });
                        }

                        if ($rombelId !== null) {
                            $sasaran->orWhere(function (Builder $rombel) use ($rombelId): void {
                                $rombel->where('jenis_sasaran', 'rombel')
                                    ->where('rombel_id', $rombelId);
                            });
                        }
                    });
            });
        }

        return $query
            ->orderByDesc('disematkan')
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
