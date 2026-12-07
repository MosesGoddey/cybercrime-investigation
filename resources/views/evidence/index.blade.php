@extends('layouts.app')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
    <div>
        <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;">Evidence</h2>
        <p style="font-size:0.875rem;color:#64748B;margin:0;">All digital evidence in the repository</p>
    </div>
    <a href="{{ route('evidence.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        Upload Evidence
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET">
            <div class="search-wrap" style="max-width:400px;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" class="form-input" placeholder="Search evidence..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Evidence ID</th>
                    <th>Case</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>SHA-256 Hash</th>
                    <th>Uploaded By</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($evidence as $ev)
                <tr>
                    <td class="mono">{{ $ev->evidence_id }}</td>
                    <td><a href="{{ route('cases.show', $ev->case_id) }}" style="color:#0A1F44;text-decoration:none;font-weight:500;">{{ $ev->case->case_number ?? '—' }}</a></td>
                    <td><span class="badge badge-{{ strtolower($ev->type) }}">{{ $ev->type }}</span></td>
                    <td style="font-size:0.875rem;max-width:200px;">{{ $ev->description }}</td>
                    <td class="mono" style="font-size:0.7rem;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $ev->sha256_hash }}">{{ Str::limit($ev->sha256_hash, 20) }}</td>
                    <td style="font-size:0.875rem;">{{ $ev->uploader->name ?? '—' }}</td>
                    <td style="font-size:0.8rem;color:#64748B;">{{ $ev->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="display:flex;gap:0.25rem;">
                            <a href="{{ route('cases.show', $ev->case_id) }}" class="btn btn-ghost btn-sm" title="View Case">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                            @if($ev->file_path)
                            <a href="{{ route('evidence.download', $ev->id) }}" class="btn btn-ghost btn-sm" title="Download">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:#94A3B8;padding:2rem;">No evidence found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $evidence->links() }}</div>
</div>
@endsection
