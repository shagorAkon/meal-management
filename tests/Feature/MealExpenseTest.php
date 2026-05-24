<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Meal;
use App\Models\MealEntry;
use App\Models\Member;
use App\Models\Role;
use App\Models\Mess;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MealExpenseTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private Mess $mess;
    private Member $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        // Create Mess
        $this->mess = Mess::create(['name' => 'Rose Villa Mess']);

        // Create Manager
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

        // Create an active member
        $this->member = Member::create([
            'mess_id' => $this->mess->id,
            'name' => 'Jane Member',
            'phone' => '01800000000',
            'email' => 'jane@test.com',
            'status' => 'active',
        ]);
    }

    public function test_loading_meal_sheet_auto_populates_active_members(): void
    {
        $this->actingAs($this->manager);

        // Call meals index (implicitly starts todays sheet)
        $response = $this->get('/meals?date=' . date('Y-m-d'));

        $response->assertStatus(200);

        // Verify Meal sheet created
        $this->assertDatabaseHas('meals', [
            'mess_id' => $this->mess->id,
            'date' => date('Y-m-d'),
        ]);

        $meal = Meal::where('date', date('Y-m-d'))->first();

        // Verify MealEntry was initialized with 1.0 meals for our active member
        $this->assertDatabaseHas('meal_entries', [
            'meal_id' => $meal->id,
            'member_id' => $this->member->id,
            'breakfast' => 1.0,
            'lunch' => 1.0,
            'dinner' => 1.0,
        ]);
    }

    public function test_manager_can_update_meal_entries(): void
    {
        $this->actingAs($this->manager);

        // Initialize sheet
        $meal = Meal::create([
            'mess_id' => $this->mess->id,
            'date' => '2026-05-24',
        ]);
        $entry = MealEntry::create([
            'meal_id' => $meal->id,
            'member_id' => $this->member->id,
            'breakfast' => 1.0,
            'lunch' => 1.0,
            'dinner' => 1.0,
        ]);

        // Submit updates
        $response = $this->put('/meals/' . $meal->id, [
            'entries' => [
                $entry->id => [
                    'breakfast' => 0.5,
                    'lunch' => 1.5,
                    'dinner' => 1.0,
                    'guest_breakfast' => 1.0,
                    'guest_lunch' => 0.0,
                    'guest_dinner' => 2.0,
                ]
            ]
        ]);

        $response->assertRedirect('/meals?date=2026-05-24');
        $this->assertDatabaseHas('meal_entries', [
            'id' => $entry->id,
            'breakfast' => 0.5,
            'lunch' => 1.5,
            'guest_breakfast' => 1.0,
            'guest_dinner' => 2.0,
        ]);
    }

    public function test_cannot_update_locked_meal_sheet(): void
    {
        $this->actingAs($this->manager);

        // Initialize LOCKED sheet
        $meal = Meal::create([
            'mess_id' => $this->mess->id,
            'date' => '2026-05-24',
            'status' => 'closed',
        ]);
        $entry = MealEntry::create([
            'meal_id' => $meal->id,
            'member_id' => $this->member->id,
        ]);

        // Attempt update
        $response = $this->put('/meals/' . $meal->id, [
            'entries' => [
                $entry->id => [
                    'breakfast' => 1.0,
                    'lunch' => 1.0,
                    'dinner' => 1.0,
                    'guest_breakfast' => 0.0,
                    'guest_lunch' => 0.0,
                    'guest_dinner' => 0.0,
                ]
            ]
        ]);

        $response->assertSessionHas('error');
    }

    public function test_manager_can_create_expense_categories_and_record_expenses(): void
    {
        $this->actingAs($this->manager);

        // Create Custom Category
        $response = $this->post('/expense-categories', [
            'name' => 'Cleaning Stuff',
        ]);

        $response->assertRedirect('/expenses');
        $this->assertDatabaseHas('expense_categories', [
            'mess_id' => $this->mess->id,
            'slug' => 'cleaning-stuff',
        ]);

        $category = ExpenseCategory::where('slug', 'cleaning-stuff')->first();

        // Record Expense
        $response = $this->post('/expenses', [
            'expense_category_id' => $category->id,
            'amount' => 350.50,
            'expense_date' => '2026-05-24',
            'description' => 'Bought soap and floor cleaner',
            'paid_by' => $this->member->id,
        ]);

        $response->assertRedirect('/expenses');
        $this->assertDatabaseHas('expenses', [
            'mess_id' => $this->mess->id,
            'expense_category_id' => $category->id,
            'amount' => 350.50,
            'paid_by' => $this->member->id,
        ]);
    }
}
