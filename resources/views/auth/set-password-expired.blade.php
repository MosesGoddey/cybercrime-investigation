<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Expired – Kogi State Cybercrime Investigation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { margin:0; display:flex; min-height:100vh; align-items:center; justify-content:center; background-color:#0A1F44; font-family:'Inter',sans-serif; }
        .card { background:#fff; border-radius:0.75rem; padding:2.5rem 2rem; width:100%; max-width:28rem; box-shadow:0 20px 60px rgba(0,0,0,0.3); text-align:center; }
        .contact-box { background:#F8FAFC; border:1px solid #E2E8F0; border-radius:0.5rem; padding:1rem 1.25rem; margin:1.25rem 0; text-align:left; }
        .contact-box h3 { font-size:0.75rem; font-weight:700; color:#374151; text-transform:uppercase; letter-spacing:0.05em; margin:0 0 0.75rem; }
        .contact-item { display:flex; align-items:center; gap:0.625rem; padding:0.5rem 0; border-bottom:1px solid #F1F5F9; }
        .contact-item:last-child { border-bottom:none; padding-bottom:0; }
        .contact-item svg { flex-shrink:0; color:#64748B; }
        .contact-item-info { min-width:0; }
        .contact-item-name { font-size:0.8rem; font-weight:600; color:#0A1F44; }
        .contact-item-email { font-size:0.75rem; color:#64748B; word-break:break-all; }
    </style>
</head>
<body>
<div class="card">
    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 1rem;display:block;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <h2 style="font-size:1.1rem;font-weight:700;color:#0A1F44;margin:0 0 0.5rem;">Link Expired or Already Used</h2>
    <p style="font-size:0.875rem;color:#64748B;line-height:1.6;margin:0;">
        This password setup link has expired (valid for 24 hours) or has already been used.
        Contact a system administrator below to request a new activation link.
    </p>

    @if(isset($admins) && $admins->isNotEmpty())
    <div class="contact-box">
        <h3>System Administrators</h3>
        @foreach($admins as $admin)
        <div class="contact-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <div class="contact-item-info">
                <div class="contact-item-name">{{ $admin->name }}</div>
                <a href="mailto:{{ $admin->email }}" class="contact-item-email">{{ $admin->email }}</a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p style="font-size:0.8rem;color:#64748B;margin:1rem 0;background:#F8FAFC;padding:0.875rem;border-radius:0.5rem;border:1px solid #E2E8F0;">
        No administrator contact details available. Please reach out to your department supervisor.
    </p>
    @endif

    <a href="{{ route('login') }}" class="btn btn-primary" style="display:inline-flex;justify-content:center;">Back to Login</a>
</div>
</body>
</html>
