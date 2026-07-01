<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Show the login form view
    public function showLoginForm()
    {
        return view('auth.login'); // Looks for resources/views/auth/login.blade.php
    }

    // 2. Process the login submission and redirect based on role
    public function login(Request $request)
    {
        // 1. Validate the form inputs as they come from the blade template
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Build the explicit mapping array for Laravel's authentication driver
        $credentials = [
            'email' => $request->email,
            'password' => $request->password, // Laravel needs the string key named 'password' to run Hash::check()
            'is_active' => true,              // Ensures user must be active to log in
        ];

        // 3. Attempt authentication
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Evaluate role_id and route them to their unique dashboards
            switch ($user->role_id) {
                case 1: // Admin
                    return redirect()->route('admin.dashboard');
                case 2: // Host / Instructor
                    // FIXED: Changed from 'host.dashboard' to match your defined route name 'portal.host'
                    return redirect()->route('portal.host');
                case 3: // Participant / Client
                    // FIXED: Changed from 'participant.dashboard' to match your defined route name 'client.seminars.index'
                    return redirect()->route('client.seminars.index');
                default:
                    Auth::logout();
                    return redirect('/login')->withErrors(['email' => 'Unauthorized account access role.']);
            }
        }

        // Return error if authentication fails
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // 3. Handle logging out
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}