<?php

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Keuangan\RekapPembayaranKepalaController;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

DB::beginTransaction();
if (DB::getDriverName() === 'pgsql') {
    DB::statement('SET TRANSACTION READ ONLY');
} elseif (DB::getDriverName() === 'sqlite') {
    DB::statement('PRAGMA query_only = ON');
} else {
    throw new RuntimeException('Read-only check supports PostgreSQL or SQLite only.');
}

$controller = $app->make(RekapPembayaranKepalaController::class);
$default = $controller->index(Request::create('/'))->getData();
$queries = [[], ['status' => 'lunas'], ['status' => 'belum_lunas'], [
    'tahun_ajaran_id' => -1, 'rombel_id' => -1, 'status' => 'invalid',
]];
foreach ($default['daftarRombel'] as $rombel) {
    $queries[] = ['rombel_id' => $rombel->getKey()];
}
foreach ($queries as $query) {
    $data = $controller->index(Request::create('/', 'GET', $query))->getData();
    $status = $data['filter']['status'];
    if ($data['filter']['tahun_ajaran_id'] !== $data['tahunAjaran']?->getKey()
        || (isset($query['rombel_id']) && $query['rombel_id'] === -1 && $data['filter']['rombel_id'] !== '')
        || ($data['filter']['rombel_id'] !== '' && $data['rincianKelas']->contains(fn ($row) => $row['rombel_id'] !== $data['filter']['rombel_id']))) {
        throw new RuntimeException('Effective filters mismatch.');
    }
    $summary = $data['ringkasan'];
    foreach (['target', 'realisasi'] as $field) {
        $sum = array_sum(array_column($summary['kategori'], $field));
        if (abs($sum - $data['rincianKelas']->sum($field)) > 0.001 || abs($sum - ($summary[$field] ?? 0)) > 0.001) {
            throw new RuntimeException("Filtered $field mismatch: $status");
        }
    }
    foreach ($summary['kategori'] as $name => $card) {
        $ratio = $card['target'] > 0 ? round(100 * $card['realisasi'] / $card['target'], 1) : 0.0;
        if ($summary['per_kategori'][$name] !== $card['target'] || $ratio !== $card['rasio']) {
            throw new RuntimeException("PDF target or progress mismatch: $name");
        }
    }
    $approved = (float) DB::table('siswa_rombel as sr')->join('siswa as s', 's.id', '=', 'sr.siswa_id')
        ->join('tagihan as t', function ($join) use ($data) {
            $join->on('t.siswa_id', '=', 'sr.siswa_id')
                ->where('t.tahun_ajaran_id', $data['tahunAjaran']?->getKey())->whereNull('t.dihapus_pada');
        })->whereIn('sr.rombel_id', $data['rincianKelas']->pluck('rombel_id'))->whereNull('s.dihapus_pada')
        ->whereExists(fn ($query) => $query->select(DB::raw(1))->from('pembayaran as p')
            ->whereColumn('p.tagihan_id', 't.id')->where('p.status_verifikasi', StatusVerifikasi::Disetujui->value)
            ->whereNull('p.dihapus_pada'))
        ->sum('t.nominal');
    if (abs($approved - ($summary['realisasi'] ?? 0)) > 0.001) {
        throw new RuntimeException("Approved realization mismatch: $status");
    }
    printf("%s: %d classes, %d categories, target %.2f, approved %.2f\n", $status ?: 'all', $data['rincianKelas']->count(), count($summary['kategori']), $summary['target'], $summary['realisasi']);
}
