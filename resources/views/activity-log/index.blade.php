@extends('layouts.app')

@section('content')
<div style="margin-bottom:1.5rem;">
    <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;">Activity Log</h2>
    <p style="font-size:0.875rem;color:#64748B;margin:0;">Complete audit trail of all system activities</p>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET">
            <div class="search-wrap" style="max-width:400px;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" class="form-input" placeholder="Search by user or action..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Log ID</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Details</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="mono">{{ $log->log_id }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.5rem;">
                            @if($log->user)
                            <div class="avatar" style="width:1.5rem;height:1.5rem;font-size:0.65rem;">{{ $log->user->initials }}</div>
                            <span style="font-size:0.875rem;">{{ $log->user->name }}</span>
                            @else
                            <span style="font-size:0.875rem;color:#94A3B8;">System</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-secondary">{{ $log->action }}</span>
                    </td>
                    <td style="font-size:0.875rem;color:#374151;max-width:280px;">{{ $log->details }}</td>
                    <td class="mono" style="font-size:0.75rem;color:#64748B;">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#94A3B8;padding:2rem;">No activity recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $logs->links() }}</div>
</div>
@endsection
