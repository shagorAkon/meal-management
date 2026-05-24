<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Seat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SeatController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'seat_no' => ['required', 'string', 'max:50'],
        ]);

        $room = Room::findOrFail($validated['room_id']);

        // Authorize that the room belongs to the manager's mess
        if ($room->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        Seat::create([
            'room_id' => $room->id,
            'seat_no' => $validated['seat_no'],
            'status' => 'vacant',
        ]);

        return redirect()->route('rooms.index')->with('success', 'Seat added successfully.');
    }

    public function destroy(Seat $seat): RedirectResponse
    {
        $room = $seat->room;

        // Authorize that this seat belongs to the manager's mess
        if (!$room || $room->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        $seat->delete();

        return redirect()->route('rooms.index')->with('success', 'Seat deleted successfully.');
    }
}
