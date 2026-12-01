<?php

namespace App\Providers;

use App\Models\Meta;
use App\Models\Presupueto;
use App\Policies\MetaPolicy;
use App\Policies\PresupuestoPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Presupueto::class, PresupuestoPolicy::class);
        Gate::policy(Meta::class, MetaPolicy::class);
    }
}
