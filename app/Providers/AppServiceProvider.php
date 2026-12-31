<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\Facture;
use App\Models\Produit;
use App\Observers\ClientObserver;
use App\Observers\FactureObserver;
use App\Observers\ProduitObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Hors production, une requête N+1 provoque une erreur au lieu de passer inaperçue.
        Model::preventLazyLoading(! $this->app->isProduction());

        Paginator::useBootstrapFive();

        Facture::observe(FactureObserver::class);
        Client::observe(ClientObserver::class);
        Produit::observe(ProduitObserver::class);

        View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $user = auth()->user();
                $view->with('notifCount',   $user->unreadNotifications()->count());
                $view->with('recentNotifs', $user->notifications()->latest()->limit(8)->get());
            } else {
                $view->with('notifCount',   0);
                $view->with('recentNotifs', collect());
            }
        });
    }
}
