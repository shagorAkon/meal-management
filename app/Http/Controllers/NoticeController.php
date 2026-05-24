<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoticeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $notices = Notice::where('mess_id', $mess->id)
            ->with('creator')
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('notices.index', compact('notices'));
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
            'content' => ['required', 'string'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $notice = Notice::create([
            'mess_id' => $mess->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_pinned' => $request->boolean('is_pinned'),
            'created_by' => $user->id,
        ]);

        ActivityLog::log($mess->id, 'notice_posted', "Notice '{$validated['title']}' was posted.");

        return redirect()->route('notices.index')->with('success', 'Notice posted successfully.');
    }

    public function update(Request $request, Notice $notice): RedirectResponse
    {
        if ($notice->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $notice->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        ActivityLog::log($notice->mess_id, 'notice_updated', "Notice '{$validated['title']}' was updated.");

        return redirect()->route('notices.index')->with('success', 'Notice updated successfully.');
    }

    public function destroy(Notice $notice): RedirectResponse
    {
        if ($notice->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        $notice->delete();

        ActivityLog::log($notice->mess_id, 'notice_deleted', "Notice '{$notice->title}' was deleted.");

        return redirect()->route('notices.index')->with('success', 'Notice deleted successfully.');
    }

    public function togglePin(Notice $notice): RedirectResponse
    {
        if ($notice->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        $notice->update([
            'is_pinned' => !$notice->is_pinned,
        ]);

        $statusMsg = $notice->is_pinned ? 'pinned' : 'unpinned';
        ActivityLog::log($notice->mess_id, 'notice_pinned', "Notice '{$notice->title}' was {$statusMsg}.");

        return redirect()->route('notices.index')->with('success', 'Notice pin status toggled.');
    }
}
