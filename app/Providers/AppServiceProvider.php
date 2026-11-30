<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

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
        // <x-sidebar-link> = components/ui/sidebar-link.blade.php
        // (komponen di folder ui tetap bisa dipakai sebagai <x-ui.button>, dst.)
        Blade::anonymousComponentPath(resource_path('views/components/ui'));
    }
}
