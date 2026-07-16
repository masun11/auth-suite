<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default super-admin role
    |--------------------------------------------------------------------------
    |
    | The role name granted blanket access via a Gate::before hook, and the
    | role created by the `auth-suite:install` command and the bundled seeder.
    |
    */
    'super_admin_role' => env('AUTH_SUITE_SUPER_ADMIN_ROLE', 'super_admin'),

    /*
    |--------------------------------------------------------------------------
    | Navigation group
    |--------------------------------------------------------------------------
    |
    | Filament navigation group used by the resources this package registers
    | (Users, Activity Log). Roles/Permissions are grouped by Filament Shield.
    |
    */
    'navigation_group' => 'Administration',

    /*
    |--------------------------------------------------------------------------
    | Activity log resource
    |--------------------------------------------------------------------------
    |
    | Controls whether the read-only Activity Log resource is registered by
    | AuthSuitePlugin, and how many days of history are kept when pruning
    | (used by the `activitylog:clean` command shipped with Spatie's package).
    |
    */
    'activity_log' => [
        'enabled' => true,
        'retention_days' => 365,
    ],

    /*
    |--------------------------------------------------------------------------
    | User resource
    |--------------------------------------------------------------------------
    |
    | The Eloquent model managed by the bundled UserResource. Point this at
    | your host app's User model.
    |
    */
    'user_model' => env('AUTH_SUITE_USER_MODEL', \App\Models\User::class),

];
