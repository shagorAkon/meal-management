<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Mess;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private Mess $mess;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic roles and permissions
        $this->seed(DatabaseSeeder::class);

        $this->mess = Mess::create(['name' => 'Super Admin Test Mess']);

        $role = Role::where('slug', 'super_admin')->first();
        $this->superAdmin = User::create([
            'name' => 'Super Admin User',
            'email' => 'superadmin@test.com',
            'phone' => '01700000000',
            'password' => bcrypt('password123'),
            'role_id' => $role->id,
            'mess_id' => $this->mess->id,
            'status' => 'active',
        ]);
    }

    public function test_super_admin_has_any_role_and_permission(): void
    {
        // Assert role Slug checks bypass
        $this->assertTrue($this->superAdmin->hasRole('super_admin'));
        $this->assertTrue($this->superAdmin->hasRole('manager'));
        $this->assertTrue($this->superAdmin->hasRole('assistant_manager'));
        $this->assertTrue($this->superAdmin->hasRole('member'));

        // Assert permissions bypass
        $this->assertTrue($this->superAdmin->hasPermission('manage_messes'));
        $this->assertTrue($this->superAdmin->hasPermission('manage_meals'));
        $this->assertTrue($this->superAdmin->hasPermission('manage_expenses'));
        $this->assertTrue($this->superAdmin->hasPermission('view_reports'));
        $this->assertTrue($this->superAdmin->hasPermission('manage_notices'));
        $this->assertTrue($this->superAdmin->hasPermission('manage_complaints'));
        $this->assertTrue($this->superAdmin->hasPermission('manage_inventory'));
        $this->assertTrue($this->superAdmin->hasPermission('non_existent_permission_slug'));
    }

    public function test_super_admin_can_access_manager_restricted_routes(): void
    {
        $this->actingAs($this->superAdmin);

        // Access Dashboard
        $response = $this->get('/dashboard');
        $response->assertStatus(200);

        // Access Mess Settings
        $response = $this->get('/mess/settings');
        $response->assertStatus(200);

        // Access Room Configuration
        $response = $this->get('/rooms');
        $response->assertStatus(200);

        // Access Meal Management
        $response = $this->get('/meals');
        $response->assertStatus(200);

        // Access Expense Management
        $response = $this->get('/expenses');
        $response->assertStatus(200);

        // Access Payment Management
        $response = $this->get('/payments');
        $response->assertStatus(200);

        // Access Accounting Management
        $response = $this->get('/accounting');
        $response->assertStatus(200);

        // Access Notices Management
        $response = $this->get('/notices');
        $response->assertStatus(200);

        // Access Complaints Management
        $response = $this->get('/complaints');
        $response->assertStatus(200);

        // Access Pantry Inventory Management
        $response = $this->get('/inventory');
        $response->assertStatus(200);
    }
}
