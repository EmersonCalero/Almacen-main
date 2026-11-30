<?php

namespace App\Providers;

use App\Models\User;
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
        Gate::define('es-admin', function (User $user) {
            return $user->rol === 'admin';
        });
        Gate::define('registrar-movimiento', function (User $user) {
            return in_array($user->rol, ['admin', 'almacenero']);
        });
    }
}
