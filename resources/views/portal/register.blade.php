<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account – Kogi State Cybercrime Investigation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { min-height:100vh; font-family:'Inter',sans-serif; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:2rem 1rem; background-image:linear-gradient(rgba(10,31,68,0.88),rgba(10,31,68,0.92)),url('{{ asset('images/cybercrime-background.webp') }}'); background-size:cover; background-position:center; background-attachment:fixed; }
        .top-bar { width:100%; max-width:520px; display:flex; align-items:center; gap:0.75rem; margin-bottom:1.25rem; }
        .top-bar img { width:56px; height:56px; object-fit:contain; filter:drop-shadow(0 2px 6px rgba(0,0,0,0.4)); }
        .top-bar-text h1 { font-size:0.9rem; font-weight:700; color:#fff; }
        .top-bar-text p { font-size:0.72rem; color:rgba(255,255,255,0.55); }
        .card { background:#fff; border-radius:0.625rem; width:100%; max-width:520px; box-shadow:0 24px 64px rgba(0,0,0,0.35); overflow:hidden; }
        .card-header { background:#0A1F44; padding:1.25rem 2rem; border-bottom:3px solid #1E88E5; }
        .card-header h2 { font-size:0.95rem; font-weight:700; color:#fff; margin:0 0 0.15rem; }
        .card-header p { font-size:0.75rem; color:rgba(255,255,255,0.6); margin:0; }
        .card-body { padding:1.75rem 2rem; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
        .form-group { margin-bottom:1rem; }
        .notice { background:#EFF6FF; border:1px solid #BFDBFE; border-radius:0.5rem; padding:0.875rem 1rem; font-size:0.78rem; color:#1E40AF; line-height:1.6; margin-bottom:1.25rem; }
        .card-footer { background:#F8FAFC; border-top:1px solid #E2E8F0; padding:1rem 2rem; text-align:center; font-size:0.78rem; color:#64748B; }
        .card-footer a { color:#0A1F44; font-weight:600; text-decoration:none; }
        .card-footer a:hover { text-decoration:underline; }
        @media(max-width:480px) { .form-row { grid-template-columns:1fr; } }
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
            <h2>Create an Account</h2>
            <p>Register to report a cybercrime or track an existing complaint</p>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-error" style="margin-bottom:1rem;">{{ $errors->first() }}</div>
            @endif

            <div class="notice">
                Your information is protected and will only be used for the purpose of investigating your complaint.
            </div>

            <form method="POST" action="{{ route('portal.register.post') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name <span style="color:#DC2626;">*</span></label>
                        <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}" placeholder="Your full name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="08012345678">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span style="color:#DC2626;">*</span></label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="your@email.com" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Password <span style="color:#DC2626;">*</span></label>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Min. 8 characters" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm Password <span style="color:#DC2626;">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Repeat password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:0.7rem;margin-top:0.25rem;">
                    Create Account
                </button>
            </form>
        </div>
        <div class="card-footer">
            Already have an account? <a href="{{ route('portal.login') }}">Log in here</a>
        </div>
    </div>
</body>
</html>
