<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\MealEntry;
use App\Models\Member;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MealController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $date = $request->input('date', date('Y-m-d'));

        // Retrieve or create the meal sheet for this date
        $meal = DB::transaction(function () use ($mess, $date) {
            $mealSheet = Meal::firstOrCreate(
                ['mess_id' => $mess->id, 'date' => $date],
                ['status' => 'open']
            );

            // Populate default meal entries (1.0 breakfast/lunch/dinner) for active members in bulk
            $activeMembers = Member::where('mess_id', $mess->id)
                ->where('status', 'active')
                ->get();

            $existingMemberIds = MealEntry::where('meal_id', $mealSheet->id)
                ->pluck('member_id')
                ->toArray();

            $newEntries = [];
            foreach ($activeMembers as $member) {
                if (!in_array($member->id, $existingMemberIds)) {
                    $newEntries[] = [
                        'meal_id' => $mealSheet->id,
                        'member_id' => $member->id,
                        'breakfast' => 1.0,
                        'lunch' => 1.0,
                        'dinner' => 1.0,
                        'guest_breakfast' => 0.0,
                        'guest_lunch' => 0.0,
                        'guest_dinner' => 0.0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if (!empty($newEntries)) {
                MealEntry::insert($newEntries);
            }

            return $mealSheet;
        });

        // Load meal entries with member profiles
        $meal->load(['mealEntries.member' => function ($query) {
            $query->withTrashed(); // Load soft-deleted members in logs if necessary
        }]);

        return view('meals.index', compact('meal', 'date'));
    }

    public function update(Request $request, Meal $meal): RedirectResponse
    {
        if ($meal->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        if ($meal->status === 'closed') {
            return redirect()->back()->with('error', 'Cannot update. This meal sheet is locked.');
        }

        $validated = $request->validate([
            'entries' => ['required', 'array'],
            'entries.*.breakfast' => ['required', 'numeric', 'min:0', 'max:99'],
            'entries.*.lunch' => ['required', 'numeric', 'min:0', 'max:99'],
            'entries.*.dinner' => ['required', 'numeric', 'min:0', 'max:99'],
            'entries.*.guest_breakfast' => ['required', 'numeric', 'min:0', 'max:99'],
            'entries.*.guest_lunch' => ['required', 'numeric', 'min:0', 'max:99'],
            'entries.*.guest_dinner' => ['required', 'numeric', 'min:0', 'max:99'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['entries'] as $entryId => $data) {
                MealEntry::where('id', $entryId)->update($data);
            }
        });

        ActivityLog::log($meal->mess_id, 'meal_updated', "Daily meals sheet for date '{$meal->date}' was updated.");

        return redirect()->route('meals.index', ['date' => $meal->date])->with('success', 'Meal sheet updated successfully.');
    }

    public function toggleStatus(Meal $meal): RedirectResponse
    {
        if ($meal->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized.');
        }

        $newStatus = $meal->status === 'open' ? 'closed' : 'open';
        $meal->update(['status' => $newStatus]);

        $statusMsg = $newStatus === 'closed' ? 'locked' : 'unlocked';
        
        ActivityLog::log($meal->mess_id, 'meal_locked', "Daily meals sheet for date '{$meal->date}' was {$statusMsg}.");

        return redirect()->route('meals.index', ['date' => $meal->date])->with('success', "Meal sheet has been {$statusMsg} successfully.");
    }
}
