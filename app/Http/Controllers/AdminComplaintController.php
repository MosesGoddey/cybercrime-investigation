<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Complaint;
use App\Models\CyberCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['complainant', 'investigator'])->latest();

        // Investigators only see complaints assigned to them
        if (Auth::user()->role === 'Investigator') {
            $query->where('assigned_to', Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('complaint_number', 'like', "%$s%")
                  ->orWhere('title', 'like', "%$s%")
                  ->orWhereHas('complainant', fn($q2) => $q2->where('name', 'like', "%$s%"));
            });
        }

        $complaints  = $query->paginate(15)->withQueryString();
        $statusCounts = Complaint::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.complaints.index', compact('complaints', 'statusCounts'));
    }

    public function show(string $id)
    {
        $complaint   = Complaint::with(['complainant', 'investigator', 'evidence'])->findOrFail($id);
        $investigators = User::whereIn('role', ['Investigator', 'Analyst', 'Supervisor'])
            ->where('status', 'Active')
            ->orderBy('name')
            ->get();

        return view('admin.complaints.show', compact('complaint', 'investigators'));
    }

    public function update(Request $request, string $id)
    {
        $complaint = Complaint::findOrFail($id);

        $data = $request->validate([
            'status'      => 'required|in:Submitted,Under Review,Assigned,Investigating,Resolved,Closed',
            'assigned_to' => 'nullable|exists:users,id',
            'admin_notes' => 'nullable|string',
        ]);

        $complaint->update($data);

        return back()->with('success', 'Complaint updated successfully.');
    }

    public function convertToCase(string $id)
    {
        $complaint = Complaint::with('complainant')->findOrFail($id);

        if ($complaint->case_id) {
            return back()->with('error', 'This complaint has already been converted to a case.');
        }

        $typeMap = [
            'Online Fraud'    => 'Fraud',
            'Identity Theft'  => 'Identity Theft',
            'Romance Scam'    => 'Fraud',
            'Investment Scam' => 'Fraud',
            'Phishing'        => 'Phishing',
            'Cyberbullying'   => 'Cyberbullying',
            'Hacking'         => 'Hacking',
            'Data Breach'     => 'Data Breach',
            'Other'           => 'Fraud',
        ];

        $count      = CyberCase::count() + 1;
        $caseNumber = 'KG-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $case = CyberCase::create([
            'case_number'   => $caseNumber,
            'title'         => $complaint->title,
            'type'          => $typeMap[$complaint->type] ?? 'Fraud',
            'status'        => 'Open',
            'assigned_to'   => $complaint->assigned_to,
            'date_reported' => $complaint->created_at->toDateString(),
            'description'   => $complaint->description,
        ]);

        $complaint->update([
            'case_id' => $case->id,
            'status'  => 'Assigned',
        ]);

        ActivityLog::create([
            'log_id'  => 'LOG-' . str_pad(ActivityLog::count() + 1, 3, '0', STR_PAD_LEFT),
            'user_id' => Auth::id(),
            'action'  => 'Case Created from Complaint',
            'details' => 'Complaint ' . $complaint->complaint_number . ' converted to case ' . $caseNumber,
        ]);

        return redirect()->route('cases.show', $case->id)
            ->with('success', 'Case ' . $caseNumber . ' created from complaint ' . $complaint->complaint_number . '.');
    }

    public function downloadEvidence(string $evidenceId)
    {
        $evidence = \App\Models\ComplaintEvidence::findOrFail($evidenceId);
        $fullPath = storage_path('app/public/' . $evidence->file_path);
        return response()->download($fullPath, $evidence->file_name);
    }
}
