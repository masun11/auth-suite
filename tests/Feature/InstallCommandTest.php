<?php

namespace Bytecrunch\AuthSuite\Tests\Feature;

use Bytecrunch\AuthSuite\Database\Seeders\AuthSuiteRolesSeeder;
use Bytecrunch\AuthSuite\Tests\TestCase;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class InstallCommandTest extends TestCase
{
    public function test_it_is_registered_as_an_artisan_command(): void
    {
        $this->assertArrayHasKey('auth-suite:install', Artisan::all());
    }

    public function test_the_seeder_creates_the_super_admin_role_and_default_permissions(): void
    {
        $this->seed(AuthSuiteRolesSeeder::class);

        $this->assertTrue(Role::where('name', config('auth-suite.super_admin_role'))->exists());

        foreach (['view_users', 'create_users', 'update_users', 'delete_users', 'view_activity_log'] as $permission) {
            $this->assertTrue(Permission::where('name', $permission)->exists());
        }
    }
}
