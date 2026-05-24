<?php

namespace App\Http\Controllers;

use App\Models\Due;
use App\Models\Expense;
use App\Models\Meal;
use App\Models\MealEntry;
use App\Models\Member;
use App\Models\MonthlyClosing;
use App\Models\Payment;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $month = $request->input('month', date('Y-m'));
        $startOfMonth = $month . '-01';
        $endOfMonth = date('Y-m-t', strtotime($startOfMonth));

        // Check if this month is already closed
        $closing = MonthlyClosing::where('mess_id', $mess->id)
            ->where('month', $month)
            ->with('dues.member')
            ->first();

        // Fetch historically closed months
        $closedMonths = MonthlyClosing::where('mess_id', $mess->id)
            ->orderBy('month', 'desc')
            ->get();

        if ($closing) {
            // Month is closed, return the historical report view
            return view('accounting.index', [
                'isClosed' => true,
                'closing' => $closing,
                'closedMonths' => $closedMonths,
                'month' => $month,
            ]);
        }

        // Live Estimation Mode
        $members = Member::where('mess_id', $mess->id)->get();

        // 1. Fetch meals inside this month
        $mealIds = Meal::where('mess_id', $mess->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->pluck('id');

        $mealEntries = MealEntry::whereIn('meal_id', $mealIds)
            ->get()
            ->groupBy('member_id');

        // 2. Fetch expenses inside this month
        $expenses = Expense::where('mess_id', $mess->id)
            ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
            ->get();

        $totalExpenses = $expenses->sum('amount');
        $expensesByMember = $expenses->groupBy('paid_by');

        // 3. Fetch payments inside this month
        $payments = Payment::where('mess_id', $mess->id)
            ->whereBetween('payment_date', [$startOfMonth, $endOfMonth])
            ->get()
            ->groupBy('member_id');

        // 4. Calculate total meals and individual counts
        $memberMeals = [];
        $totalMeals = 0.0;

        foreach ($members as $member) {
            $entries = $mealEntries->get($member->id, collect());
            
            $mealsSum = 0.0;
            foreach ($entries as $e) {
                $mealsSum += $e->breakfast + $e->lunch + $e->dinner + $e->guest_breakfast + $e->guest_lunch + $e->guest_dinner;
            }

            $memberMeals[$member->id] = $mealsSum;
            $totalMeals += $mealsSum;
        }

        $mealRate = $totalMeals > 0 ? $totalExpenses / $totalMeals : 0.0;

        // 5. Compile live rows
        $previewRows = [];
        foreach ($members as $member) {
            // Skip inactive members who did not participate at all in this month
            $meals = $memberMeals[$member->id] ?? 0;
            $bazaarPaid = $expensesByMember->get($member->id, collect())->sum('amount');
            $deposits = $payments->get($member->id, collect())->sum('amount');

            if ($member->status === 'inactive' && $meals == 0 && $bazaarPaid == 0 && $deposits == 0) {
                continue;
            }

            $cost = $meals * $mealRate;
            $balance = ($deposits + $bazaarPaid) - $cost;

            $previewRows[] = [
                'member' => $member,
                'meals' => $meals,
                'bazaar_paid' => $bazaarPaid,
                'deposits' => $deposits,
                'cost' => $cost,
                'balance' => $balance,
            ];
        }

        return view('accounting.index', [
            'isClosed' => false,
            'month' => $month,
            'totalMeals' => $totalMeals,
            'totalExpenses' => $totalExpenses,
            'mealRate' => $mealRate,
            'previewRows' => $previewRows,
            'closedMonths' => $closedMonths,
        ]);
    }

    public function closeMonth(Request $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $validated = $request->validate([
            'month' => ['required', 'string', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        $month = $validated['month'];
        $startOfMonth = $month . '-01';
        $endOfMonth = date('Y-m-t', strtotime($startOfMonth));

        // Ensure month is not already closed
        $exists = MonthlyClosing::where('mess_id', $mess->id)
            ->where('month', $month)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'This month has already been closed.');
        }

        DB::transaction(function () use ($mess, $month, $startOfMonth, $endOfMonth, $user) {
            // 1. Lock all daily meal sheets in this month
            Meal::where('mess_id', $mess->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->update(['status' => 'closed']);

            // 2. Fetch compile values
            $members = Member::where('mess_id', $mess->id)->get();

            $mealIds = Meal::where('mess_id', $mess->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->pluck('id');

            $mealEntries = MealEntry::whereIn('meal_id', $mealIds)->get()->groupBy('member_id');
            $expenses = Expense::where('mess_id', $mess->id)->whereBetween('expense_date', [$startOfMonth, $endOfMonth])->get();
            $payments = Payment::where('mess_id', $mess->id)->whereBetween('payment_date', [$startOfMonth, $endOfMonth])->get();

            $totalExpenses = $expenses->sum('amount');
            $expensesByMember = $expenses->groupBy('paid_by');
            $paymentsByMember = $payments->groupBy('member_id');

            // Calculate meals
            $memberMeals = [];
            $totalMeals = 0.0;

            foreach ($members as $member) {
                $entries = $mealEntries->get($member->id, collect());
                $mealsSum = 0.0;
                foreach ($entries as $e) {
                    $mealsSum += $e->breakfast + $e->lunch + $e->dinner + $e->guest_breakfast + $e->guest_lunch + $e->guest_dinner;
                }
                $memberMeals[$member->id] = $mealsSum;
                $totalMeals += $mealsSum;
            }

            $mealRate = $totalMeals > 0 ? $totalExpenses / $totalMeals : 0.0;

            // 3. Create the Closing record
            $closing = MonthlyClosing::create([
                'mess_id' => $mess->id,
                'month' => $month,
                'total_meals' => $totalMeals,
                'total_expenses' => $totalExpenses,
                'meal_rate' => $mealRate,
                'closed_by' => $user->id,
                'status' => 'closed',
            ]);

            // 4. Save individual dues statements (unalterable history)
            foreach ($members as $member) {
                $meals = $memberMeals[$member->id] ?? 0;
                $bazaarPaid = $expensesByMember->get($member->id, collect())->sum('amount');
                $deposits = $paymentsByMember->get($member->id, collect())->sum('amount');

                // Skip inactive users with no transactions
                if ($member->status === 'inactive' && $meals == 0 && $bazaarPaid == 0 && $deposits == 0) {
                    continue;
                }

                $cost = $meals * $mealRate;
                $balance = ($deposits + $bazaarPaid) - $cost;

                Due::create([
                    'monthly_closing_id' => $closing->id,
                    'member_id' => $member->id,
                    'total_meals' => $meals,
                    'total_cost' => $cost,
                    'total_deposit' => $deposits,
                    'total_bazaar_paid' => $bazaarPaid,
                    'balance' => $balance,
                ]);
            }
        });

        return redirect()->route('accounting.index', ['month' => $month])->with('success', "Month {$month} has been successfully closed and billing completed.");
    }

    public function invoice(MonthlyClosing $closing): View
    {
        if ($closing->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized.');
        }

        $closing->load(['dues.member.room', 'mess']);

        return view('accounting.invoice', compact('closing'));
    }
}
