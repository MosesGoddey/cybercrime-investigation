<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'badge_number' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt(['badge_number' => $request->badge_number, 'password' => $request->password])) {
            $request->session()->regenerate();

            ActivityLog::create([
                'log_id' => 'LOG-' . str_pad(ActivityLog::count() + 1, 3, '0', STR_PAD_LEFT),
                'user_id' => Auth::id(),
                'action' => 'Login',
                'details' => Auth::user()->name . ' logged in',
            ]);

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['badge_number' => 'Invalid badge number or password.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
