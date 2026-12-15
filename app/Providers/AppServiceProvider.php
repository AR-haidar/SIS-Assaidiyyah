<?php

namespace App\Providers;

use App\Models\TahunAjaran;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(
            [
                'guru.partials.topbar',
                'kepala-sekolah.partials.topbar',
                'operator.partials.topbar',
                'wali-kelas.*',
            ],
            function (BladeView $view): void {
                $kodeTahunAjaran = request()->attributes->get('tahun_ajaran_aktif_kode');

                if (! is_string($kodeTahunAjaran) || $kodeTahunAjaran === '') {
                    try {
                        $kodeTahunAjaran = TahunAjaran::aktif()->value('kode')
                            ?? TahunAjaran::query()->orderByDesc('id')->value('kode')
                            ?? '2026/2027';
                    } catch (\Throwable) {
                        $kodeTahunAjaran = '2026/2027';
                    }

                    request()->attributes->set('tahun_ajaran_aktif_kode', $kodeTahunAjaran);
                }

                $view->with('tahunAjaranAktif', $kodeTahunAjaran);
            }
        );
    }
}
