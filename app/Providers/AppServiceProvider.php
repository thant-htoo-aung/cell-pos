<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View as FacadesView;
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
        FacadesView::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user(); // Get the authenticated user

                $view->with([
                    'auth_user' => $user, // Pass the user data
                ]);
            }
        });
    }
}
