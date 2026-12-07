<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Kogi State Cybercrime Investigation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            display: flex;
            flex-direction: column;
        }

        .page-bg {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            background-image: linear-gradient(rgba(10,31,68,0.82), rgba(10,31,68,0.88)), url('{{ asset('images/cybercrime-background.webp') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* Top bar */
        .top-bar {
            width: 100%;
            max-width: 520px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
        .top-bar img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.4));
        }
        .top-bar-text h1 {
            font-size: 0.9rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.3;
        }
        .top-bar-text p {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.6);
        }

        /* Card */
        .login-card {
            background: #ffffff;
            border-radius: 0.625rem;
            width: 100%;
            max-width: 520px;
            box-shadow: 0 24px 64px rgba(0,0,0,0.35);
            overflow: hidden;
        }

        .card-header {
            background: #0A1F44;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border-bottom: 3px solid #1E88E5;
        }
        .card-header svg { flex-shrink: 0; }
        .card-header-text h2 {
            font-size: 1rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 0.15rem;
        }
        .card-header-text p {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.6);
            margin: 0;
        }

        .card-body {
            padding: 2rem;
        }

        .section-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #0A1F44;
            margin-bottom: 1.25rem;
            padding-bottom: 0.625rem;
            border-bottom: 1px solid #E2E8F0;
        }

        .form-group { margin-bottom: 1rem; }

        .card-footer {
            background: #F8FAFC;
            border-top: 1px solid #E2E8F0;
            padding: 1rem 2rem;
            text-align: center;
            font-size: 0.72rem;
            color: #94A3B8;
        }

        @media (max-width: 560px) {
            .card-header { padding: 1.25rem 1.5rem; }
            .card-body { padding: 1.5rem; }
            .card-footer { padding: 0.875rem 1.5rem; }
        }
    </style>
</head>
<body>
<div class="page-bg">

    {{-- Logo bar above card --}}
    <div class="top-bar">
        <img src="{{ asset('images/kogi-logo.png') }}" alt="Kogi State Logo">
        <div class="top-bar-text">
            <h1>Kogi State Government</h1>
            <p>Law Enforcement Division</p>
        </div>
    </div>

    <div class="login-card">

        {{-- Card header --}}
        <div class="card-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <div class="card-header-text">
                <h2>Cybercrime Investigation System</h2>
                <p>Secure Officer Portal — Authorised Personnel Only</p>
            </div>
        </div>

        {{-- Card body --}}
        <div class="card-body">
            <p class="section-title">Login to your account</p>

            @if(session('success'))
                <div class="alert alert-success" style="margin-bottom:1rem;">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error" style="margin-bottom:1rem;">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="badge_number">Badge Number</label>
                    <input type="text" id="badge_number" name="badge_number" class="form-input"
                           value="{{ old('badge_number') }}" placeholder="e.g. KG-ADM-001" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-input"
                           placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary"
                        style="width:100%;justify-content:center;padding:0.7rem 1rem;font-size:0.9rem;margin-top:0.25rem;">
                    Log In to Account
                </button>
            </form>
        </div>

        {{-- Public portal link --}}
        <div style="padding:1rem 2rem;border-top:1px solid #E2E8F0;background:#F8FAFC;">
            <p style="font-size:0.75rem;color:#64748B;margin:0 0 0.625rem;text-align:center;">Are you a member of the public?</p>
            <a href="{{ route('portal.login') }}" class="btn btn-outline" style="width:100%;justify-content:center;font-size:0.825rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Report a Cybercrime / Track Your Complaint
            </a>
        </div>

        {{-- Card footer --}}
        <div class="card-footer">
            2026 &copy; Kogi State Cybercrime Investigation System &mdash; Law Enforcement Division
        </div>

    </div>
</div>
</body>
</html>
