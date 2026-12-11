<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
     *
     * Aplikasi ini memakai Bootstrap 5, jadi tampilan paginasi
     * (method ->links() pada view) ikut memakai markup Bootstrap 5.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
