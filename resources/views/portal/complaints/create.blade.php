@extends('layouts.portal')

@section('title', 'Report a Cybercrime')

@section('banner')
    <h1>Report a Cybercrime</h1>
    <p>Fill in the form below with as much detail as possible. All information is treated confidentially.</p>
@endsection

@section('content')
<form method="POST" action="{{ route('portal.complaints.store') }}" enctype="multipart/form-data">
@csrf

{{-- Section 1: Incident Details --}}
<div class="card" style="margin-bottom:1.5rem;padding:1.75rem 2rem;">
    <h3 style="font-size:0.875rem;font-weight:700;color:#0A1F44;margin:0 0 1.25rem;padding-bottom:0.75rem;border-bottom:1px solid #E2E8F0;">
        1. Incident Details
    </h3>
    <div class="form-group">
        <label class="form-label" for="title">Complaint Title <span style="color:#DC2626;">*</span></label>
        <input type="text" id="title" name="title" class="form-input" value="{{ old('title') }}"
               placeholder="e.g. I was defrauded of ₦500,000 through a fake investment platform" required>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;" class="form-row-2">
        <div class="form-group">
            <label class="form-label" for="type">Type of Cybercrime <span style="color:#DC2626;">*</span></label>
            <select id="type" name="type" class="form-select" required>
                <option value="">-- Select type --</option>
                @foreach(['Online Fraud','Identity Theft','Romance Scam','Investment Scam','Phishing','Cyberbullying','Hacking','Data Breach','Other'] as $t)
                    <option value="{{ $t }}" {{ old('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="amount_lost">Amount Lost (₦)</label>
            <input type="number" id="amount_lost" name="amount_lost" class="form-input" value="{{ old('amount_lost') }}"
                   placeholder="e.g. 500000" min="0" step="0.01">
        </div>
    </div>
    <div class="form-group" style="margin-bottom:0;">
        <label class="form-label" for="description">Description <span style="color:#DC2626;">*</span></label>
        <textarea id="description" name="description" class="form-textarea" rows="6"
                  placeholder="Describe in detail what happened, when it happened, how you were contacted, what you lost, etc." required>{{ old('description') }}</textarea>
        <p style="font-size:0.72rem;color:#94A3B8;margin-top:0.35rem;">Minimum 20 characters. The more detail you provide, the faster we can investigate.</p>
    </div>
</div>

{{-- Section 2: Suspect Information --}}
<div class="card" style="margin-bottom:1.5rem;padding:1.75rem 2rem;">
    <h3 style="font-size:0.875rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;padding-bottom:0.75rem;border-bottom:1px solid #E2E8F0;">
        2. Suspect Information <span style="font-weight:400;color:#94A3B8;font-size:0.78rem;">(optional — provide if known)</span>
    </h3>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-top:1.25rem;" class="form-row-3">
        <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="suspect_name">Suspect Name / Alias</label>
            <input type="text" id="suspect_name" name="suspect_name" class="form-input" value="{{ old('suspect_name') }}" placeholder="Name or alias used">
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="suspect_email">Suspect Email</label>
            <input type="email" id="suspect_email" name="suspect_email" class="form-input" value="{{ old('suspect_email') }}" placeholder="email@example.com">
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="suspect_phone">Suspect Phone</label>
            <input type="tel" id="suspect_phone" name="suspect_phone" class="form-input" value="{{ old('suspect_phone') }}" placeholder="Phone number used">
        </div>
    </div>
</div>

{{-- Section 3: Evidence --}}
<div class="card" style="margin-bottom:1.5rem;padding:1.75rem 2rem;">
    <h3 style="font-size:0.875rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;padding-bottom:0.75rem;border-bottom:1px solid #E2E8F0;">
        3. Supporting Evidence <span style="font-weight:400;color:#94A3B8;font-size:0.78rem;">(optional)</span>
    </h3>
    <p style="font-size:0.8rem;color:#64748B;margin:1rem 0 1.25rem;line-height:1.6;">
        Attach screenshots, receipts, chat logs, or any other files that support your complaint. Each file must be under 10 MB.
    </p>
    <div class="upload-area" id="uploadArea">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
        <p style="font-size:0.875rem;font-weight:500;color:#374151;margin:0.5rem 0 0.25rem;">Drop files here or click to browse</p>
        <p style="font-size:0.75rem;color:#94A3B8;margin:0;">Images, PDFs, documents — max 10MB each</p>
        <input type="file" name="evidence[]" id="evidenceInput" multiple style="position:absolute;inset:0;opacity:0;cursor:pointer;">
    </div>
    <div id="fileList" style="margin-top:0.75rem;display:flex;flex-direction:column;gap:0.5rem;"></div>
</div>

{{-- Actions --}}
<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
    <a href="{{ route('portal.dashboard') }}" class="btn btn-outline">Cancel</a>
    <button type="submit" class="btn btn-primary" style="padding:0.7rem 2rem;">
        Submit Complaint
    </button>
</div>

</form>

<style>
    .card { background:#fff; border-radius:0.625rem; box-shadow:0 1px 4px rgba(0,0,0,0.06); }
    .upload-area { position:relative; border:2px dashed #CBD5E1; border-radius:0.5rem; padding:2rem; text-align:center; transition:border-color 0.15s; }
    .upload-area:hover { border-color:#0A1F44; }
    .file-item { display:flex; align-items:center; gap:0.625rem; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:0.375rem; padding:0.5rem 0.75rem; font-size:0.78rem; color:#374151; }
    .file-item svg { flex-shrink:0; color:#64748B; }
    @media(max-width:600px) {
        .form-row-2, .form-row-3 { grid-template-columns:1fr !important; }
    }
</style>

<script>
document.getElementById('evidenceInput').addEventListener('change', function () {
    const list = document.getElementById('fileList');
    list.innerHTML = '';
    Array.from(this.files).forEach(file => {
        const size = file.size > 1048576 ? (file.size/1048576).toFixed(1)+' MB' : (file.size/1024).toFixed(1)+' KB';
        list.innerHTML += `<div class="file-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span>${file.name}</span>
            <span style="margin-left:auto;color:#94A3B8;">${size}</span>
        </div>`;
    });
});
</script>
@endsection
