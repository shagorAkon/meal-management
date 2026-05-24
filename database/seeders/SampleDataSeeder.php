<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Mess;
use App\Models\Room;
use App\Models\Seat;
use App\Models\User;
use App\Models\Member;
use App\Models\Meal;
use App\Models\MealEntry;
use App\Models\ExpenseCategory;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Notice;
use App\Models\Complaint;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\ActivityLog;
use App\Models\Due;
use App\Models\MonthlyClosing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    /**
     * Seed dynamic sample data for demonstration.
     */
    public function run(): void
    {
        // Disable foreign key constraints
        Schema::disableForeignKeyConstraints();

        // Truncate tables for a clean seed
        Notice::truncate();
        Complaint::truncate();
        InventoryTransaction::truncate();
        InventoryItem::truncate();
        ActivityLog::truncate();
        Due::truncate();
        MonthlyClosing::truncate();
        Payment::truncate();
        Expense::truncate();
        ExpenseCategory::truncate();
        MealEntry::truncate();
        Meal::truncate();
        Member::truncate();
        User::where('email', '!=', 'admin@example.com')->delete();
        Seat::truncate();
        Room::truncate();
        Mess::truncate();

        Schema::enableForeignKeyConstraints();

        // Sync basic roles & permissions by calling DatabaseSeeder first
        $this->call(DatabaseSeeder::class);

        // Fetch roles
        $roleModels = [
            'super_admin' => Role::where('slug', 'super_admin')->first(),
            'manager' => Role::where('slug', 'manager')->first(),
            'assistant_manager' => Role::where('slug', 'assistant_manager')->first(),
            'member' => Role::where('slug', 'member')->first(),
        ];

        // 3. Create Sample Mess
        $mess = Mess::create(['name' => 'Green Valley Student Mess']);

        // 4. Create Rooms
        $room101 = Room::create(['mess_id' => $mess->id, 'room_no' => '101']);
        $room102 = Room::create(['mess_id' => $mess->id, 'room_no' => '102']);

        // 5. Create Seats
        $seat101A = Seat::create(['room_id' => $room101->id, 'seat_no' => '101-A', 'status' => 'occupied']);
        $seat101B = Seat::create(['room_id' => $room101->id, 'seat_no' => '101-B', 'status' => 'occupied']);
        
        $seat102A = Seat::create(['room_id' => $room102->id, 'seat_no' => '102-A', 'status' => 'occupied']);
        $seat102B = Seat::create(['room_id' => $room102->id, 'seat_no' => '102-B', 'status' => 'occupied']);
        $seat102C = Seat::create(['room_id' => $room102->id, 'seat_no' => '102-C', 'status' => 'occupied']);

        // 6. Create Users and Member Profiles
        $superAdminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@test.com',
            'phone' => '01700000000',
            'password' => bcrypt('password123'),
            'role_id' => $roleModels['super_admin']->id,
            'mess_id' => $mess->id,
            'status' => 'active',
        ]);

        $managerUser = User::create([
            'name' => 'Arafat Rahman',
            'email' => 'manager@test.com',
            'phone' => '01711223344',
            'password' => bcrypt('password123'),
            'role_id' => $roleModels['manager']->id,
            'mess_id' => $mess->id,
            'status' => 'active',
        ]);

        $managerMember = Member::create([
            'user_id' => $managerUser->id,
            'mess_id' => $mess->id,
            'room_id' => $room101->id,
            'seat_id' => $seat101A->id,
            'name' => 'Arafat Rahman',
            'phone' => '01711223344',
            'email' => 'manager@test.com',
            'status' => 'active',
        ]);

        $assistantUser = User::create([
            'name' => 'Sajid Islam',
            'email' => 'assistant@test.com',
            'phone' => '01811223344',
            'password' => bcrypt('password123'),
            'role_id' => $roleModels['assistant_manager']->id,
            'mess_id' => $mess->id,
            'status' => 'active',
        ]);

        $assistantMember = Member::create([
            'user_id' => $assistantUser->id,
            'mess_id' => $mess->id,
            'room_id' => $room101->id,
            'seat_id' => $seat101B->id,
            'name' => 'Sajid Islam',
            'phone' => '01811223344',
            'email' => 'assistant@test.com',
            'status' => 'active',
        ]);

        $member1User = User::create([
            'name' => 'Imran Khan',
            'email' => 'member1@test.com',
            'phone' => '01911223344',
            'password' => bcrypt('password123'),
            'role_id' => $roleModels['member']->id,
            'mess_id' => $mess->id,
            'status' => 'active',
        ]);

        $member1 = Member::create([
            'user_id' => $member1User->id,
            'mess_id' => $mess->id,
            'room_id' => $room102->id,
            'seat_id' => $seat102A->id,
            'name' => 'Imran Khan',
            'phone' => '01911223344',
            'email' => 'member1@test.com',
            'status' => 'active',
        ]);

        $member2User = User::create([
            'name' => 'Tanvir Ahmed',
            'email' => 'member2@test.com',
            'phone' => '01511223344',
            'password' => bcrypt('password123'),
            'role_id' => $roleModels['member']->id,
            'mess_id' => $mess->id,
            'status' => 'active',
        ]);

        $member2 = Member::create([
            'user_id' => $member2User->id,
            'mess_id' => $mess->id,
            'room_id' => $room102->id,
            'seat_id' => $seat102B->id,
            'name' => 'Tanvir Ahmed',
            'phone' => '01511223344',
            'email' => 'member2@test.com',
            'status' => 'active',
        ]);

        $member3User = User::create([
            'name' => 'Fahim Faisal',
            'email' => 'member3@test.com',
            'phone' => '01611223344',
            'password' => bcrypt('password123'),
            'role_id' => $roleModels['member']->id,
            'mess_id' => $mess->id,
            'status' => 'active',
        ]);

        $member3 = Member::create([
            'user_id' => $member3User->id,
            'mess_id' => $mess->id,
            'room_id' => $room102->id,
            'seat_id' => $seat102C->id,
            'name' => 'Fahim Faisal',
            'phone' => '01611223344',
            'email' => 'member3@test.com',
            'status' => 'active',
        ]);

        // 7. Seed Expense Categories
        $catBazaar = ExpenseCategory::create(['mess_id' => $mess->id, 'name' => 'Daily Bazaar', 'slug' => 'daily-bazaar']);
        $catRent = ExpenseCategory::create(['mess_id' => $mess->id, 'name' => 'House Rent', 'slug' => 'house-rent']);
        $catUtility = ExpenseCategory::create(['mess_id' => $mess->id, 'name' => 'Utility Bills', 'slug' => 'utility-bills']);
        $catOthers = ExpenseCategory::create(['mess_id' => $mess->id, 'name' => 'Others', 'slug' => 'others']);

        // 8. Seed Expenses
        Expense::create([
            'mess_id' => $mess->id,
            'expense_category_id' => $catBazaar->id,
            'amount' => 1450.00,
            'expense_date' => date('Y-m-d', strtotime('-2 days')),
            'description' => 'Rice, chicken, oil, onions',
            'paid_by' => $assistantMember->id,
        ]);

        Expense::create([
            'mess_id' => $mess->id,
            'expense_category_id' => $catBazaar->id,
            'amount' => 820.00,
            'expense_date' => date('Y-m-d', strtotime('-1 days')),
            'description' => 'Fish, eggs, vegetables',
            'paid_by' => $member2->id,
        ]);

        Expense::create([
            'mess_id' => $mess->id,
            'expense_category_id' => $catUtility->id,
            'amount' => 600.00,
            'expense_date' => date('Y-m-d', strtotime('-4 days')),
            'description' => 'Internet Wi-Fi bill',
            'paid_by' => $managerMember->id,
        ]);

        // 9. Seed Payments (Deposits)
        Payment::create(['mess_id' => $mess->id, 'member_id' => $managerMember->id, 'amount' => 2000.00, 'payment_date' => date('Y-m-d', strtotime('-5 days')), 'payment_method' => 'Cash', 'notes' => 'Advance deposit']);
        Payment::create(['mess_id' => $mess->id, 'member_id' => $assistantMember->id, 'amount' => 1500.00, 'payment_date' => date('Y-m-d', strtotime('-5 days')), 'payment_method' => 'Cash', 'notes' => 'Advance deposit']);
        Payment::create(['mess_id' => $mess->id, 'member_id' => $member1->id, 'amount' => 3000.00, 'payment_date' => date('Y-m-d', strtotime('-5 days')), 'payment_method' => 'bKash', 'notes' => 'TrxID: BK839210']);
        Payment::create(['mess_id' => $mess->id, 'member_id' => $member2->id, 'amount' => 2500.00, 'payment_date' => date('Y-m-d', strtotime('-5 days')), 'payment_method' => 'Nagad', 'notes' => 'TrxID: NG109283']);
        Payment::create(['mess_id' => $mess->id, 'member_id' => $member3->id, 'amount' => 2000.00, 'payment_date' => date('Y-m-d', strtotime('-5 days')), 'payment_method' => 'Cash', 'notes' => 'Advance deposit']);

        // 10. Seed Meals & entries (Last 3 days)
        $dates = [
            date('Y-m-d', strtotime('-2 days')),
            date('Y-m-d', strtotime('-1 days')),
            date('Y-m-d')
        ];

        $membersList = [$managerMember, $assistantMember, $member1, $member2, $member3];

        foreach ($dates as $d) {
            $mealSheet = Meal::create(['mess_id' => $mess->id, 'date' => $d, 'status' => 'open']);
            foreach ($membersList as $m) {
                $guestB = ($m->id === $member1->id && $d === $dates[1]) ? 1.0 : 0.0;
                $guestL = ($m->id === $member1->id && $d === $dates[1]) ? 1.0 : 0.0;
                $guestD = ($m->id === $member1->id && $d === $dates[1]) ? 1.0 : 0.0;

                MealEntry::create([
                    'meal_id' => $mealSheet->id,
                    'member_id' => $m->id,
                    'breakfast' => 1.0,
                    'lunch' => 1.0,
                    'dinner' => 1.0,
                    'guest_breakfast' => $guestB,
                    'guest_lunch' => $guestL,
                    'guest_dinner' => $guestD,
                ]);
            }
        }

        // 11. Seed Notices
        Notice::create([
            'mess_id' => $mess->id,
            'title' => 'Important Mess Meeting',
            'content' => "We will hold a mandatory general assembly tonight at 9:30 PM in Room 102.\nWe need to discuss next month's bazaar schedule, seat shifting, and utility bills sharing rules. Please make sure to attend on time.",
            'is_pinned' => true,
            'created_by' => $managerUser->id,
        ]);

        Notice::create([
            'mess_id' => $mess->id,
            'title' => 'Wi-Fi Bandwidth Limits',
            'content' => "Please refrain from running game downloads or torrenting during peak hours (7 PM to 11 PM) to ensure fair access for everyone doing study work.",
            'is_pinned' => false,
            'created_by' => $managerUser->id,
        ]);

        // 12. Seed Complaints
        Complaint::create([
            'mess_id' => $mess->id,
            'user_id' => $member2User->id,
            'title' => 'Wi-Fi router downtime',
            'description' => "Internet connection has been dropping frequently since yesterday evening. It takes a long time to load pages.",
            'status' => 'resolved',
            'resolved_by' => $managerUser->id,
            'resolution_notes' => 'ISP support team replaced the fiber splicer patch cable. Connection is now fully stable.',
            'resolved_at' => now()->subDay(),
        ]);

        Complaint::create([
            'mess_id' => $mess->id,
            'user_id' => $member1User->id,
            'title' => 'Water basin pipeline leak',
            'description' => "There is a water leakage beneath the basin in Room 102 washroom. Water is dripping slowly.",
            'status' => 'pending',
        ]);

        // 13. Seed Pantry Inventory
        $itemRice = InventoryItem::create(['mess_id' => $mess->id, 'name' => 'Miniket Rice', 'unit' => 'kg', 'stock_quantity' => 45.00]);
        $itemOil = InventoryItem::create(['mess_id' => $mess->id, 'name' => 'Soybean Oil', 'unit' => 'litre', 'stock_quantity' => 18.00]);
        $itemLentils = InventoryItem::create(['mess_id' => $mess->id, 'name' => 'Red Lentils', 'unit' => 'kg', 'stock_quantity' => 10.00]);
        $itemSalt = InventoryItem::create(['mess_id' => $mess->id, 'name' => 'Table Salt', 'unit' => 'kg', 'stock_quantity' => 2.00]);

        // 14. Seed Pantry Transactions
        InventoryTransaction::create(['inventory_item_id' => $itemRice->id, 'transaction_type' => 'in', 'quantity' => 50.00, 'unit_price' => 65.00, 'notes' => 'Bought 1 bag of rice', 'logged_by' => $assistantUser->id]);
        InventoryTransaction::create(['inventory_item_id' => $itemRice->id, 'transaction_type' => 'out', 'quantity' => 5.00, 'notes' => 'Cooked for 2 days meals', 'logged_by' => $assistantUser->id]);

        InventoryTransaction::create(['inventory_item_id' => $itemOil->id, 'transaction_type' => 'in', 'quantity' => 20.00, 'unit_price' => 175.00, 'notes' => 'Bought 20L can', 'logged_by' => $assistantUser->id]);
        InventoryTransaction::create(['inventory_item_id' => $itemOil->id, 'transaction_type' => 'out', 'quantity' => 2.00, 'notes' => 'Consumed in cooking', 'logged_by' => $assistantUser->id]);

        InventoryTransaction::create(['inventory_item_id' => $itemLentils->id, 'transaction_type' => 'in', 'quantity' => 10.00, 'unit_price' => 120.00, 'notes' => 'Bought lentils', 'logged_by' => $assistantUser->id]);
        InventoryTransaction::create(['inventory_item_id' => $itemSalt->id, 'transaction_type' => 'in', 'quantity' => 2.00, 'unit_price' => 38.00, 'notes' => 'Bought salt packets', 'logged_by' => $assistantUser->id]);

        // 15. Seed Activity Logs
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $managerUser->id, 'action' => 'member_added', 'description' => "Member 'Arafat Rahman' was added to the mess."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $managerUser->id, 'action' => 'member_added', 'description' => "Member 'Sajid Islam' was added to the mess."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $managerUser->id, 'action' => 'member_added', 'description' => "Member 'Imran Khan' was added to the mess."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $managerUser->id, 'action' => 'member_added', 'description' => "Member 'Tanvir Ahmed' was added to the mess."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $managerUser->id, 'action' => 'member_added', 'description' => "Member 'Fahim Faisal' was added to the mess."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $managerUser->id, 'action' => 'payment_recorded', 'description' => "Recorded deposit of BDT 3,000.00 from member 'Imran Khan'."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $managerUser->id, 'action' => 'expense_recorded', 'description' => "Recorded expense of BDT 1,450.00 for category 'Daily Bazaar'."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $managerUser->id, 'action' => 'notice_posted', 'description' => "Notice 'Important Mess Meeting' was posted."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $member2User->id, 'action' => 'complaint_filed', 'description' => "Complaint 'Wi-Fi router downtime' was filed."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $managerUser->id, 'action' => 'complaint_resolved', 'description' => "Complaint 'Wi-Fi router downtime' status updated to 'resolved'."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $assistantUser->id, 'action' => 'inventory_adjusted', 'description' => "Inventory item 'Miniket Rice' was restocked by 50.00 kg."]);
        ActivityLog::create(['mess_id' => $mess->id, 'user_id' => $assistantUser->id, 'action' => 'inventory_adjusted', 'description' => "Inventory item 'Miniket Rice' was consumed by 5.00 kg."]);
    }
}
