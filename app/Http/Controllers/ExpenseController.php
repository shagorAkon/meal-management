<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Member;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        // 1. Auto-seed default expense categories if empty
        $catCount = ExpenseCategory::where('mess_id', $mess->id)->count();
        if ($catCount === 0) {
            DB::transaction(function () use ($mess) {
                $defaults = ['Daily Bazaar', 'House Rent', 'Utility Bills', 'Others'];
                foreach ($defaults as $name) {
                    ExpenseCategory::create([
                        'mess_id' => $mess->id,
                        'name' => $name,
                        'slug' => Str::slug($name),
                    ]);
                }
            });
        }
        $categories = ExpenseCategory::where('mess_id', $mess->id)->get();

        // 2. Fetch expenses for the current month
        $startOfMonth = date('Y-m-01');
        $endOfMonth = date('Y-m-t');

        $expenses = Expense::where('mess_id', $mess->id)
            ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
            ->with(['category', 'buyer'])
            ->orderBy('expense_date', 'desc')
            ->get();

        // 3. Fetch active members for "paid_by" dropdown
        $members = Member::where('mess_id', $mess->id)
            ->where('status', 'active')
            ->get();

        // 4. Calculate metrics
        $totalExpenses = $expenses->sum('amount');
        
        $bazaarExpenses = $expenses->filter(function ($e) {
            return $e->category && $e->category->slug === 'daily-bazaar';
        })->sum('amount');

        $otherExpenses = $totalExpenses - $bazaarExpenses;

        return view('expenses.index', compact(
            'expenses', 
            'categories', 
            'members', 
            'totalExpenses', 
            'bazaarExpenses', 
            'otherExpenses'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $validated = $request->validate([
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:500'],
            'paid_by' => ['required', 'exists:members,id'],
        ]);

        // Validate category belongs to the mess
        $category = ExpenseCategory::findOrFail($validated['expense_category_id']);
        if ($category->mess_id !== $mess->id) {
            abort(403, 'Unauthorized.');
        }

        // Validate member belongs to the mess
        $member = Member::findOrFail($validated['paid_by']);
        if ($member->mess_id !== $mess->id) {
            abort(403, 'Unauthorized.');
        }

        Expense::create([
            'mess_id' => $mess->id,
            'expense_category_id' => $validated['expense_category_id'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'],
            'paid_by' => $validated['paid_by'],
        ]);

        ActivityLog::log($mess->id, 'expense_recorded', "Recorded expense of BDT " . number_format($validated['amount'], 2) . " for category '{$category->name}'.");

        return redirect()->route('expenses.index')->with('success', 'Expense recorded successfully.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $slug = Str::slug($validated['name']);

        // Check if category already exists for this mess
        $exists = ExpenseCategory::where('mess_id', $mess->id)
            ->where('slug', $slug)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Category already exists.');
        }

        ExpenseCategory::create([
            'mess_id' => $mess->id,
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        ActivityLog::log($mess->id, 'expense_category_added', "Expense category '{$validated['name']}' was added.");

        return redirect()->route('expenses.index')->with('success', 'Expense category created successfully.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        if ($expense->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        $expense->delete();

        ActivityLog::log($expense->mess_id, 'expense_deleted', "Deleted expense of BDT " . number_format($expense->amount, 2) . ".");

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
    }
}
