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
        /*
        |--------------------------------------------------------------------------
        | GATE: SUPER ADMIN
        |--------------------------------------------------------------------------
        */
        Gate::define('super_admin', function (User $user) {
            return $user->hasRole('super_admin');
        });

        /*
        |--------------------------------------------------------------------------
        | GATE: ADMIN (termasuk super admin)
        |--------------------------------------------------------------------------
        */
        Gate::define('admin', function (User $user) {
            return $user->hasAnyRole(['admin', 'super_admin']);
        });

        /*
        |--------------------------------------------------------------------------
        | GATE: CUSTOMER
        |--------------------------------------------------------------------------
        */
        Gate::define('customer', function (User $user) {
            return $user->hasRole('customer');
        });
    }
}