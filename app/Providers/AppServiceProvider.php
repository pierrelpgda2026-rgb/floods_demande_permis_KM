<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;

use App\Models\InondationDeclaree;
use App\Models\DemandePermis;
use App\Models\Parcelle;
use App\Models\User;
use App\Observers\ParcelleObserver;
use App\Observers\DemandePermisObserver;
use App\Observers\InondationDeclareeObserver;
use App\Policies\ParcellePolicy;
use App\Policies\DemandePermisPolicy;
use App\Policies\InondationDeclareePolicy;
use App\Policies\UserPolicy;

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
        Gate::policy(DemandePermis::class, DemandePermisPolicy::class);
        Gate::policy(InondationDeclaree::class, InondationDeclareePolicy::class);
        Gate::policy(Parcelle::class, ParcellePolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        InondationDeclaree::observe(InondationDeclareeObserver::class);
        DemandePermis::observe(DemandePermisObserver::class);
        Parcelle::observe(ParcelleObserver::class);

        View::composer('components.navbar', function ($view): void {
            $enAttenteDeclarations = 0;
            $enAttenteDemandes = 0;

            if (in_array(auth()->user()?->role, ['agent_instructeur', 'administrateur'], true)) {
                $enAttenteDeclarations = InondationDeclaree::where('statut', 'en_attente')->count();
                $enAttenteDemandes = DemandePermis::where('statut', 'en_attente')->count();
            }

            $view->with(compact('enAttenteDeclarations', 'enAttenteDemandes'));
        });
    }
}
