<?php

$root = dirname(__DIR__, 2);
$contracts = [
    '/resources/views/siswa/tagihan-spp.blade.php' => ['name="_error_bag"', '$errors->getBag($bag)', 'name="bukti_berkas" required', 'data-file-max-bytes="52428800"', 'data-inline-validation data-submit-busy', '$rowErrors->first('],
    '/resources/views/keuangan/tambah-tagihan.blade.php' => ['data-inline-validation data-submit-busy', 'data-bulanan=', 'tagihan-siswa-error', 'tagihan-periode-error'],
    '/resources/js/inline-validation.js' => ['periode.required =', 'siswa.setCustomValidity(', "window.addEventListener('pageshow'", '!event.defaultPrevented && !busyForms.has(form)', 'konfirmasi-simpan-buku', 'konfirmasi-edit-buku'],
    '/routes/modules/keuangan/keuangan.php' => ["[TagihanController::class, 'create']", "[PembayaranController::class, 'verifikasi']"],
];
foreach ($contracts as $path => $needles) {
    $source = file_get_contents($root.$path);
    foreach ($needles as $needle) {
        if (! str_contains($source, $needle)) {
            throw new RuntimeException('Missing contract in '.$path.': '.$needle);
        }
    }
}
if (str_contains(file_get_contents($root.'/routes/modules/keuangan/halaman.php'), "Route::view('/tagihan/tambah'")) {
    throw new RuntimeException('Bill creation must use controller data, not an empty static view.');
}
echo "Finance form contracts passed.\n";
