<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Account Access</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:Arial,sans-serif; background-color:#F1F5F9; color:#1e293b; }
        .wrapper { max-width:600px; margin:2rem auto; background:#ffffff; border-radius:0.75rem; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.08); }
        .header { background-color:#0A1F44; padding:2rem 2.5rem; text-align:center; }
        .header h1 { color:#ffffff; font-size:1.1rem; font-weight:700; margin:0.75rem 0 0.25rem; }
        .header p { color:rgba(255,255,255,0.65); font-size:0.8rem; }
        .body { padding:2rem 2.5rem; }
        .greeting { font-size:1rem; font-weight:600; color:#0A1F44; margin-bottom:0.75rem; }
        .intro { font-size:0.875rem; color:#475569; line-height:1.7; margin-bottom:1.5rem; }
        .badge-box { background:#F8FAFC; border:1px solid #E2E8F0; border-radius:0.5rem; padding:1.25rem 1.5rem; margin-bottom:1.5rem; display:flex; justify-content:space-between; align-items:center; }
        .badge-box .label { font-size:0.8rem; color:#64748B; font-weight:500; }
        .badge-box .value { font-size:1rem; font-weight:700; color:#0A1F44; font-family:'Courier New',monospace; background:#EFF6FF; padding:0.3rem 0.875rem; border-radius:0.25rem; letter-spacing:0.06em; }
        .cta-box { background:#F0FDF4; border:1px solid #BBF7D0; border-radius:0.5rem; padding:1.25rem 1.5rem; margin-bottom:1.5rem; }
        .cta-box p { font-size:0.8rem; color:#166534; line-height:1.6; margin-bottom:0.875rem; }
        .cta-btn { display:block; text-align:center; background-color:#0A1F44; color:#ffffff; text-decoration:none; padding:0.875rem 1.5rem; border-radius:0.5rem; font-size:0.9rem; font-weight:600; }
        .expiry { font-size:0.75rem; color:#94A3B8; text-align:center; margin-top:0.5rem; }
        .steps { margin-bottom:1.5rem; }
        .steps h3 { font-size:0.8rem; font-weight:700; color:#374151; margin-bottom:0.75rem; }
        .step { display:flex; gap:0.75rem; align-items:flex-start; margin-bottom:0.625rem; }
        .step-num { background:#0A1F44; color:#fff; width:1.25rem; height:1.25rem; border-radius:9999px; font-size:0.7rem; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:0.1rem; }
        .step p { font-size:0.8rem; color:#475569; line-height:1.5; margin:0; }
        .warning { background:#FFF7ED; border:1px solid #FED7AA; border-radius:0.5rem; padding:1rem 1.25rem; }
        .warning p { font-size:0.8rem; color:#92400E; line-height:1.6; }
        .footer { background:#F8FAFC; border-top:1px solid #E2E8F0; padding:1.25rem 2.5rem; text-align:center; }
        .footer p { font-size:0.75rem; color:#94A3B8; line-height:1.6; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        <h1>Kogi State Cybercrime Investigation System</h1>
        <p>Law Enforcement Division — Account Activation</p>
    </div>

    <div class="body">
        <p class="greeting">Dear {{ $name }},</p>
        <p class="intro">
            Your account has been created on the <strong>Kogi State Cybercrime Investigation System</strong>
            with the role of <strong>{{ $role }}</strong>.
            Your badge number is your permanent login identifier — keep it safe.
        </p>

        <div class="badge-box">
            <span class="label">Your Badge Number</span>
            <span class="value">{{ $badgeNumber }}</span>
        </div>

        <div class="steps">
            <h3>To activate your account:</h3>
            <div class="step">
                <div class="step-num">1</div>
                <p>Click the <strong>Activate Account</strong> button below.</p>
            </div>
            <div class="step">
                <div class="step-num">2</div>
                <p>You will be taken to a secure page to <strong>create your own password</strong>. No one else will know it.</p>
            </div>
            <div class="step">
                <div class="step-num">3</div>
                <p>After setting your password, log in using your <strong>badge number</strong> and the password you just created.</p>
            </div>
        </div>

        <div class="cta-box">
            <p>This is your one-time secure activation link. It expires in <strong>24 hours</strong> and can only be used once.</p>
            <a href="{{ $setupUrl }}" class="cta-btn">Activate Account &amp; Set Password</a>
            <p class="expiry">Link expires {{ now()->addHours(24)->format('D, d M Y \a\t H:i') }}</p>
        </div>

        <div class="warning">
            <p>
                <strong>Security Notice:</strong> Never share this email or your badge number with anyone.
                If you did not expect this message, contact your system administrator immediately.
                This link will become invalid after use.
            </p>
        </div>
    </div>

    <div class="footer">
        <p>
            Kogi State Cybercrime Investigation System &mdash; Law Enforcement Division<br>
            This is an automated message. Do not reply to this email.
        </p>
    </div>
</div>
</body>
</html>
