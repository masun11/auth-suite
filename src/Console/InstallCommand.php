<?php

namespace Bytecrunch\AuthSuite\Console;

use Bytecrunch\AuthSuite\Database\Seeders\AuthSuiteRolesSeeder;
use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'auth-suite:install {--fresh : Drop all tables and re-migrate before seeding}';

    protected $description = 'Publish and migrate Spatie Permission/Activitylog tables, publish auth-suite config/migrations, and seed the default super_admin role.';

    public function handle(): int
    {
        $this->components->info('Installing bytecrunch/auth-suite...');

        $this->call('vendor:publish', ['--tag' => 'auth-suite-config', '--force' => true]);
        $this->call('vendor:publish', ['--tag' => 'auth-suite-seeder', '--force' => true]);
        $this->call('vendor:publish', ['--tag' => 'permission-migrations']);
        $this->call('vendor:publish', ['--tag' => 'activitylog-migrations']);
        $this->call('vendor:publish', ['--tag' => 'auth-suite-migrations']);

        if ($this->option('fresh')) {
            $this->call('migrate:fresh');
        } else {
            $this->call('migrate');
        }

        $this->call('db:seed', ['--class' => AuthSuiteRolesSeeder::class]);

        $this->components->info('bytecrunch/auth-suite installed. Add Bytecrunch\AuthSuite\Concerns\HasAuthSuite to your User model and register Bytecrunch\AuthSuite\AuthSuitePlugin::make() on your Filament panel.');

        return self::SUCCESS;
    }
}
