@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $complaint->complaint_number }}</h1>
        <p class="page-subtitle">{{ $complaint->title }}</p>
    </div>
    <div style="display:flex;align-items:center;gap:0.75rem;">
        <span class="badge {{ $complaint->statusColor }}" style="font-size:0.825rem;padding:0.35rem 0.875rem;">{{ $complaint->status }}</span>
        <a href="{{ route('complaints.index') }}" class="btn btn-outline">Back to List</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 380px;gap:1.5rem;align-items:start;" class="complaint-grid">

    {{-- Left: complaint details --}}
    <div style="display:flex;flex-direction:column;gap:1.5rem;">

        {{-- Complainant --}}
        <div class="card" style="padding:1.5rem;">
            <h3 class="section-label">Complainant</h3>
            <div style="display:flex;align-items:center;gap:0.75rem;margin-top:1rem;">
                <div class="avatar">{{ strtoupper(substr($complaint->complainant->name,0,1)) }}</div>
                <div>
                    <p style="font-size:0.9rem;font-weight:600;color:#1e293b;margin:0;">{{ $complaint->complainant->name }}</p>
                    <p style="font-size:0.78rem;color:#64748B;margin:0.1rem 0 0;">{{ $complaint->complainant->email }}</p>
                    @if($complaint->complainant->phone)
                    <p style="font-size:0.78rem;color:#64748B;margin:0.1rem 0 0;">{{ $complaint->complainant->phone }}</p>
                    @endif
                </div>
                <span style="margin-left:auto;font-size:0.72rem;color:#94A3B8;">Registered {{ $complaint->complainant->created_at->format('d M Y') }}</span>
            </div>
        </div>

        {{-- Incident details --}}
        <div class="card" style="padding:1.5rem;">
            <h3 class="section-label">Incident Details</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1rem;">
                <div><p class="detail-label">Type</p><p class="detail-value">{{ $complaint->type }}</p></div>
                <div><p class="detail-label">Date Submitted</p><p class="detail-value">{{ $complaint->created_at->format('d M Y, H:i') }}</p></div>
                @if($complaint->amount_lost)
                <div><p class="detail-label">Amount Lost</p><p class="detail-value" style="color:#DC2626;font-weight:700;">₦{{ number_format($complaint->amount_lost, 2) }}</p></div>
                @endif
            </div>
            <div style="margin-top:1.25rem;">
                <p class="detail-label">Description</p>
                <p style="font-size:0.875rem;color:#475569;line-height:1.75;white-space:pre-wrap;margin:0.35rem 0 0;">{{ $complaint->description }}</p>
            </div>
        </div>

        {{-- Suspect info --}}
        @if($complaint->suspect_name || $complaint->suspect_email || $complaint->suspect_phone)
        <div class="card" style="padding:1.5rem;">
            <h3 class="section-label">Suspect Information</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-top:1rem;">
                @if($complaint->suspect_name)
                <div><p class="detail-label">Name / Alias</p><p class="detail-value">{{ $complaint->suspect_name }}</p></div>
                @endif
                @if($complaint->suspect_email)
                <div><p class="detail-label">Email</p><p class="detail-value">{{ $complaint->suspect_email }}</p></div>
                @endif
                @if($complaint->suspect_phone)
                <div><p class="detail-label">Phone</p><p class="detail-value">{{ $complaint->suspect_phone }}</p></div>
                @endif
            </div>
        </div>
        @endif

        {{-- Evidence --}}
        <div class="card" style="padding:1.5rem;">
            <h3 class="section-label">Submitted Evidence ({{ $complaint->evidence->count() }} file(s))</h3>
            @if($complaint->evidence->isEmpty())
                <p style="font-size:0.825rem;color:#94A3B8;margin:1rem 0 0;">No files submitted.</p>
            @else
            <div style="display:flex;flex-direction:column;gap:0.5rem;margin-top:1rem;">
                @foreach($complaint->evidence as $ev)
                <div style="display:flex;align-items:center;gap:0.75rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:0.5rem;padding:0.75rem 1rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <span style="font-size:0.8rem;color:#374151;flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $ev->file_name }}</span>
                    <span style="font-size:0.72rem;color:#94A3B8;">{{ $ev->fileSizeFormatted }}</span>
                    <a href="{{ route('complaints.evidence.download', $ev->id) }}" class="btn btn-ghost" style="padding:0.2rem 0.6rem;font-size:0.72rem;">Download</a>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- Right: actions panel --}}
    <div style="display:flex;flex-direction:column;gap:1.25rem;position:sticky;top:1.5rem;">

        {{-- Convert to Case --}}
        <div class="card" style="padding:1.5rem;">
            <h3 class="section-label" style="margin-bottom:0.75rem;">Formal Investigation</h3>
            @if($complaint->case_id)
                <div style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:0.5rem;padding:0.875rem 1rem;margin-bottom:0.875rem;">
                    <p style="font-size:0.78rem;color:#166534;margin:0 0 0.5rem;">This complaint has been converted to a formal case.</p>
                    <a href="{{ route('cases.show', $complaint->case_id) }}" class="btn btn-primary" style="width:100%;justify-content:center;font-size:0.825rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                        View Case
                    </a>
                </div>
            @else
                <p style="font-size:0.78rem;color:#64748B;line-height:1.6;margin:0 0 0.875rem;">
                    Convert this complaint into a formal investigation case. The complaint details will be pre-filled into the new case.
                </p>
                <form method="POST" action="{{ route('complaints.convert-to-case', $complaint->id) }}"
                      onsubmit="return confirm('Convert this complaint into a formal case? This cannot be undone.');">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                        Convert to Formal Case
                    </button>
                </form>
            @endif
        </div>

        <div class="card" style="padding:1.5rem;">
            <h3 class="section-label" style="margin-bottom:1.25rem;">Update Complaint</h3>
            <form method="POST" action="{{ route('complaints.update', $complaint->id) }}">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(['Submitted','Under Review','Assigned','Investigating','Resolved','Closed'] as $s)
                        <option value="{{ $s }}" {{ $complaint->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Assign to Investigator</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">— Unassigned —</option>
                        @foreach($investigators as $inv)
                        <option value="{{ $inv->id }}" {{ $complaint->assigned_to == $inv->id ? 'selected' : '' }}>
                            {{ $inv->name }} ({{ $inv->role }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Internal Notes</label>
                    <textarea name="admin_notes" class="form-textarea" rows="4" placeholder="Notes visible to officers only…">{{ $complaint->admin_notes }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:1rem;">Save Changes</button>
            </form>
        </div>
    </div>

</div>

<style>
    .card { background:#fff; border-radius:0.625rem; box-shadow:0 1px 4px rgba(0,0,0,0.06); }
    .section-label { font-size:0.75rem; font-weight:700; color:#374151; text-transform:uppercase; letter-spacing:0.05em; margin:0; }
    .detail-label { font-size:0.72rem; color:#94A3B8; margin:0 0 0.2rem; }
    .detail-value { font-size:0.875rem; color:#1e293b; margin:0; font-weight:500; }
    @media(max-width:900px) { .complaint-grid { grid-template-columns:1fr !important; } }
</style>
@endsection
