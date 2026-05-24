<?php

namespace Tests\Feature;

use App\Models\Mess;
use App\Models\Room;
use App\Models\Seat;
use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private Mess $mess;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles/permissions
        $this->seed(DatabaseSeeder::class);

        // Create a Mess
        $this->mess = Mess::create(['name' => 'Testing Mess']);

        // Create a Manager user
        $role = Role::where('slug', 'manager')->first();
        $this->manager = User::create([
            'name' => 'Manager Admin',
            'email' => 'manager@test.com',
            'phone' => '01700000000',
            'password' => bcrypt('password123'),
            'role_id' => $role->id,
            'mess_id' => $this->mess->id,
            'status' => 'active',
        ]);
    }

    public function test_manager_can_create_and_delete_rooms(): void
    {
        $this->actingAs($this->manager);

        // Create room
        $response = $this->post('/rooms', [
            'room_no' => 'Room-301',
        ]);

        $response->assertRedirect('/rooms');
        $this->assertDatabaseHas('rooms', [
            'mess_id' => $this->mess->id,
            'room_no' => 'Room-301',
        ]);

        $room = Room::where('room_no', 'Room-301')->first();

        // Delete room
        $response = $this->delete('/rooms/' . $room->id);
        $response->assertRedirect('/rooms');
        
        // Assert soft delete
        $this->assertSoftDeleted('rooms', [
            'id' => $room->id,
        ]);
    }

    public function test_manager_can_create_and_delete_seats(): void
    {
        $this->actingAs($this->manager);

        // First create room
        $room = Room::create([
            'mess_id' => $this->mess->id,
            'room_no' => 'Room-302',
        ]);

        // Create seat
        $response = $this->post('/seats', [
            'room_id' => $room->id,
            'seat_no' => 'Seat-A',
        ]);

        $response->assertRedirect('/rooms');
        $this->assertDatabaseHas('seats', [
            'room_id' => $room->id,
            'seat_no' => 'Seat-A',
            'status' => 'vacant',
        ]);

        $seat = Seat::where('seat_no', 'Seat-A')->first();

        // Delete seat
        $response = $this->delete('/seats/' . $seat->id);
        $response->assertRedirect('/rooms');
        $this->assertSoftDeleted('seats', [
            'id' => $seat->id,
        ]);
    }

    public function test_adding_member_occupies_assigned_seat(): void
    {
        $this->actingAs($this->manager);

        // Setup room and vacant seat
        $room = Room::create([
            'mess_id' => $this->mess->id,
            'room_no' => 'Room-303',
        ]);
        $seat = Seat::create([
            'room_id' => $room->id,
            'seat_no' => 'Seat-B',
            'status' => 'vacant',
        ]);

        // Create member and assign seat
        $response = $this->post('/members', [
            'name' => 'John Doe',
            'phone' => '01888776655',
            'email' => 'john@test.com',
            'seat_id' => $seat->id,
        ]);

        $response->assertRedirect('/members');

        // Check seat status toggled to occupied
        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'occupied',
        ]);

        // Check member was created
        $this->assertDatabaseHas('members', [
            'mess_id' => $this->mess->id,
            'room_id' => $room->id,
            'seat_id' => $seat->id,
            'name' => 'John Doe',
            'status' => 'active',
        ]);
    }

    public function test_updating_member_status_to_inactive_releases_seat(): void
    {
        $this->actingAs($this->manager);

        // Setup room, seat, and active member
        $room = Room::create([
            'mess_id' => $this->mess->id,
            'room_no' => 'Room-304',
        ]);
        $seat = Seat::create([
            'room_id' => $room->id,
            'seat_no' => 'Seat-C',
            'status' => 'occupied',
        ]);
        $member = Member::create([
            'mess_id' => $this->mess->id,
            'room_id' => $room->id,
            'seat_id' => $seat->id,
            'name' => 'Jane Smith',
            'phone' => '01999888777',
            'status' => 'active',
        ]);

        // Update status to inactive (releases seat)
        $response = $this->put('/members/' . $member->id, [
            'name' => 'Jane Smith Updated',
            'phone' => '01999888777',
            'email' => 'jane@test.com',
            'seat_id' => '', // empty seat
            'status' => 'inactive',
        ]);

        $response->assertRedirect('/members');

        // Check seat status is vacant now
        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'vacant',
        ]);

        // Check member is inactive and seat_id / room_id is null
        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'status' => 'inactive',
            'seat_id' => null,
            'room_id' => null,
        ]);
    }

    public function test_deleting_member_releases_seat(): void
    {
        $this->actingAs($this->manager);

        // Setup room, seat, and member
        $room = Room::create([
            'mess_id' => $this->mess->id,
            'room_no' => 'Room-305',
        ]);
        $seat = Seat::create([
            'room_id' => $room->id,
            'seat_no' => 'Seat-D',
            'status' => 'occupied',
        ]);
        $member = Member::create([
            'mess_id' => $this->mess->id,
            'room_id' => $room->id,
            'seat_id' => $seat->id,
            'name' => 'Bob Taylor',
            'phone' => '01666555444',
            'status' => 'active',
        ]);

        // Delete member
        $response = $this->delete('/members/' . $member->id);
        $response->assertRedirect('/members');

        // Check seat is now vacant
        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'vacant',
        ]);

        // Check member soft deleted
        $this->assertSoftDeleted('members', [
            'id' => $member->id,
        ]);
    }
}
