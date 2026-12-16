<?php

namespace App\Services\Keuangan;

use App\Enums\StatusVerifikasi;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Support\Collection;

class LaporanPembayaran
{
    /** @var array<string, string> */
    public const STATUS = [
        'belum_dibayar' => 'Belum Dibayar',
        'menunggu' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
    ];

    /**
     * @param  array{tahun_ajaran_id?: int|string|null, jenis?: int|string|null, status?: string|null}  $filter
     * @return array{tahunAjaran: ?TahunAjaran, baris: Collection<int, array<string, mixed>>}
     */
    public function susun(array $filter): array
    {
        $tahun = (! empty($filter['tahun_ajaran_id']) ? TahunAjaran::query()->find((int) $filter['tahun_ajaran_id']) : null)
            ?? TahunAjaran::query()->where('aktif', true)->first()
            ?? TahunAjaran::query()->orderByDesc('kode')->first();

        if (! $tahun) {
            return ['tahunAjaran' => null, 'baris' => collect()];
        }

        $tagihan = Tagihan::query()
            ->where('tahun_ajaran_id', $tahun->getKey())
            ->when(! empty($filter['jenis']), fn ($q) => $q->where('jenis_tagihan_id', (int) $filter['jenis']))
            ->when(! empty($filter['rombel_id']), function ($q) use ($filter, $tahun): void {
                $q->whereHas('siswa.rombel', fn ($sub) => $sub
                    ->whereKey((int) $filter['rombel_id'])
                    ->where('rombel.tahun_ajaran_id', $tahun->getKey()));
            })
            ->with([
                'siswa.rombel' => fn ($q) => $q->where('rombel.tahun_ajaran_id', $tahun->getKey()),
                'jenisTagihan',
                'pembayaran.metodePembayaran',
                'pembayaran.verifikator',
            ])
            ->orderBy('jatuh_tempo')
            ->orderBy('id')
            ->get();

        $status = $filter['status'] ?? '';

        $baris = $tagihan
            ->map(function (Tagihan $t): array {
                // Pembayaran yang berlaku (menunggu atau disetujui); yang ditolak dianggap belum dibayar.
                $aktif = $t->pembayaran->first(fn ($p) => in_array(
                    $p->status_verifikasi,
                    [StatusVerifikasi::Disetujui, StatusVerifikasi::Menunggu],
                    true,
                ));

                $kunci = match (true) {
                    $aktif === null => 'belum_dibayar',
                    $aktif->status_verifikasi === StatusVerifikasi::Disetujui => 'lunas',
                    default => 'menunggu',
                };

                return [
                    'status_kunci' => $kunci,
                    'nama' => $t->siswa?->nama_lengkap ?? '-',
                    'nisn' => $t->siswa?->nisn ?? '-',
                    'kelas' => $t->siswa?->rombel->first()?->nama ?? '-',
                    'jenis' => $t->jenisTagihan?->namaTampil() ?? '-',
                    'periode' => $t->periode_bulan?->locale('id')->translatedFormat('F Y') ?? '-',
                    'nominal' => (float) $t->nominal,
                    'jatuh_tempo' => $t->jatuh_tempo?->format('d/m/Y') ?? '-',
                    'status' => self::STATUS[$kunci],
                    'tanggal_bayar' => $aktif?->tanggal_pembayaran?->format('d/m/Y') ?? '-',
                    'metode' => $aktif?->metodePembayaran?->label ?? '-',
                    'diverifikasi_oleh' => $aktif?->verifikator?->nama_lengkap ?? $aktif?->verifikator?->username ?? '-',
                ];
            })
            ->when(isset(self::STATUS[$status]), fn (Collection $c) => $c->where('status_kunci', $status))
            ->values();

        return ['tahunAjaran' => $tahun, 'baris' => $baris];
    }
}
