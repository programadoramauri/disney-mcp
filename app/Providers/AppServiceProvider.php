<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Mcp\DisneyApiService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DisneyApiService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
