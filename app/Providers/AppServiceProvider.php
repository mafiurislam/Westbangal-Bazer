<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        if ($this->app->runningInConsole() || $this->app->runningUnitTests()) {
            return;
        }

        // First-boot auto-migration & seed on shared hosting Git deploys (runs only once)
        $marker = storage_path('framework/.wb_initialized');
        if (file_exists($marker)) {
            return;
        }

        try {
            if (! Schema::hasTable('markets')) {
                Artisan::call('migrate', ['--force' => true]);
                Artisan::call('db:seed', ['--force' => true]);
            }
            @file_put_contents($marker, date('c'));
        } catch (Throwable) {
            // Skip silently if DB is temporarily unavailable during setup
        }
    }
}
