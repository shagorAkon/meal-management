<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Room;
use App\Models\Seat;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $members = Member::where('mess_id', $mess->id)
            ->with(['room', 'seat', 'user'])
            ->get();

        // Fetch vacant seats for member assignment (and also include current member's seat if editing)
        $rooms = Room::where('mess_id', $mess->id)
            ->with(['seats'])
            ->get();

        return view('members.index', compact('members', 'rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'seat_id' => ['nullable', 'exists:seats,id'],
        ]);

        DB::transaction(function () use ($mess, $validated) {
            $seatId = $validated['seat_id'] ?? null;
            $roomId = null;

            if ($seatId) {
                $seat = Seat::findOrFail($seatId);
                $roomId = $seat->room_id;

                // Update seat status to occupied
                $seat->update(['status' => 'occupied']);
            }

            Member::create([
                'mess_id' => $mess->id,
                'room_id' => $roomId,
                'seat_id' => $seatId,
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'status' => 'active',
            ]);
        });

        ActivityLog::log($mess->id, 'member_added', "Member '{$validated['name']}' was added to the mess.");

        return redirect()->route('members.index')->with('success', 'Member added successfully.');
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        if ($member->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'seat_id' => ['nullable', 'exists:seats,id'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]);

        DB::transaction(function () use ($member, $validated) {
            $oldSeatId = $member->seat_id;
            $newSeatId = $validated['seat_id'] ?? null;
            $newStatus = $validated['status'];

            // Handle status change to inactive
            if ($newStatus === 'inactive') {
                // Deactivating member releases their seat
                if ($oldSeatId) {
                    Seat::where('id', $oldSeatId)->update(['status' => 'vacant']);
                }
                $member->update([
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                    'room_id' => null,
                    'seat_id' => null,
                    'status' => 'inactive',
                ]);
            } else {
                // Handle active member seat assignment changes
                $roomId = null;
                if ($newSeatId) {
                    $newSeat = Seat::findOrFail($newSeatId);
                    $roomId = $newSeat->room_id;
                }

                // If seat changed
                if ($oldSeatId !== $newSeatId) {
                    // Release old seat
                    if ($oldSeatId) {
                        Seat::where('id', $oldSeatId)->update(['status' => 'vacant']);
                    }
                    // Occupy new seat
                    if ($newSeatId) {
                        Seat::where('id', $newSeatId)->update(['status' => 'occupied']);
                    }
                }

                $member->update([
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                    'room_id' => $roomId,
                    'seat_id' => $newSeatId,
                    'status' => 'active',
                ]);
            }
        });

        ActivityLog::log($member->mess_id, 'member_updated', "Member '{$validated['name']}' details were updated (Status: {$validated['status']}).");

        return redirect()->route('members.index')->with('success', 'Member details updated successfully.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        if ($member->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        DB::transaction(function () use ($member) {
            $seatId = $member->seat_id;

            // Release seat
            if ($seatId) {
                Seat::where('id', $seatId)->update(['status' => 'vacant']);
            }

            $member->delete();
        });

        ActivityLog::log($member->mess_id, 'member_deleted', "Member '{$member->name}' was deleted from the mess.");

        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }
}
