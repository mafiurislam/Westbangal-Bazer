<?php

namespace App\Providers;

use App\Models\User;
use App\Services\MainBazarSyncService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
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
        Paginator::defaultView('vendor.pagination.custom');
        Paginator::defaultSimpleView('vendor.pagination.simple-custom');

        if ($this->app->runningInConsole() || $this->app->runningUnitTests()) {
            return;
        }

        // First-boot auto-migration & seed on shared hosting Git deploys (runs only once)
        $marker = storage_path('framework/.wb_initialized');
        if (! file_exists($marker)) {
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

        // Ensure pending migrations (e.g. username column) and admin123 credentials are synced on live Git pulls
        $authMarker = storage_path('framework/.wb_auth_v2');
        if (! file_exists($authMarker)) {
            try {
                if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'username')) {
                    Artisan::call('migrate', ['--force' => true]);
                }

                if (Schema::hasTable('users') && Schema::hasColumn('users', 'username')) {
                    User::query()->updateOrCreate(
                        ['email' => 'admin@westbengalbazar.local'],
                        [
                            'name' => 'West Bengal Bazar Admin',
                            'username' => 'admin123',
                            'password' => Hash::make('admin123'),
                            'email_verified_at' => now(),
                        ]
                    );
                    @file_put_contents($authMarker, date('c'));
                }
            } catch (Throwable) {
                // Skip silently if DB is temporarily unavailable
            }
        }

        $nightMarker = storage_path('framework/.wb_night_only_v2');
        if (! file_exists($nightMarker)) {
            try {
                Artisan::call('migrate', ['--force' => true]);
                @file_put_contents($nightMarker, date('c'));
            } catch (Throwable) {
                // Skip silently if DB is temporarily unavailable
            }
        }

        $mbSyncMarker = storage_path('framework/.wb_main_bazar_sync_v3');
        if (! file_exists($mbSyncMarker)) {
            try {
                app(MainBazarSyncService::class)->sync(true);
                app(MainBazarSyncService::class)->syncTipsHistory();
                @file_put_contents($mbSyncMarker, date('c'));
            } catch (Throwable) {
                // Skip silently if upstream is temporarily unavailable
            }
        }
    }
}
