<?php

namespace Bytecrunch\AuthSuite\Tests\Feature;

use Bytecrunch\AuthSuite\Filament\Resources\UserResource\Pages\CreateUser;
use Bytecrunch\AuthSuite\Filament\Resources\UserResource\Pages\ListUsers;
use Bytecrunch\AuthSuite\Tests\TestCase;
use Bytecrunch\AuthSuite\Tests\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

class UserResourceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret'),
        ]));
    }

    public function test_it_lists_users(): void
    {
        User::create(['name' => 'Jane Doe', 'email' => 'jane@example.com', 'password' => bcrypt('secret')]);

        Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords(User::all());
    }

    public function test_it_creates_a_user_with_roles(): void
    {
        Role::findOrCreate('editor', 'web');

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'New User',
                'email' => 'new-user@example.com',
                'password' => 'secret-password',
                'roles' => [Role::where('name', 'editor')->first()->id],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('email', 'new-user@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole('editor'));
    }
}
