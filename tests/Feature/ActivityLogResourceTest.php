<?php

namespace Bytecrunch\AuthSuite\Tests\Feature;

use Bytecrunch\AuthSuite\Filament\Resources\ActivityResource;
use Bytecrunch\AuthSuite\Filament\Resources\ActivityResource\Pages\ListActivities;
use Bytecrunch\AuthSuite\Tests\TestCase;
use Bytecrunch\AuthSuite\Tests\User;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

class ActivityLogResourceTest extends TestCase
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

    public function test_editing_a_user_creates_an_activity_log_entry(): void
    {
        $user = User::create(['name' => 'Jane Doe', 'email' => 'jane@example.com', 'password' => bcrypt('secret')]);

        $user->update(['name' => 'Jane Smith']);

        $this->assertDatabaseHas('activity_log', [
            'subject_id' => $user->id,
            'event' => 'updated',
        ]);

        Livewire::test(ListActivities::class)
            ->assertCanSeeTableRecords(Activity::all());
    }

    public function test_the_activity_resource_is_read_only(): void
    {
        $this->assertFalse(ActivityResource::canCreate());
        $this->assertFalse(ActivityResource::canEdit(new Activity()));
        $this->assertFalse(ActivityResource::canDelete(new Activity()));
    }
}
