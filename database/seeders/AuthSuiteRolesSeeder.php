<?php

namespace Bytecrunch\AuthSuite\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AuthSuiteRolesSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = config('auth-suite.super_admin_role', 'super_admin');

        Role::findOrCreate($superAdminRole, 'web');

        foreach (['view_users', 'create_users', 'update_users', 'delete_users', 'view_activity_log'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
    }
}
