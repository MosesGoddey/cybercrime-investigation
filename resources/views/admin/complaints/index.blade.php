@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Public Complaints</h1>
        <p class="page-subtitle">Complaints submitted through the public portal</p>
    </div>
</div>

{{-- Status summary chips --}}
@php
    $statuses = ['Submitted','Under Review','Assigned','Investigating','Resolved','Closed'];
    $colors   = ['badge-open','badge-secondary','badge-ongoing','badge-ongoing','badge-closed','badge-inactive'];
@endphp
<div style="display:flex;flex-wrap:wrap;gap:0.625rem;margin-bottom:1.5rem;">
    <a href="{{ route('complaints.index') }}" class="badge {{ !request('status') ? 'badge-active' : 'badge-secondary' }}" style="cursor:pointer;text-decoration:none;padding:0.35rem 0.875rem;">
        All ({{ $statusCounts->sum() }})
    </a>
    @foreach($statuses as $i => $s)
    <a href="{{ route('complaints.index', ['status' => $s] + request()->except('status','page')) }}"
       class="badge {{ request('status') === $s ? $colors[$i] : 'badge-secondary' }}"
       style="cursor:pointer;text-decoration:none;padding:0.35rem 0.875rem;">
        {{ $s }} ({{ $statusCounts[$s] ?? 0 }})
    </a>
    @endforeach
</div>

{{-- Search --}}
<div class="card" style="margin-bottom:1.5rem;">
    <form method="GET" style="display:flex;gap:0.75rem;flex-wrap:wrap;padding:1rem 1.25rem;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:200px;" placeholder="Search by reference, title, or complainant name…" value="{{ request('search') }}">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <button type="submit" class="btn btn-primary">Search</button>
        @if(request()->hasAny(['search','status']))
            <a href="{{ route('complaints.index') }}" class="btn btn-outline">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    @if($complaints->isEmpty())
        <div style="padding:3rem 2rem;text-align:center;">
            <p style="color:#94A3B8;font-size:0.875rem;">No complaints found.</p>
        </div>
    @else
    <table class="table">
        <thead>
            <tr>
                <th>Reference No.</th>
                <th>Complainant</th>
                <th>Title</th>
                <th>Type</th>
                <th>Status</th>
                <th>Assigned To</th>
                <th>Date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($complaints as $c)
            <tr>
                <td><span style="font-family:monospace;font-weight:600;font-size:0.78rem;color:#0A1F44;">{{ $c->complaint_number }}</span></td>
                <td>
                    <div style="font-size:0.825rem;font-weight:500;color:#1e293b;">{{ $c->complainant->name }}</div>
                    <div style="font-size:0.72rem;color:#94A3B8;">{{ $c->complainant->email }}</div>
                </td>
                <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:0.825rem;">{{ $c->title }}</td>
                <td><span style="font-size:0.75rem;color:#64748B;">{{ $c->type }}</span></td>
                <td><span class="badge {{ $c->statusColor }}">{{ $c->status }}</span></td>
                <td style="font-size:0.8rem;color:#64748B;">{{ $c->investigator?->name ?? '—' }}</td>
                <td style="font-size:0.78rem;color:#94A3B8;">{{ $c->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('complaints.show', $c->id) }}" class="btn btn-outline" style="padding:0.3rem 0.75rem;font-size:0.78rem;">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($complaints->hasPages())
        <div style="padding:1rem 1.5rem;border-top:1px solid #F1F5F9;">{{ $complaints->links() }}</div>
    @endif
    @endif
</div>
@endsection
