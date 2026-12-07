@extends('layouts.app')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
    <div>
        <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;">Users</h2>
        <p style="font-size:0.875rem;color:#64748B;margin:0;">Manage system users and access control</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add New User
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET">
            <div class="search-wrap" style="max-width:400px;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" class="form-input" placeholder="Search users..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Badge Number</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.625rem;">
                            <div class="avatar" style="width:1.75rem;height:1.75rem;font-size:0.7rem;">{{ $user->initials }}</div>
                            <span style="font-weight:500;font-size:0.875rem;">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:0.875rem;color:#64748B;">{{ $user->email }}</td>
                    <td class="mono">{{ $user->badge_number }}</td>
                    <td><span class="badge badge-secondary">{{ $user->role }}</span></td>
                    <td><span class="badge badge-{{ strtolower($user->status) }}">{{ $user->status }}</span></td>
                    <td>
                        <div style="display:flex;gap:0.25rem;">
                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-ghost btn-sm" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Edit
                            </a>
                            <form method="POST" action="{{ route('users.resend-credentials', $user->id) }}" style="display:inline;" onsubmit="return confirm('Reset {{ addslashes($user->name) }}\'s password to the default \"password\"?');">
                                @csrf
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:#0A1F44;" title="Reset Password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2v6h-6"/><path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M3 22v-6h6"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16"/></svg>
                                    Reset Password
                                </button>
                            </form>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user->id) }}" onsubmit="return confirm('Deactivate this user?');" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:#D97706;" title="Deactivate">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                                    Deactivate
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#94A3B8;padding:2rem;">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $users->links() }}</div>
</div>
@endsection
