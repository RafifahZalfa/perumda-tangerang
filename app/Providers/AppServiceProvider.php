<?php

namespace App\Providers;
use App\Http\Composers\HeaderComposer;
use Illuminate\Support\Facades\View;
use App\Models\Pasar;
use Illuminate\Support\ServiceProvider;
use App\Models\Pesan;
use App\Models\Shipment;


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
    // Inject data pasar ke header
    View::composer('includes.header', function ($view) {
        $view->with('pasars', Pasar::all());
    });

    // Inject cart count ke semua view
    View::composer('*', function ($view) {
        $cart = session()->get('cart', []);
        $cartCount = count($cart);
        $view->with('cartCount', $cartCount);
    });

    // Inject unread message count ke semua view
    View::composer('*', function ($view) {
        $unreadMessagesCount = Pesan::where('is_read', 0)->count();
        $view->with('unreadMessagesCount', $unreadMessagesCount);
    });
    
     View::composer('*', function ($view) {
    $jumlahPengirimanBaru = \App\Models\Shipment::whereIn('status', [
        'belum bayar', 'menunggu konfirmasi', 'belum dikirim'
    ])->count();

    $view->with('jumlahPengirimanBaru', $jumlahPengirimanBaru);
});

}

}

