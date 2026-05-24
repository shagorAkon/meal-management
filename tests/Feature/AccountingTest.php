<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Meal;
use App\Models\MealEntry;
use App\Models\Member;
use App\Models\MonthlyClosing;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Mess;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountingTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private Mess $mess;
    private Member $member1;
    private Member $member2;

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

        // Create Member 1
        $this->member1 = Member::create([
            'mess_id' => $this->mess->id,
            'name' => 'Member One',
            'phone' => '01800000000',
            'email' => 'one@test.com',
            'status' => 'active',
        ]);

        // Create Member 2
        $this->member2 = Member::create([
            'mess_id' => $this->mess->id,
            'name' => 'Member Two',
            'phone' => '01900000000',
            'email' => 'two@test.com',
            'status' => 'active',
        ]);
    }

    public function test_manager_can_record_and_delete_deposits(): void
    {
        $this->actingAs($this->manager);

        // Record Deposit
        $response = $this->post('/payments', [
            'member_id' => $this->member1->id,
            'amount' => 2000.00,
            'payment_date' => '2026-05-24',
            'payment_method' => 'bKash',
            'notes' => 'First deposit',
        ]);

        $response->assertRedirect('/payments');
        $this->assertDatabaseHas('payments', [
            'mess_id' => $this->mess->id,
            'member_id' => $this->member1->id,
            'amount' => 2000.00,
            'payment_method' => 'bKash',
        ]);

        $payment = Payment::where('member_id', $this->member1->id)->first();

        // Delete Deposit
        $response = $this->delete('/payments/' . $payment->id);
        $response->assertRedirect('/payments');
        $this->assertSoftDeleted('payments', [
            'id' => $payment->id,
        ]);
    }

    public function test_live_estimation_calculates_correct_meal_rate(): void
    {
        $this->actingAs($this->manager);

        // 1. Log meals (Total = 30 meals)
        $meal = Meal::create(['mess_id' => $this->mess->id, 'date' => '2026-05-10']);
        // Member 1 has 10 meals
        MealEntry::create([
            'meal_id' => $meal->id, 'member_id' => $this->member1->id,
            'breakfast' => 2.0, 'lunch' => 4.0, 'dinner' => 4.0
        ]);
        // Member 2 has 20 meals (10 member + 10 guest)
        MealEntry::create([
            'meal_id' => $meal->id, 'member_id' => $this->member2->id,
            'breakfast' => 2.0, 'lunch' => 4.0, 'dinner' => 4.0,
            'guest_breakfast' => 2.0, 'guest_lunch' => 4.0, 'guest_dinner' => 4.0
        ]);

        // 2. Log expenses (Total = 1500.00 BDT)
        $category = ExpenseCategory::create(['mess_id' => $this->mess->id, 'name' => 'Bazaar', 'slug' => 'bazaar']);
        Expense::create([
            'mess_id' => $this->mess->id, 'expense_category_id' => $category->id,
            'amount' => 1500.00, 'expense_date' => '2026-05-10', 'paid_by' => $this->member1->id
        ]);

        // 3. Request index page for estimated calculations
        $response = $this->get('/accounting?month=2026-05');

        $response->assertStatus(200);

        // Estimated Meal Rate = Expenses (1500) / Meals (30) = 50.00 BDT
        $response->assertViewHas('mealRate', 50.00);
        $response->assertViewHas('totalMeals', 30.0);
        $response->assertViewHas('totalExpenses', 1500.00);
    }

    public function test_manager_can_close_month_freezing_history(): void
    {
        $this->actingAs($this->manager);

        // 1. Log meals (Total = 30 meals)
        $meal = Meal::create(['mess_id' => $this->mess->id, 'date' => '2026-05-10']);
        // Member 1 has 10 meals
        MealEntry::create([
            'meal_id' => $meal->id, 'member_id' => $this->member1->id,
            'breakfast' => 2.0, 'lunch' => 4.0, 'dinner' => 4.0
        ]);
        // Member 2 has 20 meals
        MealEntry::create([
            'meal_id' => $meal->id, 'member_id' => $this->member2->id,
            'breakfast' => 2.0, 'lunch' => 4.0, 'dinner' => 4.0,
            'guest_breakfast' => 2.0, 'guest_lunch' => 4.0, 'guest_dinner' => 4.0
        ]);

        // 2. Log expenses (Total = 1500.00 BDT)
        $category = ExpenseCategory::create(['mess_id' => $this->mess->id, 'name' => 'Bazaar', 'slug' => 'bazaar']);
        Expense::create([
            'mess_id' => $this->mess->id, 'expense_category_id' => $category->id,
            'amount' => 1500.00, 'expense_date' => '2026-05-10', 'paid_by' => $this->member1->id
        ]);

        // 3. Log payment deposit (Member 2 deposited 1200.00 BDT)
        Payment::create([
            'mess_id' => $this->mess->id, 'member_id' => $this->member2->id,
            'amount' => 1200.00, 'payment_date' => '2026-05-10', 'payment_method' => 'Cash'
        ]);

        // 4. Trigger Close Month
        $response = $this->post('/accounting/close', [
            'month' => '2026-05',
        ]);

        $response->assertRedirect('/accounting?month=2026-05');

        // Assert Closing record created
        $this->assertDatabaseHas('monthly_closings', [
            'mess_id' => $this->mess->id,
            'month' => '2026-05',
            'total_meals' => 30.00,
            'total_expenses' => 1500.00,
            'meal_rate' => 50.00,
        ]);

        $closing = MonthlyClosing::where('month', '2026-05')->first();

        // Member 1 cost = 10 * 50 = 500 BDT. Paid bazaar = 1500 BDT. Deposits = 0 BDT.
        // Balance = 0 + 1500 - 500 = +1000 BDT.
        $this->assertDatabaseHas('dues', [
            'monthly_closing_id' => $closing->id,
            'member_id' => $this->member1->id,
            'total_meals' => 10.00,
            'total_cost' => 500.00,
            'total_deposit' => 0.00,
            'total_bazaar_paid' => 1500.00,
            'balance' => 1000.00,
        ]);

        // Member 2 cost = 20 * 50 = 1000 BDT. Paid bazaar = 0 BDT. Deposits = 1200 BDT.
        // Balance = 1200 + 0 - 1000 = +200 BDT.
        $this->assertDatabaseHas('dues', [
            'monthly_closing_id' => $closing->id,
            'member_id' => $this->member2->id,
            'total_meals' => 20.00,
            'total_cost' => 1000.00,
            'total_deposit' => 1200.00,
            'total_bazaar_paid' => 0.00,
            'balance' => 200.00,
        ]);

        // Check meal sheet is locked
        $this->assertEquals('closed', $meal->fresh()->status);
    }
}
