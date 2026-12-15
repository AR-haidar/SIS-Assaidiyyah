<?php

return [
    'transfer' => [
        'bank' => env('SISWA_TRANSFER_NAMA_BANK'),
        'nomor' => env('SISWA_TRANSFER_NOMOR_REKENING'),
        'pemilik' => env('SISWA_TRANSFER_NAMA_PEMILIK'),
    ],
    'qris' => [
        'penerima' => env('SISWA_QRIS_NAMA_PENERIMA'),
        'gambar' => env('SISWA_QRIS_GAMBAR'),
    ],
];
