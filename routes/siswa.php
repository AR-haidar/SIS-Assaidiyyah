<?php

foreach (glob(__DIR__.'/modules/siswa/*.php') as $berkas) {
    require $berkas;
}
