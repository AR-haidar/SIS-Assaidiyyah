<?php

use Illuminate\Support\Facades\Route;

foreach (glob(__DIR__.'/modules/humas/*.php') ?: [] as $berkas) {
    require $berkas;
}
