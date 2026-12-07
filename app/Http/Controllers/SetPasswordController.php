<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class SetPasswordController extends Controller
{
    public function showForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        if (!$token || !$email) {
            return redirect()->route('login')->withErrors(['link' => 'Invalid password setup link.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user || !Password::tokenExists($user, $token)) {
            $admins = User::where('role', 'Administrator')->where('status', 'Active')->get(['name', 'email']);
            return view('auth.set-password-expired', compact('admins'));
        }

        return view('auth.set-password', compact('token', 'email'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter and one number.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Password::tokenExists($user, $request->token)) {
            return back()->withErrors(['link' => 'This setup link has expired or already been used. Contact your administrator.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        Password::deleteToken($user);

        return redirect()->route('login')->with('success', 'Password set successfully. You can now log in with your badge number.');
    }
}
