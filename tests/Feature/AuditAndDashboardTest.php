<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Notice;
use App\Models\Role;
use App\Models\Mess;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private Mess $mess;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->mess = Mess::create(['name' => 'Golden Gate Mess']);

        $role = Role::where('slug', 'manager')->first();
        $this->manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@test.com',
            'phone' => '01711223344',
            'password' => bcrypt('password123'),
            'role_id' => $role->id,
            'mess_id' => $this->mess->id,
            'status' => 'active',
        ]);
    }

    public function test_dashboard_renders_live_metrics_and_announcements(): void
    {
        $this->actingAs($this->manager);

        // Post a pinned notice
        Notice::create([
            'mess_id' => $this->mess->id,
            'title' => 'Emergency announcement',
            'content' => 'Please gather immediately.',
            'is_pinned' => true,
            'created_by' => $this->manager->id,
        ]);

        // Post an activity log
        ActivityLog::create([
            'mess_id' => $this->mess->id,
            'user_id' => $this->manager->id,
            'action' => 'member_added',
            'description' => 'Test activity log entry',
        ]);

        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Emergency announcement');
        $response->assertSee('Test activity log entry');
        $response->assertSee('Operations Warning'); // pantry low stock check
    }

    public function test_noticeboard_creation_logs_activity(): void
    {
        $this->actingAs($this->manager);

        $response = $this->post('/notices', [
            'title' => 'Holiday Notice',
            'content' => 'Mess will be closed during Eid holidays.',
            'is_pinned' => '0',
        ]);

        $response->assertRedirect('/notices');

        $this->assertDatabaseHas('activity_logs', [
            'mess_id' => $this->mess->id,
            'action' => 'notice_posted',
            'description' => "Notice 'Holiday Notice' was posted.",
            'user_id' => $this->manager->id,
        ]);
    }
}
