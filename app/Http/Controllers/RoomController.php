<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        // Fetch rooms with seats and their active member
        $rooms = Room::where('mess_id', $mess->id)
            ->with(['seats.activeMember'])
            ->get();

        return view('rooms.index', compact('rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $validated = $request->validate([
            'room_no' => ['required', 'string', 'max:50'],
        ]);

        Room::create([
            'mess_id' => $mess->id,
            'room_no' => $validated['room_no'],
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        // Authorize that this room belongs to the user's mess
        if ($room->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}
