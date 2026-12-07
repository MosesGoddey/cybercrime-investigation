<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Portal Login – Kogi State Cybercrime Investigation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { min-height:100vh; font-family:'Inter',sans-serif; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:2rem 1rem; background-image:linear-gradient(rgba(10,31,68,0.88),rgba(10,31,68,0.92)),url('{{ asset('images/cybercrime-background.webp') }}'); background-size:cover; background-position:center; background-attachment:fixed; }
        .top-bar { width:100%; max-width:480px; display:flex; align-items:center; gap:0.75rem; margin-bottom:1.25rem; }
        .top-bar img { width:56px; height:56px; object-fit:contain; filter:drop-shadow(0 2px 6px rgba(0,0,0,0.4)); }
        .top-bar-text h1 { font-size:0.9rem; font-weight:700; color:#fff; }
        .top-bar-text p { font-size:0.72rem; color:rgba(255,255,255,0.55); }
        .card { background:#fff; border-radius:0.625rem; width:100%; max-width:480px; box-shadow:0 24px 64px rgba(0,0,0,0.35); overflow:hidden; }
        .card-header { background:#0A1F44; padding:1.25rem 2rem; border-bottom:3px solid #1E88E5; }
        .card-header h2 { font-size:0.95rem; font-weight:700; color:#fff; margin:0 0 0.15rem; }
        .card-header p { font-size:0.75rem; color:rgba(255,255,255,0.6); margin:0; }
        .card-body { padding:1.75rem 2rem; }
        .form-group { margin-bottom:1rem; }
        .divider { text-align:center; font-size:0.78rem; color:#94A3B8; margin:1.25rem 0; position:relative; }
        .divider::before, .divider::after { content:''; position:absolute; top:50%; width:42%; height:1px; background:#E2E8F0; }
        .divider::before { left:0; }
        .divider::after { right:0; }
        .card-footer { background:#F8FAFC; border-top:1px solid #E2E8F0; padding:1rem 2rem; text-align:center; font-size:0.78rem; color:#64748B; }
        .card-footer a { color:#0A1F44; font-weight:600; text-decoration:none; }
        .card-footer a:hover { text-decoration:underline; }
        .back-link { display:inline-flex; align-items:center; gap:0.4rem; font-size:0.75rem; color:rgba(255,255,255,0.55); margin-top:1rem; text-decoration:none; }
        .back-link:hover { color:#fff; }
    </style>
</head>
<body>
    <div class="top-bar">
        <img src="{{ asset('images/kogi-logo.png') }}" alt="Kogi Logo">
        <div class="top-bar-text">
            <h1>Cybercrime Complaint Portal</h1>
            <p>Kogi State Law Enforcement Division</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Login to Your Account</h2>
            <p>Enter your registered email and password to continue</p>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-error" style="margin-bottom:1rem;">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('portal.login.post') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="your@email.com" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:0.7rem;margin-top:0.25rem;">
                    Log In
                </button>
            </form>
        </div>
        <div class="card-footer">
            Don't have an account? <a href="{{ route('portal.register') }}">Create one here</a>
        </div>
    </div>

    <a href="{{ route('login') }}" class="back-link">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Officer Login
    </a>
</body>
</html>
