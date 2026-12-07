@extends('layouts.portal')

@section('title', 'My Complaints')

@section('banner')
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>Track your complaints or submit a new cybercrime report below.</p>
@endsection

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem;">
    <div>
        <h2 style="font-size:1rem;font-weight:700;color:#0A1F44;margin:0 0 0.15rem;">My Complaints</h2>
        <p style="font-size:0.8rem;color:#64748B;margin:0;">{{ $complaints->total() }} complaint(s) submitted</p>
    </div>
    <a href="{{ route('portal.complaints.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Report a Cybercrime
    </a>
</div>

@if($complaints->isEmpty())
    <div style="background:#fff;border-radius:0.625rem;padding:3rem 2rem;text-align:center;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 1rem;display:block;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <p style="font-size:0.9rem;font-weight:600;color:#374151;margin:0 0 0.5rem;">No complaints yet</p>
        <p style="font-size:0.8rem;color:#94A3B8;margin:0 0 1.5rem;">If you have been a victim of cybercrime, submit a complaint and we will investigate.</p>
        <a href="{{ route('portal.complaints.create') }}" class="btn btn-primary">Submit Your First Complaint</a>
    </div>
@else
    <div style="background:#fff;border-radius:0.625rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);overflow:hidden;">
        <table class="table">
            <thead>
                <tr>
                    <th>Reference No.</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Date Submitted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($complaints as $complaint)
                <tr>
                    <td><span style="font-family:monospace;font-weight:600;font-size:0.8rem;color:#0A1F44;">{{ $complaint->complaint_number }}</span></td>
                    <td style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $complaint->title }}</td>
                    <td><span style="font-size:0.75rem;color:#64748B;">{{ $complaint->type }}</span></td>
                    <td><span class="badge {{ $complaint->statusColor }}">{{ $complaint->status }}</span></td>
                    <td style="font-size:0.8rem;color:#64748B;">{{ $complaint->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('portal.complaints.show', $complaint->id) }}" class="btn btn-outline" style="padding:0.3rem 0.75rem;font-size:0.78rem;">Track</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($complaints->hasPages())
            <div style="padding:1rem 1.5rem;border-top:1px solid #F1F5F9;">{{ $complaints->links() }}</div>
        @endif
    </div>
@endif
@endsection
