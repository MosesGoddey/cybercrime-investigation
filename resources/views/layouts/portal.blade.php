<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Complaint Portal') – Kogi State Cybercrime Investigation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { margin:0; font-family:'Inter',sans-serif; background:#F1F5F9; min-height:100vh; display:flex; flex-direction:column; }
        .portal-nav { background:#0A1F44; padding:0 2rem; height:64px; display:flex; align-items:center; justify-content:space-between; box-shadow:0 2px 8px rgba(0,0,0,0.2); flex-shrink:0; }
        .portal-nav-brand { display:flex; align-items:center; gap:0.75rem; }
        .portal-nav-brand img { width:36px; height:36px; object-fit:contain; }
        .portal-nav-brand-text { line-height:1.2; }
        .portal-nav-brand-text span { display:block; font-size:0.8rem; font-weight:700; color:#fff; }
        .portal-nav-brand-text small { font-size:0.65rem; color:rgba(255,255,255,0.55); }
        .portal-nav-right { display:flex; align-items:center; gap:1rem; }
        .portal-nav-user { font-size:0.8rem; color:rgba(255,255,255,0.75); }
        .portal-nav-user strong { color:#fff; }
        .portal-nav-logout { font-size:0.78rem; color:rgba(255,255,255,0.6); background:rgba(255,255,255,0.1); border:none; padding:0.35rem 0.875rem; border-radius:0.375rem; cursor:pointer; font-family:'Inter',sans-serif; transition:background 0.15s; }
        .portal-nav-logout:hover { background:rgba(255,255,255,0.2); color:#fff; }
        .portal-banner { background: linear-gradient(135deg,#0A1F44 0%,#1A3A6B 100%); padding:2rem 2rem 1.75rem; color:#fff; }
        .portal-banner h1 { font-size:1.25rem; font-weight:700; margin:0 0 0.25rem; }
        .portal-banner p { font-size:0.825rem; color:rgba(255,255,255,0.65); margin:0; }
        .portal-body { flex:1; max-width:960px; width:100%; margin:0 auto; padding:2rem 1.5rem; }
        .portal-footer { background:#0A1F44; padding:1rem 2rem; text-align:center; font-size:0.72rem; color:rgba(255,255,255,0.4); }
    </style>
</head>
<body>

<nav class="portal-nav">
    <div class="portal-nav-brand">
        <img src="{{ asset('images/kogi-logo.png') }}" alt="Kogi Logo">
        <div class="portal-nav-brand-text">
            <span>Cybercrime Complaint Portal</span>
            <small>Kogi State Law Enforcement Division</small>
        </div>
    </div>
    <div class="portal-nav-right">
        <span class="portal-nav-user">Logged in as <strong>{{ auth()->user()->name }}</strong></span>
        <form method="POST" action="{{ route('portal.logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="portal-nav-logout">Logout</button>
        </form>
    </div>
</nav>

@hasSection('banner')
<div class="portal-banner">
    @yield('banner')
</div>
@endif

<div class="portal-body">
    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:1.25rem;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error" style="margin-bottom:1.25rem;">{{ session('error') }}</div>
    @endif
    @yield('content')
</div>

<footer class="portal-footer">
    2026 &copy; Kogi State Cybercrime Investigation System &mdash; Law Enforcement Division
</footer>
</body>
</html>
