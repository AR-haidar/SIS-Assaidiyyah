<?php

namespace App\Services;

use App\Models\Berkas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class BerkasPustakaService
{
    public function bersihkan(?int $id): bool
    {
        if (!$id) {
            return false;
        }

        try {
            return DB::transaction(function () use ($id): bool {
                $berkas = Berkas::query()
                    ->lockForUpdate()
                    ->find($id);

                if (!$berkas) {
                    return false;
                }

                if (!Str::startsWith($berkas->path, [
                    'perpustakaan/sampul/',
                    'perpustakaan/naskah/',
                ])) {
                    return false;
                }

                foreach (Schema::getTableListing() as $tabel) {
                    foreach (Schema::getForeignKeys($tabel) as $fk) {
                        if (Str::afterLast($fk['foreign_table'], '.') !== 'berkas') {
                            continue;
                        }

                        if ($fk['foreign_columns'] !== ['id']
                            || count($fk['columns']) !== 1) {
                            return false;
                        }

                        if (DB::table($tabel)
                            ->where($fk['columns'][0], $id)
                            ->exists()) {
                            return false;
                        }
                    }
                }

                $disk = Storage::disk(
                    $berkas->diskPenyimpanan()
                );

                if ($disk->exists($berkas->path)
                    && !$disk->delete($berkas->path)) {
                    return false;
                }

                return (bool) $berkas->delete();
            });
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}