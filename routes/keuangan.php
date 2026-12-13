<?php

foreach (glob(__DIR__.'/modules/keuangan/*.php') as $berkas) {
    require $berkas;
}
