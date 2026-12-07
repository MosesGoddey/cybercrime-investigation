@extends('layouts.app')

@section('content')
<div style="margin-bottom:1.5rem;">
    <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;">Dashboard</h2>
    <p style="font-size:0.875rem;color:#64748B;margin:0;">Overview of cybercrime investigation activity</p>
</div>

{{-- Stat Cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;">
    <div class="stat-card">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        </div>
        <div style="font-size:2rem;font-weight:700;color:#0A1F44;line-height:1;">{{ $stats['total'] }}</div>
        <div style="font-size:0.8rem;color:#64748B;">Total Cases</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:#2563EB;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/><line x1="9" y1="14" x2="15" y2="14"/></svg>
        </div>
        <div style="font-size:2rem;font-weight:700;color:#2563EB;line-height:1;">{{ $stats['open'] }}</div>
        <div style="font-size:0.8rem;color:#64748B;">Open Cases</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:#D97706;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/><circle cx="12" cy="14" r="2"/></svg>
        </div>
        <div style="font-size:2rem;font-weight:700;color:#D97706;line-height:1;">{{ $stats['ongoing'] }}</div>
        <div style="font-size:0.8rem;color:#64748B;">Ongoing Cases</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color:#16A34A;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/><polyline points="9 12 11 14 15 10"/></svg>
        </div>
        <div style="font-size:2rem;font-weight:700;color:#16A34A;line-height:1;">{{ $stats['closed'] }}</div>
        <div style="font-size:0.8rem;color:#64748B;">Closed Cases</div>
    </div>
</div>

{{-- Chart + Recent Cases --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
    <div class="card">
        <div class="card-header">
            <h3 style="font-size:0.95rem;font-weight:600;color:#0A1F44;margin:0;">Cases by Type</h3>
        </div>
        <div class="card-body" style="padding-bottom:1.5rem;">
            @php
                $maxCount = $casesByType->max('count') ?: 1;
                $colors = ['#0A1F44','#1A3A6B','#2D5A9E','#4A7BC7','#7BA3DE','#A8C4F0','#C5D8F7'];
            @endphp
            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                @foreach($casesByType as $i => $item)
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <div style="width:7rem;font-size:0.75rem;color:#64748B;text-align:right;flex-shrink:0;">{{ $item->type }}</div>
                    <div style="flex:1;background:#F1F5F9;border-radius:4px;height:1.25rem;overflow:hidden;">
                        <div style="height:100%;width:{{ round(($item->count / $maxCount) * 100) }}%;background:{{ $colors[$i % count($colors)] }};border-radius:4px;transition:width 0.5s;"></div>
                    </div>
                    <div style="width:1.5rem;font-size:0.75rem;font-weight:600;color:#374151;">{{ $item->count }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;">
            <h3 style="font-size:0.95rem;font-weight:600;color:#0A1F44;margin:0;">Recent Cases</h3>
            <a href="{{ route('cases.index') }}" class="btn btn-ghost btn-sm">View all</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Case #</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentCases as $case)
                    <tr>
                        <td><a href="{{ route('cases.show', $case->id) }}" style="color:#0A1F44;text-decoration:none;font-weight:500;">{{ $case->case_number }}</a></td>
                        <td style="font-size:0.8rem;color:#64748B;">{{ $case->type }}</td>
                        <td><span class="badge badge-{{ strtolower($case->status) }}">{{ $case->status }}</span></td>
                        <td style="font-size:0.8rem;color:#64748B;">{{ $case->date_reported->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Recent Evidence --}}
<div class="card">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;">
        <h3 style="font-size:0.95rem;font-weight:600;color:#0A1F44;margin:0;">Recent Evidence</h3>
        <a href="{{ route('evidence.index') }}" class="btn btn-ghost btn-sm">View all</a>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Evidence ID</th>
                    <th>Case</th>
                    <th>Type</th>
                    <th>Uploaded By</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentEvidence as $ev)
                <tr>
                    <td class="mono">{{ $ev->evidence_id }}</td>
                    <td><a href="{{ route('cases.show', $ev->case_id) }}" style="color:#0A1F44;text-decoration:none;">{{ $ev->case->case_number ?? '-' }}</a></td>
                    <td><span class="badge badge-{{ strtolower($ev->type) }}">{{ $ev->type }}</span></td>
                    <td style="font-size:0.875rem;">{{ $ev->uploader->name ?? '-' }}</td>
                    <td style="font-size:0.8rem;color:#64748B;">{{ $ev->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
