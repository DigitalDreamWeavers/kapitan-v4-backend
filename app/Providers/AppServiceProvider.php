<?php

namespace App\Providers;

use App\Models\Folder;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        app()->singleton(
            \App\Contracts\BarangayMailBoxContract::class,
            \App\Services\BarangayMailBox::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        app()->singleton('currentTenant', function () {
            return null; // default, replaced in middleware
        });
    }
}
