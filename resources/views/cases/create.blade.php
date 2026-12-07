@extends('layouts.app')

@section('content')
<div style="margin-bottom:1.5rem;">
    <a href="{{ route('cases.index') }}" style="font-size:0.875rem;color:#64748B;text-decoration:none;display:inline-flex;align-items:center;gap:0.3rem;margin-bottom:0.5rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg> Back to Cases
    </a>
    <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;">Register New Case</h2>
    <p style="font-size:0.875rem;color:#64748B;margin:0;">Fill in the details to register a new cybercrime case</p>
</div>

<div style="max-width:640px;">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('cases.store') }}">
                @csrf
                <div style="display:grid;gap:1rem;">
                    <div>
                        <label class="form-label">Case Title <span style="color:#DC2626;">*</span></label>
                        <input type="text" name="title" class="form-input" value="{{ old('title') }}" placeholder="Enter case title" required>
                        @error('title')<p style="color:#DC2626;font-size:0.8rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div>
                            <label class="form-label">Cybercrime Type <span style="color:#DC2626;">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="">Select type</option>
                                @foreach(['Fraud','Phishing','Hacking','Identity Theft','Cyberbullying','Data Breach','Ransomware'] as $t)
                                <option value="{{ $t }}" {{ old('type')==$t?'selected':'' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Status <span style="color:#DC2626;">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="Open" {{ old('status','Open')=='Open'?'selected':'' }}>Open</option>
                                <option value="Ongoing" {{ old('status')=='Ongoing'?'selected':'' }}>Ongoing</option>
                                <option value="Closed" {{ old('status')=='Closed'?'selected':'' }}>Closed</option>
                            </select>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div>
                            <label class="form-label">Assigned Investigator</label>
                            <select name="assigned_to" class="form-select">
                                <option value="">Not assigned</option>
                                @foreach($investigators as $inv)
                                <option value="{{ $inv->id }}" {{ old('assigned_to')==$inv->id?'selected':'' }}>{{ $inv->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Date Reported <span style="color:#DC2626;">*</span></label>
                            <input type="date" name="date_reported" class="form-input" value="{{ old('date_reported', date('Y-m-d')) }}" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-textarea" rows="5" placeholder="Describe the cybercrime incident...">{{ old('description') }}</textarea>
                    </div>
                    <div style="display:flex;gap:0.75rem;justify-content:flex-end;">
                        <a href="{{ route('cases.index') }}" class="btn btn-outline">Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit Case</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
