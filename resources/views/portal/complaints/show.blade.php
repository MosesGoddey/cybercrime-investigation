@extends('layouts.portal')

@section('title', 'Track Complaint – ' . $complaint->complaint_number)

@section('banner')
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
        <div>
            <h1>Complaint Tracking</h1>
            <p>Reference: <strong style="color:#fff;font-family:monospace;">{{ $complaint->complaint_number }}</strong></p>
        </div>
        <span class="badge {{ $complaint->statusColor }}" style="font-size:0.85rem;padding:0.4rem 1rem;">{{ $complaint->status }}</span>
    </div>
@endsection

@section('content')

{{-- Status Timeline --}}
@php
    $steps = ['Submitted','Under Review','Assigned','Investigating','Resolved'];
    $currentIndex = array_search($complaint->status, $steps);
    if ($complaint->status === 'Closed') $currentIndex = count($steps); // beyond all steps
@endphp
<div class="card" style="padding:1.75rem 2rem;margin-bottom:1.5rem;">
    <h3 style="font-size:0.8rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 1.5rem;">Case Progress</h3>
    <div style="display:flex;align-items:flex-start;gap:0;overflow-x:auto;padding-bottom:0.5rem;">
        @foreach($steps as $i => $step)
        @php $done = $i <= $currentIndex; $active = $i === $currentIndex; @endphp
        <div style="flex:1;min-width:90px;text-align:center;position:relative;">
            @if($i < count($steps) - 1)
            <div style="position:absolute;top:14px;left:50%;width:100%;height:2px;background:{{ $done && $i < $currentIndex ? '#0A1F44' : '#E2E8F0' }};z-index:0;"></div>
            @endif
            <div style="width:28px;height:28px;border-radius:50%;background:{{ $done ? '#0A1F44' : '#E2E8F0' }};border:2px solid {{ $done ? '#0A1F44' : '#CBD5E1' }};display:flex;align-items:center;justify-content:center;margin:0 auto;position:relative;z-index:1;">
                @if($done)
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                @else
                    <div style="width:8px;height:8px;border-radius:50%;background:#CBD5E1;"></div>
                @endif
            </div>
            <p style="font-size:0.68rem;color:{{ $done ? '#0A1F44' : '#94A3B8' }};font-weight:{{ $active ? '700' : '500' }};margin:0.5rem 0 0;line-height:1.3;">{{ $step }}</p>
        </div>
        @endforeach
        @if($complaint->status === 'Closed')
        <div style="flex:1;min-width:90px;text-align:center;">
            <div style="width:28px;height:28px;border-radius:50%;background:#DC2626;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </div>
            <p style="font-size:0.68rem;color:#DC2626;font-weight:700;margin:0.5rem 0 0;">Closed</p>
        </div>
        @endif
    </div>

    @if($complaint->case_id)
    <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:0.5rem;padding:0.875rem 1rem;margin-top:1.5rem;font-size:0.8rem;color:#1E40AF;line-height:1.6;">
        <strong>Your complaint has been escalated to a formal investigation.</strong> A dedicated case has been opened and an investigator is handling it.
    </div>
    @elseif($complaint->status === 'Assigned' || $complaint->status === 'Investigating')
    <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:0.5rem;padding:0.875rem 1rem;margin-top:1.5rem;font-size:0.8rem;color:#1E40AF;line-height:1.6;">
        <strong>Your complaint has been assigned to an investigator.</strong> They are reviewing your case. You will be notified of any updates here.
    </div>
    @elseif($complaint->status === 'Resolved')
    <div style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:0.5rem;padding:0.875rem 1rem;margin-top:1.5rem;font-size:0.8rem;color:#166534;line-height:1.6;">
        <strong>Your complaint has been resolved.</strong> The investigation into your case has been completed.
    </div>
    @elseif($complaint->status === 'Closed')
    <div style="background:#FFF7ED;border:1px solid #FED7AA;border-radius:0.5rem;padding:0.875rem 1rem;margin-top:1.5rem;font-size:0.8rem;color:#92400E;line-height:1.6;">
        This complaint has been closed. If you have new information, please submit a new complaint.
    </div>
    @endif
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;" class="detail-grid">

    {{-- Complaint Details --}}
    <div class="card" style="padding:1.75rem 2rem;">
        <h3 style="font-size:0.8rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 1.25rem;">Complaint Details</h3>
        <div style="display:flex;flex-direction:column;gap:0.875rem;">
            <div><p style="font-size:0.72rem;color:#94A3B8;margin:0 0 0.15rem;">Title</p><p style="font-size:0.875rem;font-weight:500;color:#1e293b;margin:0;">{{ $complaint->title }}</p></div>
            <div><p style="font-size:0.72rem;color:#94A3B8;margin:0 0 0.15rem;">Type</p><p style="font-size:0.875rem;color:#1e293b;margin:0;">{{ $complaint->type }}</p></div>
            @if($complaint->amount_lost)
            <div><p style="font-size:0.72rem;color:#94A3B8;margin:0 0 0.15rem;">Amount Lost</p><p style="font-size:0.875rem;font-weight:600;color:#DC2626;margin:0;">₦{{ number_format($complaint->amount_lost, 2) }}</p></div>
            @endif
            <div><p style="font-size:0.72rem;color:#94A3B8;margin:0 0 0.15rem;">Date Submitted</p><p style="font-size:0.875rem;color:#1e293b;margin:0;">{{ $complaint->created_at->format('d M Y, H:i') }}</p></div>
        </div>
    </div>

    {{-- Investigator / Assignment --}}
    <div class="card" style="padding:1.75rem 2rem;">
        <h3 style="font-size:0.8rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 1.25rem;">Assignment</h3>
        @if($complaint->investigator)
        <div style="display:flex;align-items:center;gap:0.75rem;">
            <div style="width:40px;height:40px;border-radius:50%;background:#0A1F44;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.875rem;flex-shrink:0;">
                {{ strtoupper(substr($complaint->investigator->name, 0, 1)) }}
            </div>
            <div>
                <p style="font-size:0.875rem;font-weight:600;color:#1e293b;margin:0;">{{ $complaint->investigator->name }}</p>
                <p style="font-size:0.75rem;color:#64748B;margin:0;">{{ $complaint->investigator->role }}</p>
            </div>
        </div>
        @else
        <div style="text-align:center;padding:1.5rem 0;">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 0.75rem;display:block;"><circle cx="12" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/></svg>
            <p style="font-size:0.8rem;color:#94A3B8;margin:0;">Not yet assigned to an investigator.</p>
        </div>
        @endif
    </div>
