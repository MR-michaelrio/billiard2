<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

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
        // Bagikan nama website ke semua view (dipakai di title & brand sidebar).
        // Dibungkus try/catch + cek tabel agar aman saat migrate/DB belum siap.
        try {
            $siteName = Schema::hasTable('settings')
                ? Setting::get('app_name', 'Billiard')
                : 'Billiard';
        } catch (\Throwable $e) {
            $siteName = 'Billiard';
        }

        View::share('siteName', $siteName);
    }
}
