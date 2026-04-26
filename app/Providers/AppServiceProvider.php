<?php

namespace App\Providers;

use App\Services\WishlistService;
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
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $wishlistService = app(WishlistService::class);
                $view->with('wishlistIds', $wishlistService->getWishlistIds(Auth::user()));
            } else {
                $view->with('wishlistIds', []);
            }
        });
    }
}
