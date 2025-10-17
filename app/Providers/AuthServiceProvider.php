<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define gates for role-based access control
        Gate::define('is-admin', function ($user) {
            return $user->user_type === 'admin';
        });

        Gate::define('is-vendor', function ($user) {
            return $user->user_type === 'vendor';
        });

        Gate::define('is-customer', function ($user) {
            return $user->user_type === 'customer';
        });
    }
}
