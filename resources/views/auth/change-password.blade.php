<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Your Password – Kogi State Cybercrime Investigation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { margin:0; display:flex; min-height:100vh; align-items:center; justify-content:center; background-color:#0A1F44; font-family:'Inter',sans-serif; }
        .card { background:#fff; border-radius:0.75rem; padding:2rem; width:100%; max-width:26rem; box-shadow:0 20px 60px rgba(0,0,0,0.3); }
        .card-header { text-align:center; margin-bottom:1.75rem; }
        .card-header svg { margin:0 auto 0.75rem; display:block; }
        .card-header h1 { font-size:1.1rem; font-weight:700; color:#0A1F44; margin:0 0 0.375rem; }
        .card-header p { font-size:0.8rem; color:#64748B; margin:0; line-height:1.5; }
        .notice { background:#EFF6FF; border:1px solid #BFDBFE; border-radius:0.5rem; padding:0.875rem 1rem; margin-bottom:1.25rem; }
        .notice p { font-size:0.8rem; color:#1D4ED8; margin:0; line-height:1.5; }
        .form-group { margin-bottom:1rem; }
        .rules { margin-top:0.375rem; }
        .rules li { font-size:0.75rem; color:#94A3B8; list-style:none; padding:0; display:flex; align-items:center; gap:0.3rem; }
        .footer { text-align:center; margin-top:1rem; font-size:0.75rem; color:#94A3B8; }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0A1F44" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        <h1>Set Your Password</h1>
        <p>You must set a new password before accessing the system</p>
    </div>

    <div class="notice">
        <p>
            <strong>Welcome, {{ auth()->user()->name }}.</strong><br>
            Your account is active. Please create a secure password to continue.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-error" style="margin-bottom:1rem;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="password">New Password</label>
            <input type="password" id="password" name="password" class="form-input" placeholder="Min. 8 characters" required autofocus>
            <ul class="rules" style="margin-top:0.5rem;">
                <li>&#8226; At least 8 characters</li>
                <li>&#8226; At least one uppercase letter</li>
                <li>&#8226; At least one number</li>
            </ul>
        </div>
        <div class="form-group">
            <label class="form-label" for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Repeat your password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:0.65rem 1rem;font-size:0.95rem;margin-top:0.25rem;">
            Set Password & Continue
        </button>
    </form>

    <div class="footer">
        Kogi State Government &mdash; Law Enforcement Division
    </div>
</div>
</body>
</html>
