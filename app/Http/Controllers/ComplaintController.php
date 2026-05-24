<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        if ($user->hasPermission('manage_complaints')) {
            $complaints = Complaint::where('mess_id', $mess->id)
                ->with(['filer', 'resolver'])
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $complaints = Complaint::where('mess_id', $mess->id)
                ->where('user_id', $user->id)
                ->with(['filer', 'resolver'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('complaints.index', compact('complaints'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $complaint = Complaint::create([
            'mess_id' => $mess->id,
            'user_id' => $user->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        ActivityLog::log($mess->id, 'complaint_filed', "Complaint '{$validated['title']}' was filed.");

        return redirect()->route('complaints.index')->with('success', 'Complaint submitted successfully.');
    }

    public function updateStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        if ($complaint->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,in_progress,resolved,rejected'],
            'resolution_notes' => ['nullable', 'string'],
        ]);

        $updateData = [
            'status' => $validated['status'],
            'resolution_notes' => $validated['resolution_notes'],
            'resolved_by' => auth()->id(),
        ];

        if (in_array($validated['status'], ['resolved', 'rejected'])) {
            $updateData['resolved_at'] = now();
        } else {
            $updateData['resolved_at'] = null;
        }

        $complaint->update($updateData);

        ActivityLog::log($complaint->mess_id, 'complaint_resolved', "Complaint '{$complaint->title}' status updated to '{$validated['status']}'.");

        return redirect()->route('complaints.index')->with('success', 'Complaint status updated.');
    }

    public function destroy(Complaint $complaint): RedirectResponse
    {
        $user = auth()->user();
        
        if ($complaint->mess_id !== $user->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        if ($user->hasPermission('manage_complaints') || ($complaint->user_id === $user->id && $complaint->status === 'pending')) {
            $complaint->delete();
            
            ActivityLog::log($complaint->mess_id, 'complaint_deleted', "Complaint '{$complaint->title}' was deleted.");
            
            return redirect()->route('complaints.index')->with('success', 'Complaint deleted.');
        }

        abort(403, 'Forbidden: You cannot delete this complaint.');
    }
}
