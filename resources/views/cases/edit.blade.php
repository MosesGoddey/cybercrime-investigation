@extends('layouts.app')

@section('content')
<div style="margin-bottom:1.5rem;">
    <a href="{{ route('cases.show', $case->id) }}" style="font-size:0.875rem;color:#64748B;text-decoration:none;display:inline-flex;align-items:center;gap:0.3rem;margin-bottom:0.5rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg> Back to Case
    </a>
    <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;">Edit Case – {{ $case->case_number }}</h2>
</div>

<div style="max-width:640px;">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('cases.update', $case->id) }}">
                @csrf @method('PUT')
                <div style="display:grid;gap:1rem;">
                    <div>
                        <label class="form-label">Case Title <span style="color:#DC2626;">*</span></label>
                        <input type="text" name="title" class="form-input" value="{{ old('title', $case->title) }}" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div>
                            <label class="form-label">Cybercrime Type <span style="color:#DC2626;">*</span></label>
                            <select name="type" class="form-select" required>
                                @foreach(['Fraud','Phishing','Hacking','Identity Theft','Cyberbullying','Data Breach','Ransomware'] as $t)
                                <option value="{{ $t }}" {{ old('type',$case->type)==$t?'selected':'' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Status <span style="color:#DC2626;">*</span></label>
                            <select name="status" class="form-select" required>
                                @foreach(['Open','Ongoing','Closed'] as $s)
                                <option value="{{ $s }}" {{ old('status',$case->status)==$s?'selected':'' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div>
                            <label class="form-label">Assigned Investigator</label>
                            <select name="assigned_to" class="form-select">
                                <option value="">Not assigned</option>
                                @foreach($investigators as $inv)
                                <option value="{{ $inv->id }}" {{ old('assigned_to',$case->assigned_to)==$inv->id?'selected':'' }}>{{ $inv->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Date Reported <span style="color:#DC2626;">*</span></label>
                            <input type="date" name="date_reported" class="form-input" value="{{ old('date_reported', $case->date_reported->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-textarea" rows="5">{{ old('description', $case->description) }}</textarea>
                    </div>
                    <div style="display:flex;gap:0.75rem;justify-content:flex-end;">
                        <a href="{{ route('cases.show', $case->id) }}" class="btn btn-outline">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
