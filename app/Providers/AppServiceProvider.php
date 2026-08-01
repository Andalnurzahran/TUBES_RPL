<?php

namespace App\Providers;

use App\Models\Keranjang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
        // Bagikan $cartCount ke semua view kasir (layout + halaman),
        // supaya badge jumlah item keranjang selalu tersedia dan akurat,
        // tidak peduli urutan render @extends/@section.
        View::composer(['layouts.kasir', 'kasir.*'], function ($view) {
            $count = Auth::guard('kasir')->check()
                ? Keranjang::where('id_kasir', Auth::guard('kasir')->id())->count()
                : 0;

            $view->with('cartCount', $count);
        });
    }
}
