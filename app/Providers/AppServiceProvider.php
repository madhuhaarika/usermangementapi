<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;


use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
    
         // Only admin can access
    Gate::define('admin-only', function ($user) {
        return $user->role === 'admin';
    });

    // Admin & Manager allowed
    Gate::define('manager-or-admin', function ($user) {
        return in_array($user->role, ['admin', 'manager']);
    });
     Gate::define('view-own-profile', function ($user, $profileUserId) {
        return $user->id === $profileUserId;
    });
    }

}
