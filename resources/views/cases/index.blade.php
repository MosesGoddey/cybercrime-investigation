@extends('layouts.app')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
    <div>
        <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;">Cases</h2>
        <p style="font-size:0.875rem;color:#64748B;margin:0;">Manage all cybercrime investigation cases</p>
    </div>
    <a href="{{ route('cases.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Register New Case
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" style="display:flex;gap:0.75rem;flex-wrap:wrap;">
            <div class="search-wrap" style="flex:1;min-width:200px;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" class="form-input" placeholder="Search cases..." value="{{ request('search') }}">
            </div>
            <select name="status" class="form-select" style="width:auto;min-width:140px;">
                <option value="all" {{ request('status','all')=='all'?'selected':'' }}>All Statuses</option>
                <option value="Open" {{ request('status')=='Open'?'selected':'' }}>Open</option>
                <option value="Ongoing" {{ request('status')=='Ongoing'?'selected':'' }}>Ongoing</option>
                <option value="Closed" {{ request('status')=='Closed'?'selected':'' }}>Closed</option>
            </select>
            <select name="type" class="form-select" style="width:auto;min-width:140px;">
                <option value="all" {{ request('type','all')=='all'?'selected':'' }}>All Types</option>
                @foreach(['Fraud','Phishing','Hacking','Identity Theft','Cyberbullying','Data Breach','Ransomware'] as $t)
                <option value="{{ $t }}" {{ request('type')==$t?'selected':'' }}>{{ $t }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline">Filter</button>
        </form>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Case Number</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Assigned To</th>
                    <th>Date Reported</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cases as $case)
                <tr>
                    <td class="mono">{{ $case->case_number }}</td>
                    <td style="font-weight:500;max-width:220px;">{{ $case->title }}</td>
                    <td style="font-size:0.8rem;color:#64748B;">{{ $case->type }}</td>
                    <td><span class="badge badge-{{ strtolower($case->status) }}">{{ $case->status }}</span></td>
                    <td style="font-size:0.875rem;">{{ $case->assignedInvestigator->name ?? '—' }}</td>
                    <td style="font-size:0.8rem;color:#64748B;">{{ $case->date_reported->format('M d, Y') }}</td>
                    <td>
                        <div style="display:flex;gap:0.25rem;">
                            <a href="{{ route('cases.show', $case->id) }}" class="btn btn-ghost btn-sm" title="View">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                            <a href="{{ route('cases.edit', $case->id) }}" class="btn btn-ghost btn-sm" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('cases.destroy', $case->id) }}" onsubmit="return confirm('Delete this case?');" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-destructive btn-sm" title="Delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:#94A3B8;padding:2rem;">No cases found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $cases->links() }}</div>
</div>
@endsection
