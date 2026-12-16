<?php

use Illuminate\Support\Facades\Route;

foreach (glob(__DIR__.'/modules/wali_kelas/*.php') as $berkas) {
    require $berkas;
}
