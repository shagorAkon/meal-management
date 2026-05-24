<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\Notice;
use App\Models\Role;
use App\Models\Mess;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfessionalFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private User $assistant;
    private User $memberUser;
    private Mess $mess;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->mess = Mess::create(['name' => 'Rose Villa Mess']);

        // Roles
        $managerRole = Role::where('slug', 'manager')->first();
        $assistantRole = Role::where('slug', 'assistant_manager')->first();
        $memberRole = Role::where('slug', 'member')->first();

        // Users
        $this->manager = User::create([
            'name' => 'Manager Admin',
            'email' => 'manager@test.com',
            'phone' => '01700000000',
            'password' => bcrypt('password123'),
            'role_id' => $managerRole->id,
            'mess_id' => $this->mess->id,
            'status' => 'active',
        ]);

        $this->assistant = User::create([
            'name' => 'Assistant Manager',
            'email' => 'assistant@test.com',
            'phone' => '01700000001',
            'password' => bcrypt('password123'),
            'role_id' => $assistantRole->id,
            'mess_id' => $this->mess->id,
            'status' => 'active',
        ]);

        $this->memberUser = User::create([
            'name' => 'Member User',
            'email' => 'member@test.com',
            'phone' => '01700000002',
            'password' => bcrypt('password123'),
            'role_id' => $memberRole->id,
            'mess_id' => $this->mess->id,
            'status' => 'active',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Noticeboard Tests
    |--------------------------------------------------------------------------
    */

    public function test_members_can_view_notices_board(): void
    {
        Notice::create([
            'mess_id' => $this->mess->id,
            'title' => 'Important Meeting',
            'content' => 'Please join meeting tonight at 9 PM.',
            'is_pinned' => true,
            'created_by' => $this->manager->id,
        ]);

        $this->actingAs($this->memberUser);

        $response = $this->get('/notices');
        $response->assertStatus(200);
        $response->assertSee('Important Meeting');
    }

    public function test_authorized_users_can_create_edit_delete_and_pin_notices(): void
    {
        $this->actingAs($this->manager);

        // Create
        $response = $this->post('/notices', [
            'title' => 'WiFi Rule',
            'content' => 'Do not download large files.',
            'is_pinned' => '1',
        ]);
        $response->assertRedirect('/notices');
        $this->assertDatabaseHas('notices', [
            'title' => 'WiFi Rule',
            'is_pinned' => true,
            'created_by' => $this->manager->id,
        ]);

        $notice = Notice::where('title', 'WiFi Rule')->first();

        // Update
        $response = $this->put('/notices/' . $notice->id, [
            'title' => 'WiFi Rule Updated',
            'content' => 'Strict bandwidth limits apply.',
            'is_pinned' => '0',
        ]);
        $response->assertRedirect('/notices');
        $this->assertDatabaseHas('notices', [
            'id' => $notice->id,
            'title' => 'WiFi Rule Updated',
            'is_pinned' => false,
        ]);

        // Toggle Pin
        $response = $this->post('/notices/' . $notice->id . '/toggle-pin');
        $response->assertRedirect('/notices');
        $this->assertTrue($notice->fresh()->is_pinned);

        // Delete
        $response = $this->delete('/notices/' . $notice->id);
        $response->assertRedirect('/notices');
        $this->assertSoftDeleted('notices', ['id' => $notice->id]);
    }

    public function test_general_members_cannot_create_or_manage_notices(): void
    {
        $this->actingAs($this->memberUser);

        // Create should fail with 403
        $response = $this->post('/notices', [
            'title' => 'WiFi Rule Filer',
            'content' => 'Bandwidth check.',
        ]);
        $response->assertStatus(403);

        $notice = Notice::create([
            'mess_id' => $this->mess->id,
            'title' => 'Manager Notice',
            'content' => 'Meeting.',
            'created_by' => $this->manager->id,
        ]);

        // Update should fail with 403
        $response = $this->put('/notices/' . $notice->id, [
            'title' => 'Hack notice',
            'content' => 'Hacked.',
        ]);
        $response->assertStatus(403);

        // Toggle Pin should fail with 403
        $response = $this->post('/notices/' . $notice->id . '/toggle-pin');
        $response->assertStatus(403);

        // Delete should fail with 403
        $response = $this->delete('/notices/' . $notice->id);
        $response->assertStatus(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Complaints Tests
    |--------------------------------------------------------------------------
    */

    public function test_members_can_file_and_view_own_complaints(): void
    {
        $this->actingAs($this->memberUser);

        // File Complaint
        $response = $this->post('/complaints', [
            'title' => 'No water',
            'description' => 'Water tank is empty since morning.',
        ]);
        $response->assertRedirect('/complaints');
        $this->assertDatabaseHas('complaints', [
            'mess_id' => $this->mess->id,
            'user_id' => $this->memberUser->id,
            'title' => 'No water',
            'status' => 'pending',
        ]);

        $complaint = Complaint::where('title', 'No water')->first();

        // Filer can view own complaint
        $response = $this->get('/complaints');
        $response->assertStatus(200);
        $response->assertSee('No water');
    }

    public function test_members_only_see_their_own_complaints(): void
    {
        // Manager files complaint
        Complaint::create([
            'mess_id' => $this->mess->id,
            'user_id' => $this->manager->id,
            'title' => 'Manager issue',
            'description' => 'Router needs reboot.',
            'status' => 'pending',
        ]);

        // Member files complaint
        Complaint::create([
            'mess_id' => $this->mess->id,
            'user_id' => $this->memberUser->id,
            'title' => 'Member issue',
            'description' => 'Light bulb fused.',
            'status' => 'pending',
        ]);

        $this->actingAs($this->memberUser);

        $response = $this->get('/complaints');
        $response->assertStatus(200);
        $response->assertSee('Member issue');
        $response->assertDontSee('Manager issue');
    }

    public function test_managers_can_view_all_complaints_and_resolve_them(): void
    {
        $complaint = Complaint::create([
            'mess_id' => $this->mess->id,
            'user_id' => $this->memberUser->id,
            'title' => 'Food quality',
            'description' => 'Rice was half cooked.',
            'status' => 'pending',
        ]);

        $this->actingAs($this->manager);

        // Manager sees it
        $response = $this->get('/complaints');
        $response->assertStatus(200);
        $response->assertSee('Food quality');

        // Resolve Complaint
        $response = $this->put('/complaints/' . $complaint->id . '/status', [
            'status' => 'resolved',
            'resolution_notes' => 'Warned the chef to cook properly.',
        ]);

        $response->assertRedirect('/complaints');
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'resolved',
            'resolution_notes' => 'Warned the chef to cook properly.',
            'resolved_by' => $this->manager->id,
        ]);
        $this->assertNotNull($complaint->fresh()->resolved_at);
    }

    public function test_member_can_delete_pending_complaint_but_not_resolved_or_other_complaints(): void
    {
        $pending = Complaint::create([
            'mess_id' => $this->mess->id,
            'user_id' => $this->memberUser->id,
            'title' => 'Pending issue',
            'description' => 'Detail desc.',
            'status' => 'pending',
        ]);

        $resolved = Complaint::create([
            'mess_id' => $this->mess->id,
            'user_id' => $this->memberUser->id,
            'title' => 'Resolved issue',
            'description' => 'Detail desc.',
            'status' => 'resolved',
        ]);

        $other = Complaint::create([
            'mess_id' => $this->mess->id,
            'user_id' => $this->manager->id,
            'title' => 'Other issue',
            'description' => 'Detail desc.',
            'status' => 'pending',
        ]);

        $this->actingAs($this->memberUser);

        // Delete pending: success
        $response = $this->delete('/complaints/' . $pending->id);
        $response->assertRedirect('/complaints');
        $this->assertSoftDeleted('complaints', ['id' => $pending->id]);

        // Delete resolved: forbidden
        $response = $this->delete('/complaints/' . $resolved->id);
        $response->assertStatus(403);
        $this->assertDatabaseHas('complaints', ['id' => $resolved->id, 'deleted_at' => null]);

        // Delete other: forbidden
        $response = $this->delete('/complaints/' . $other->id);
        $response->assertStatus(403);
        $this->assertDatabaseHas('complaints', ['id' => $other->id, 'deleted_at' => null]);
    }

    /*
    |--------------------------------------------------------------------------
    | Inventory Tests
    |--------------------------------------------------------------------------
    */

    public function test_all_users_can_view_inventory_levels(): void
    {
        InventoryItem::create([
            'mess_id' => $this->mess->id,
            'name' => 'Miniket Rice',
            'unit' => 'kg',
            'stock_quantity' => 25.50,
        ]);

        $this->actingAs($this->memberUser);

        $response = $this->get('/inventory');
        $response->assertStatus(200);
        $response->assertSee('Miniket Rice');
        $response->assertSee('25.50');
    }

    public function test_authorized_users_can_manage_inventory(): void
    {
        $this->actingAs($this->assistant);

        // Create Item
        $response = $this->post('/inventory', [
            'name' => 'Soybean Oil',
            'unit' => 'litre',
        ]);
        $response->assertRedirect('/inventory');
        $this->assertDatabaseHas('inventory_items', [
            'mess_id' => $this->mess->id,
            'name' => 'Soybean Oil',
            'unit' => 'litre',
            'stock_quantity' => 0.00,
        ]);

        $item = InventoryItem::where('name', 'Soybean Oil')->first();

        // Restock (in)
        $response = $this->post('/inventory/transaction', [
            'inventory_item_id' => $item->id,
            'transaction_type' => 'in',
            'quantity' => 10.00,
            'unit_price' => 180.00,
            'notes' => 'Weekly buy',
        ]);
        $response->assertRedirect('/inventory');
        $this->assertEquals(10.00, $item->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_transactions', [
            'inventory_item_id' => $item->id,
            'transaction_type' => 'in',
            'quantity' => 10.00,
            'unit_price' => 180.00,
            'logged_by' => $this->assistant->id,
        ]);

        // Consume (out)
        $response = $this->post('/inventory/transaction', [
            'inventory_item_id' => $item->id,
            'transaction_type' => 'out',
            'quantity' => 3.50,
            'notes' => 'Used for Friday lunch',
        ]);
        $response->assertRedirect('/inventory');
        $this->assertEquals(6.50, $item->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_transactions', [
            'inventory_item_id' => $item->id,
            'transaction_type' => 'out',
            'quantity' => 3.50,
            'logged_by' => $this->assistant->id,
        ]);
    }

    public function test_inventory_consumption_fails_if_insufficient_stock(): void
    {
        $item = InventoryItem::create([
            'mess_id' => $this->mess->id,
            'name' => 'Salt',
            'unit' => 'kg',
            'stock_quantity' => 2.00,
        ]);

        $this->actingAs($this->manager);

        // Try to consume 3.00 kg
        $response = $this->post('/inventory/transaction', [
            'inventory_item_id' => $item->id,
            'transaction_type' => 'out',
            'quantity' => 3.00,
        ]);

        $response->assertRedirect('/inventory');
        $response->assertSessionHas('error');
        $this->assertEquals(2.00, $item->fresh()->stock_quantity);
        $this->assertDatabaseMissing('inventory_transactions', [
            'inventory_item_id' => $item->id,
            'transaction_type' => 'out',
        ]);
    }

    public function test_general_members_cannot_modify_inventory(): void
    {
        $this->actingAs($this->memberUser);

        // Try to create item
        $response = $this->post('/inventory', [
            'name' => 'Lentils',
            'unit' => 'kg',
        ]);
        $response->assertStatus(403);

        $item = InventoryItem::create([
            'mess_id' => $this->mess->id,
            'name' => 'Onion',
            'unit' => 'kg',
            'stock_quantity' => 15.00,
        ]);

        // Try to log transaction
        $response = $this->post('/inventory/transaction', [
            'inventory_item_id' => $item->id,
            'transaction_type' => 'out',
            'quantity' => 2.00,
        ]);
        $response->assertStatus(403);
        $this->assertEquals(15.00, $item->fresh()->stock_quantity);
    }
}
