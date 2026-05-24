<?php

namespace Tests\Feature;

use App\Models\Mess;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Run the database seeder to populate roles and permissions
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_manager_can_register_and_create_mess(): void
    {
        $response = $this->post('/register', [
            'name' => 'Manager User',
            'email' => 'manager@test.com',
            'phone' => '01711223344',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_slug' => 'manager',
            'mess_name' => 'My Dream Mess',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        // Verify user exists with correct role
        $user = User::where('email', 'manager@test.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('manager'));

        // Verify mess was created
        $this->assertNotNull($user->mess_id);
        $mess = Mess::find($user->mess_id);
        $this->assertEquals('My Dream Mess', $mess->name);

        // Verify member record was created
        $this->assertDatabaseHas('members', [
            'user_id' => $user->id,
            'mess_id' => $mess->id,
            'name' => 'Manager User',
        ]);
    }

    public function test_member_can_register_and_join_existing_mess(): void
    {
        // First create a mess
        $mess = Mess::create(['name' => 'Existing Student Mess']);

        $response = $this->post('/register', [
            'name' => 'Member User',
            'email' => 'member@test.com',
            'phone' => '01799887766',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_slug' => 'member',
            'mess_id' => $mess->id,
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        // Verify user and role
        $user = User::where('email', 'member@test.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('member'));
        $this->assertEquals($mess->id, $user->mess_id);

        // Verify member record
        $this->assertDatabaseHas('members', [
            'user_id' => $user->id,
            'mess_id' => $mess->id,
            'name' => 'Member User',
        ]);
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        // Register a user
        $role = Role::where('slug', 'manager')->first();
        $user = User::create([
            'name' => 'Test User',
            'email' => 'login@test.com',
            'phone' => '01511223344',
            'password' => bcrypt('secret123'),
            'role_id' => $role->id,
            'status' => 'active',
        ]);

        $response = $this->post('/login', [
            'email' => 'login@test.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_incorrect_password(): void
    {
        // Register a user
        $role = Role::where('slug', 'manager')->first();
        User::create([
            'name' => 'Test User',
            'email' => 'login@test.com',
            'phone' => '01511223344',
            'password' => bcrypt('secret123'),
            'role_id' => $role->id,
            'status' => 'active',
        ]);

        $response = $this->post('/login', [
            'email' => 'login@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
