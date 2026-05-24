<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load('mess');
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        return view('mess.settings', compact('mess'));
    }

    public function update(MessUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $mess->update($request->validated());

        return redirect()->route('mess.settings')->with('success', 'Mess settings updated successfully.');
    }
}
