<?php

namespace App\Providers;

use App\Models\Commande;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
            $commandCount = Commande::where('user_id', Auth::id())->where("statut", "en_attente")->count();
        } else {
            $commandCount = 0;
        }

        $view->with('commandCount', $commandCount);
    });
    }
}
