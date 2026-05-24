<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Mess;
use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        $messes = Mess::all();
        return view('auth.register', compact('messes'));
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $role = Role::where('slug', $request->role_slug)->firstOrFail();
        
        $messId = null;

        if ($request->role_slug === 'manager') {
            // Create a new Mess
            $mess = Mess::create([
                'name' => $request->mess_name,
            ]);
            $messId = $mess->id;
        } else {
            // Select existing Mess
            $messId = $request->mess_id;
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
            'mess_id' => $messId,
            'status' => 'active',
        ]);

        // Create Member record linked to user
        if ($messId) {
            Member::create([
                'user_id' => $user->id,
                'mess_id' => $messId,
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'status' => 'active',
            ]);
        }

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registration successful.');
    }
}
