<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::define('manage-users', fn ($user) => $user->canManageUsers());
        Gate::define('manage-gym', fn ($user) => $user->canManageGym());
        Gate::define('manage-memberships', fn ($user) => $user->canManageMemberships());
        Gate::define('manage-attendance', fn ($user) => $user->canManageAttendance());
    }
}
