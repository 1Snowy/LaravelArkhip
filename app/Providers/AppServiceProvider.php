<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Candidate;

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
        Paginator::defaultView('pagination::default');

        Gate::define('destroy-candidate', function (User $user, Candidate $candidate) {
            return $user->is_admin OR $candidate->campaign_id == 1;
        });

        Gate::define('store-candidate', function (User $user) {
            return $user->is_admin;
        });
    }
}
