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
        .form-group { margin-bottom:1rem; }
        .rules { margin-top:0.5rem; padding-left:0; list-style:none; }
        .rules li { font-size:0.75rem; color:#94A3B8; margin-bottom:0.2rem; }
        .footer { text-align:center; margin-top:1rem; font-size:0.75rem; color:#94A3B8; }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0A1F44" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        <h1>Set Your Password</h1>
        <p>Create a secure password to activate your account</p>
    </div>

    @if($errors->any())
        <div class="alert alert-error" style="margin-bottom:1rem;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('set-password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="form-group">
            <label class="form-label">New Password <span style="color:#DC2626;">*</span></label>
            <input type="password" name="password" class="form-input" placeholder="Min. 8 characters" required autofocus>
            <ul class="rules">
                <li>&#8226; At least 8 characters</li>
                <li>&#8226; At least one uppercase letter (A–Z)</li>
                <li>&#8226; At least one number (0–9)</li>
            </ul>
        </div>
        <div class="form-group">
            <label class="form-label">Confirm Password <span style="color:#DC2626;">*</span></label>
            <input type="password" name="password_confirmation" class="form-input" placeholder="Repeat your password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:0.65rem;font-size:0.95rem;margin-top:0.25rem;">
            Activate Account
        </button>
    </form>

    <div class="footer">Kogi State Government &mdash; Law Enforcement Division</div>
</div>
</body>
</html>
