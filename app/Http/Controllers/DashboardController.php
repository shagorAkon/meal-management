<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Meal;
use App\Models\MealEntry;
use App\Models\Expense;
use App\Models\InventoryItem;
use App\Models\ActivityLog;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load(['role', 'mess']);
        $mess = $user->mess;

        $stats = [
            'active_members' => 0,
            'total_meals' => 0.0,
            'total_expenses' => 0.0,
            'estimated_rate' => 0.0,
            'low_stock' => 0,
        ];

        $activities = collect();
        $pinnedNotice = null;

        if ($mess) {
            $startOfMonth = date('Y-m-01');
            $endOfMonth = date('Y-m-t');

            // Active Members
            $stats['active_members'] = Member::where('mess_id', $mess->id)
                ->where('status', 'active')
                ->count();

            // Total Meals this month
            $mealIds = Meal::where('mess_id', $mess->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->pluck('id');

            $stats['total_meals'] = (float) MealEntry::whereIn('meal_id', $mealIds)
                ->sum(DB::raw('breakfast + lunch + dinner + guest_breakfast + guest_lunch + guest_dinner'));

            // Total Expenses this month
            $stats['total_expenses'] = (float) Expense::where('mess_id', $mess->id)
                ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
                ->sum('amount');

            // Estimated Rate
            $stats['estimated_rate'] = $stats['total_meals'] > 0 
                ? $stats['total_expenses'] / $stats['total_meals'] 
                : 0.0;

            // Low Stock Items count
            $stats['low_stock'] = InventoryItem::where('mess_id', $mess->id)
                ->where('stock_quantity', '<=', 5.0)
                ->count();

            // Pinned Notice announcement banner
            $pinnedNotice = Notice::where('mess_id', $mess->id)
                ->where('is_pinned', true)
                ->latest()
                ->first();

            // Recent 10 activities audit logs
            $activities = ActivityLog::where('mess_id', $mess->id)
                ->with('user')
                ->latest()
                ->limit(10)
                ->get();
        }

        return view('dashboard', compact('user', 'stats', 'activities', 'pinnedNotice'));
    }
}
