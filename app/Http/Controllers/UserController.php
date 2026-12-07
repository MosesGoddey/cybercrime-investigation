<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('badge_number', 'like', "%$s%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'badge_number' => 'required|string|unique:users,badge_number',
            'role'         => 'required|in:Administrator,Investigator,Analyst,Supervisor',
        ]);

        $user = User::create([
            'name'                 => $request->name,
            'email'                => $request->email,
            'badge_number'         => $request->badge_number,
            'role'                 => $request->role,
            'status'               => 'Active',
            'password'             => Hash::make('password'),
            'must_change_password' => true,
        ]);

        ActivityLog::create([
            'log_id'   => 'LOG-' . str_pad(ActivityLog::count() + 1, 3, '0', STR_PAD_LEFT),
            'user_id'  => Auth::id(),
            'action'   => 'User Created',
            'details'  => 'Created user ' . $user->name,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User created. They can log in with badge number "' . $user->badge_number . '" and the default password "password". They will be prompted to change it on first login.');
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $id,
            'badge_number' => 'required|string|unique:users,badge_number,' . $id,
            'role'         => 'required|in:Administrator,Investigator,Analyst,Supervisor',
            'status'       => 'required|in:Active,Inactive',
        ]);

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function resendCredentials(string $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'password'             => Hash::make('password'),
            'must_change_password' => true,
        ]);

        return back()->with('success', $user->name . '\'s password has been reset to "password". They will be prompted to change it on next login.');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'Inactive']);
        return back()->with('success', 'User deactivated.');
    }

    public function show(string $id)
    {
        return redirect()->route('users.index');
    }
}
