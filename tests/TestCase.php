<?php

namespace Bytecrunch\AuthSuite\Tests;

use Bytecrunch\AuthSuite\AuthSuiteServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider;
use Spatie\Activitylog\ActivitylogServiceProvider;
use Spatie\Permission\PermissionServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            BladeCaptureDirectiveServiceProvider::class,
            SupportServiceProvider::class,
            ActionsServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            NotificationsServiceProvider::class,
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            FilamentServiceProvider::class,
            PermissionServiceProvider::class,
            ActivitylogServiceProvider::class,
            AuthSuiteServiceProvider::class,
            TestPanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('auth-suite.user_model', User::class);
        $app['config']->set('auth.providers.users.model', User::class);
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadLaravelMigrations();

        // Spatie ships its migrations as .stub files meant for vendor:publish
        // (they get a runtime timestamp), so publish them into the Testbench
        // skeleton app before loading the directory.
        $this->artisan('vendor:publish', ['--tag' => 'permission-migrations', '--force' => true])->run();
        $this->artisan('vendor:publish', ['--tag' => 'activitylog-migrations', '--force' => true])->run();

        $this->loadMigrationsFrom(database_path('migrations'));
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
