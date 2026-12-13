<?php

require dirname(__DIR__, 2).'/vendor/autoload.php';

use App\Enums\JenisKelamin;
use App\Models\Siswa;

$root = dirname(__DIR__, 2);
$source = file_get_contents($root.'/resources/views/wali-kelas/data-siswa.blade.php');
$students = collect([
    new Siswa(['jenis_kelamin' => 'L']),
    new Siswa(['jenis_kelamin' => 'P']),
    new Siswa(['jenis_kelamin' => null]),
]);
preg_match_all('/->filter\((fn\(\$s\) => [^\r\n]+)\)/', $source, $matches);
if (count($matches[1]) !== 2) {
    throw new RuntimeException('Expected two gender counters.');
}
foreach ($matches[1] as $expression) {
    $filter = eval('return '.$expression.';');
    if ($students->filter($filter)->count() !== 1) {
        throw new RuntimeException('Gender counter must count its enum case only.');
    }
}
$labels = $students->map(fn ($student) => $student->jenis_kelamin?->label() ?? '—')->all();
if ($labels !== [JenisKelamin::L->label(), JenisKelamin::P->label(), '—']) {
    throw new RuntimeException('Unexpected gender labels.');
}
$dashboard = file_get_contents($root.'/resources/views/wali-kelas/dashboard.blade.php');
if (! str_contains($dashboard, '$siswa->jenis_kelamin?->label()')) {
    throw new RuntimeException('Dashboard must render the gender label.');
}
echo "Wali gender checks passed without database access.\n";
