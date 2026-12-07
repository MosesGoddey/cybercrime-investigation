@extends('layouts.app')

@section('content')
<div style="margin-bottom:1.5rem;">
    <a href="{{ route('users.index') }}" style="font-size:0.875rem;color:#64748B;text-decoration:none;display:inline-flex;align-items:center;gap:0.3rem;margin-bottom:0.5rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg> Back to Users
    </a>
    <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0;">Add New User</h2>
</div>

<div style="max-width:580px;">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div style="display:grid;gap:1rem;">
                    <div>
                        <label class="form-label">Full Name <span style="color:#DC2626;">*</span></label>
                        <input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="e.g. DSP Adamu Ibrahim" required>
                        @error('name')<p style="color:#DC2626;font-size:0.8rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div>
                            <label class="form-label">Email Address <span style="color:#DC2626;">*</span></label>
                            <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="officer@kogi.gov.ng" required>
                            @error('email')<p style="color:#DC2626;font-size:0.8rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Badge Number <span style="color:#DC2626;">*</span></label>
                            <input type="text" name="badge_number" class="form-input" value="{{ old('badge_number') }}" placeholder="e.g. KG-INV-006" required>
                            @error('badge_number')<p style="color:#DC2626;font-size:0.8rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Role <span style="color:#DC2626;">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="">Select role</option>
                            @foreach(['Administrator','Investigator','Analyst','Supervisor'] as $r)
                            <option value="{{ $r }}" {{ old('role')==$r?'selected':'' }}>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:0.5rem;padding:0.875rem 1rem;">
                        <p style="font-size:0.8rem;color:#1D4ED8;margin:0;">
                            <strong>Default password is "password".</strong> The user will log in with their badge number and this default password. They will be prompted to change it immediately on first login.
                        </p>
                    </div>
                    <div style="display:flex;gap:0.75rem;justify-content:flex-end;">
                        <a href="{{ route('users.index') }}" class="btn btn-outline">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