</div>

{{-- Description --}}
<div class="card" style="padding:1.75rem 2rem;margin-top:1.5rem;">
    <h3 style="font-size:0.8rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 1rem;">Your Description</h3>
    <p style="font-size:0.875rem;color:#475569;line-height:1.75;white-space:pre-wrap;margin:0;">{{ $complaint->description }}</p>
</div>

{{-- Evidence --}}
@if($complaint->evidence->isNotEmpty())
<div class="card" style="padding:1.75rem 2rem;margin-top:1.5rem;">
    <h3 style="font-size:0.8rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 1rem;">Submitted Evidence ({{ $complaint->evidence->count() }} file(s))</h3>
    <div style="display:flex;flex-direction:column;gap:0.5rem;">
        @foreach($complaint->evidence as $ev)
        <div style="display:flex;align-items:center;gap:0.75rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:0.5rem;padding:0.75rem 1rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span style="font-size:0.8rem;color:#374151;flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $ev->file_name }}</span>
            <span style="font-size:0.72rem;color:#94A3B8;flex-shrink:0;">{{ $ev->fileSizeFormatted }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Add More Evidence --}}
@if(!in_array($complaint->status, ['Resolved','Closed']))
<div class="card" style="padding:1.75rem 2rem;margin-top:1.5rem;">
    <h3 style="font-size:0.8rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 0.5rem;">Add More Evidence</h3>
    <p style="font-size:0.78rem;color:#64748B;margin:0 0 1rem;">Have new screenshots, receipts or documents? Attach them here.</p>
    <form method="POST" action="{{ route('portal.complaints.evidence.add', $complaint->id) }}" enctype="multipart/form-data">
        @csrf
        <div style="position:relative;border:2px dashed #CBD5E1;border-radius:0.5rem;padding:1.5rem;text-align:center;margin-bottom:0.75rem;">
            <p style="font-size:0.825rem;color:#64748B;margin:0;">Click to select files (max 10MB each)</p>
            <input type="file" name="evidence[]" multiple required style="position:absolute;inset:0;opacity:0;cursor:pointer;">
        </div>
        <button type="submit" class="btn btn-outline" style="font-size:0.825rem;">Upload Files</button>
    </form>
</div>
@endif

{{-- Messages with Investigator --}}
<div class="card" style="padding:1.75rem 2rem;margin-top:1.5rem;">
    <h3 style="font-size:0.8rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 1rem;">Messages from Investigator</h3>
    @if($complaint->messages->isEmpty())
        <p style="font-size:0.825rem;color:#94A3B8;margin:0 0 1rem;">No messages yet. The investigator will contact you here if they need more information.</p>
    @else
    <div style="display:flex;flex-direction:column;gap:0.75rem;margin-bottom:1rem;">
        @foreach($complaint->messages as $msg)
        <div style="display:flex;{{ !$msg->is_from_officer ? 'justify-content:flex-end;' : 'justify-content:flex-start;' }}">
            <div style="max-width:80%;padding:0.75rem 1rem;border-radius:0.75rem;font-size:0.875rem;line-height:1.6;background:{{ $msg->is_from_officer ? '#EFF6FF' : '#0A1F44' }};color:{{ $msg->is_from_officer ? '#1E40AF' : '#fff' }};">
                <p style="font-size:0.7rem;font-weight:600;margin:0 0 0.3rem;opacity:0.7;">{{ $msg->is_from_officer ? 'Investigator' : 'You' }}</p>
                <p style="margin:0;">{{ $msg->message }}</p>
                <p style="font-size:0.65rem;margin:0.3rem 0 0;opacity:0.5;text-align:right;">{{ $msg->created_at->format('d M, H:i') }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @endif
    @if(!in_array($complaint->status, ['Resolved','Closed']))
    <form method="POST" action="{{ route('portal.complaints.messages.send', $complaint->id) }}" style="display:flex;gap:0.75rem;">
        @csrf
        <input type="text" name="message" class="form-input" placeholder="Reply to the investigator..." required style="flex:1;font-size:0.875rem;">
        <button type="submit" class="btn btn-primary" style="font-size:0.825rem;">Send</button>
    </form>
    @endif
</div>

<div style="margin-top:1.5rem;">
    <a href="{{ route('portal.dashboard') }}" class="btn btn-outline">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to My Complaints
    </a>
</div>

<style>
    .card { background:#fff; border-radius:0.625rem; box-shadow:0 1px 4px rgba(0,0,0,0.06); }
    @media(max-width:640px) { .detail-grid { grid-template-columns:1fr !important; } }
</style>
@endsection
