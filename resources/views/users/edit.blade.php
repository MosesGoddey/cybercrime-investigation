@extends('layouts.app')

@section('content')
<div style="margin-bottom:1.5rem;">
    <a href="{{ route('users.index') }}" style="font-size:0.875rem;color:#64748B;text-decoration:none;display:inline-flex;align-items:center;gap:0.3rem;margin-bottom:0.5rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg> Back to Users
    </a>
    <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0;">Edit User – {{ $user->name }}</h2>
</div>

<div style="max-width:580px;">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf @method('PUT')
                <div style="display:grid;gap:1rem;">
                    <div>
                        <label class="form-label">Full Name <span style="color:#DC2626;">*</span></label>
                        <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div>
                            <label class="form-label">Email Address <span style="color:#DC2626;">*</span></label>
                            <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div>
                            <label class="form-label">Badge Number <span style="color:#DC2626;">*</span></label>
                            <input type="text" name="badge_number" class="form-input" value="{{ old('badge_number', $user->badge_number) }}" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div>
                            <label class="form-label">Role <span style="color:#DC2626;">*</span></label>
                            <select name="role" class="form-select" required>
                                @foreach(['Administrator','Investigator','Analyst','Supervisor'] as $r)
                                <option value="{{ $r }}" {{ old('role',$user->role)==$r?'selected':'' }}>{{ $r }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Status <span style="color:#DC2626;">*</span></label>
                            <select name="status" class="form-select" required>
                                @foreach(['Active','Inactive'] as $s)
                                <option value="{{ $s }}" {{ old('status',$user->status)==$s?'selected':'' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div>
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-input" placeholder="Leave blank to keep current">
                        </div>
                        <div>
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-input" placeholder="Repeat new password">
                        </div>
                    </div>
                    <div style="display:flex;gap:0.75rem;justify-content:flex-end;">
                        <a href="{{ route('users.index') }}" class="btn btn-outline">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
