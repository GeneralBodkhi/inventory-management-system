<?php

namespace App\Providers;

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
        if ($this->app->runningInConsole() === false) {
            $this->app->register(\Rakutentech\LaravelRequestDocs\LaravelRequestDocsServiceProvider::class);
        }
    }
}
