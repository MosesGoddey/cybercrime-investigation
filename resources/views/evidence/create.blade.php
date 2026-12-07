@extends('layouts.app')

@section('content')
<div style="margin-bottom:1.5rem;">
    <a href="{{ route('evidence.index') }}" style="font-size:0.875rem;color:#64748B;text-decoration:none;display:inline-flex;align-items:center;gap:0.3rem;margin-bottom:0.5rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg> Back to Evidence
    </a>
    <h2 style="font-size:1.375rem;font-weight:700;color:#0A1F44;margin:0 0 0.25rem;">Upload Evidence</h2>
    <p style="font-size:0.875rem;color:#64748B;margin:0;">Upload digital evidence and link it to a case</p>
</div>

<div style="max-width:640px;">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('evidence.store') }}" enctype="multipart/form-data">
                @csrf
                <div style="display:grid;gap:1rem;">
                    <div>
                        <label class="form-label">Linked Case <span style="color:#DC2626;">*</span></label>
                        <select name="case_id" class="form-select" required>
                            <option value="">Select a case</option>
                            @foreach($cases as $c)
                            <option value="{{ $c->id }}" {{ (old('case_id', $selectedCase?->id))==$c->id?'selected':'' }}>
                                {{ $c->case_number }} – {{ $c->title }}
                            </option>
                            @endforeach
                        </select>
                        @error('case_id')<p style="color:#DC2626;font-size:0.8rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Evidence Type <span style="color:#DC2626;">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="">Select type</option>
                            @foreach(['File','Image','Document','Log'] as $t)
                            <option value="{{ $t }}" {{ old('type')==$t?'selected':'' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-textarea" rows="4" placeholder="Describe the evidence...">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Upload File <span style="color:#DC2626;">*</span></label>
                        <div class="upload-area" onclick="document.getElementById('file-input').click();">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 0.75rem;display:block;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            <p style="color:#64748B;font-size:0.875rem;margin:0 0 0.25rem;"><span style="font-weight:600;color:#0A1F44;">Click to upload</span> or drag and drop</p>
                            <p style="color:#94A3B8;font-size:0.75rem;margin:0;">JPG, PNG, PDF, TXT, LOG, DOCX (max 20MB)</p>
                            <p id="file-name" style="color:#0A1F44;font-size:0.8rem;margin-top:0.5rem;font-weight:500;"></p>
                        </div>
                        <input type="file" id="file-input" name="file" accept=".jpg,.jpeg,.png,.pdf,.txt,.log,.docx" style="display:none;" onchange="document.getElementById('file-name').textContent = this.files[0]?.name || '';" required>
                        <p style="font-size:0.75rem;color:#94A3B8;margin-top:0.375rem;">SHA-256 hash will be automatically generated upon upload.</p>
                        @error('file')<p style="color:#DC2626;font-size:0.8rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div style="display:flex;gap:0.75rem;justify-content:flex-end;">
                        <a href="{{ route('evidence.index') }}" class="btn btn-outline">Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit Evidence</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
