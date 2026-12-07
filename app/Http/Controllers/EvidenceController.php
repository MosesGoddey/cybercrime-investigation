<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CyberCase;
use App\Models\Evidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EvidenceController extends Controller
{
    public function index(Request $request)
    {
        $query = Evidence::with(['case', 'uploader']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('evidence_id', 'like', "%$s%")
                  ->orWhere('description', 'like', "%$s%");
            });
        }

        $evidence = $query->latest()->paginate(10)->withQueryString();
        return view('evidence.index', compact('evidence'));
    }

    public function create(Request $request)
    {
        $cases = CyberCase::orderBy('case_number')->get();
        $selectedCase = $request->case_id ? CyberCase::find($request->case_id) : null;
        return view('evidence.create', compact('cases', 'selectedCase'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'case_id' => 'required|exists:cases,id',
            'type' => 'required|in:Document,Image,File,Log',
            'description' => 'nullable|string',
            'file' => 'required|file|max:20480',
        ]);

        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->store('evidence', 'public');
        $hash = hash_file('sha256', $file->getRealPath());

        $count = Evidence::count() + 1;

        $evidence = Evidence::create([
            'evidence_id' => 'EV-' . date('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT),
            'case_id' => $data['case_id'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'sha256_hash' => $hash,
            'uploaded_by' => Auth::id(),
        ]);

        ActivityLog::create([
            'log_id' => 'LOG-' . str_pad(ActivityLog::count() + 1, 3, '0', STR_PAD_LEFT),
            'user_id' => Auth::id(),
            'action' => 'Evidence Uploaded',
            'details' => 'Uploaded ' . $evidence->evidence_id . ' for case ' . $evidence->case->case_number,
        ]);

        return redirect()->route('cases.show', $data['case_id'])->with('success', 'Evidence uploaded successfully.');
    }

    public function show(string $id)
    {
        $evidence = Evidence::with(['case', 'uploader'])->findOrFail($id);
        return view('evidence.show', compact('evidence'));
    }

    public function download(string $id)
    {
        $evidence = Evidence::findOrFail($id);
        return Storage::disk('public')->download($evidence->file_path, $evidence->file_name);
    }

    public function destroy(string $id)
    {
        $evidence = Evidence::findOrFail($id);
        if ($evidence->file_path) {
            Storage::disk('public')->delete($evidence->file_path);
        }
        $evidence->delete();
        return back()->with('success', 'Evidence deleted.');
    }

    public function edit(string $id) { return redirect()->route('evidence.index'); }
    public function update(Request $request, string $id) { return redirect()->route('evidence.index'); }
}
