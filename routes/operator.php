<?php

use Illuminate\Support\Facades\Route;

foreach (glob(__DIR__.'/modules/operator/*.php') as $berkas) {
    require $berkas;
}
