<?php

namespace Bytecrunch\AuthSuite\Tests\Unit;

use Bytecrunch\AuthSuite\Tests\TestCase;
use Bytecrunch\AuthSuite\Tests\User;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;

class HasAuthSuiteTraitTest extends TestCase
{
    public function test_it_grants_and_checks_roles(): void
    {
        Role::findOrCreate('editor', 'web');

        $user = User::create([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => bcrypt('secret'),
        ]);

        $user->assignRole('editor');

        $this->assertTrue($user->fresh()->hasRole('editor'));
    }

    public function test_it_logs_activity_on_dirty_updates(): void
    {
        $user = User::create([
            'name' => 'Grace Hopper',
            'email' => 'grace@example.com',
            'password' => bcrypt('secret'),
        ]);

        $user->update(['name' => 'Grace Brewster Hopper']);

        $this->assertSame(
            1,
            Activity::query()->where('subject_id', $user->id)->where('event', 'updated')->count()
        );
    }

    public function test_it_allows_panel_access(): void
    {
        $user = User::create([
            'name' => 'Margaret Hamilton',
            'email' => 'margaret@example.com',
            'password' => bcrypt('secret'),
        ]);

        $this->assertTrue($user->canAccessPanel(new \Filament\Panel()));
    }
}
