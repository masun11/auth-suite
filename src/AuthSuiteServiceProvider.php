<?php

namespace Bytecrunch\AuthSuite;

use Bytecrunch\AuthSuite\Console\InstallCommand;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthSuiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/auth-suite.php', 'auth-suite');
    }

    public function boot(): void
    {
        // Not auto-loaded: this migration extends Spatie's activity_log table,
        // so it must run *after* that table is published/migrated. The
        // auth-suite:install command publishes it with a fresh timestamp
        // (via publishesMigrations) so ordering is correct in the host app.
        $this->publishesMigrations([
            __DIR__ . '/../database/migrations/2024_01_01_000000_add_extra_columns_to_activity_log_table.php' => database_path('migrations/2024_01_01_000000_add_extra_columns_to_activity_log_table.php'),
        ], 'auth-suite-migrations');

        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'auth-suite');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'auth-suite');

        Gate::before(function ($user, string $ability) {
            return method_exists($user, 'hasRole') && $user->hasRole(config('auth-suite.super_admin_role', 'super_admin'))
                ? true
                : null;
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
            ]);

            $this->publishes([
                __DIR__ . '/../config/auth-suite.php' => config_path('auth-suite.php'),
            ], 'auth-suite-config');

            $this->publishes([
                __DIR__ . '/../database/seeders/AuthSuiteRolesSeeder.php' => database_path('seeders/AuthSuiteRolesSeeder.php'),
            ], 'auth-suite-seeder');
        }
    }
}
