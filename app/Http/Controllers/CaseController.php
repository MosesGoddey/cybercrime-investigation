<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ChainOfCustody;
use App\Models\CyberCase;
use App\Models\Evidence;
use App\Models\InterviewRecord;
use App\Models\InvestigationNote;
use App\Models\Report;
use App\Models\Suspect;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseController extends Controller
{
    public function index(Request $request)
    {
        $query = CyberCase::with('assignedInvestigator');

        // Investigators only see their assigned cases
        if (Auth::user()->role === 'Investigator') {
            $query->where('assigned_to', Auth::id());
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('case_number', 'like', "%$s%")
                  ->orWhere('title', 'like', "%$s%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $cases = $query->latest()->paginate(10)->withQueryString();
        return view('cases.index', compact('cases'));
    }

    public function create()
    {
        $investigators = User::where('status', 'Active')->whereIn('role', ['Investigator', 'Analyst', 'Supervisor'])->get();
        return view('cases.create', compact('investigators'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'type'          => 'required|in:Fraud,Phishing,Hacking,Identity Theft,Cyberbullying,Data Breach,Ransomware',
            'status'        => 'required|in:Open,Ongoing,Closed',
            'assigned_to'   => 'nullable|exists:users,id',
            'date_reported' => 'required|date',
            'description'   => 'nullable|string',
        ]);

        $count = CyberCase::count() + 1;
        $data['case_number'] = 'KG-' . date('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        $case = CyberCase::create($data);

        ActivityLog::create([
            'log_id'  => 'LOG-' . str_pad(ActivityLog::count() + 1, 3, '0', STR_PAD_LEFT),
            'user_id' => Auth::id(),
            'action'  => 'Case Registered',
            'details' => 'Registered case ' . $case->case_number,
        ]);

        return redirect()->route('cases.show', $case->id)->with('success', 'Case registered successfully.');
    }

    public function show(string $id)
    {
        $case = CyberCase::with([
            'assignedInvestigator',
            'evidence.uploader',
            'evidence.custodyLog.officer',
            'reports',
            'notes.author',
            'interviews.interviewer',
            'suspects',
            'sourceComplaint.messages.sender',
        ])->findOrFail($id);

        // Investigators can only view their assigned cases
        if (Auth::user()->role === 'Investigator' && $case->assigned_to !== Auth::id()) {
            abort(403, 'You are not assigned to this case.');
        }

        return view('cases.show', compact('case'));
    }

    public function edit(string $id)
    {
        $case = CyberCase::findOrFail($id);
        $investigators = User::where('status', 'Active')->whereIn('role', ['Investigator', 'Analyst', 'Supervisor'])->get();
        return view('cases.edit', compact('case', 'investigators'));
    }

    public function update(Request $request, string $id)
    {
        $case = CyberCase::findOrFail($id);

        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'type'          => 'required|in:Fraud,Phishing,Hacking,Identity Theft,Cyberbullying,Data Breach,Ransomware',
            'status'        => 'required|in:Open,Ongoing,Closed',
            'assigned_to'   => 'nullable|exists:users,id',
            'date_reported' => 'required|date',
            'description'   => 'nullable|string',
        ]);

        $case->update($data);

        ActivityLog::create([
            'log_id'  => 'LOG-' . str_pad(ActivityLog::count() + 1, 3, '0', STR_PAD_LEFT),
            'user_id' => Auth::id(),
            'action'  => 'Case Updated',
            'details' => 'Updated case ' . $case->case_number,
        ]);

        return redirect()->route('cases.show', $case->id)->with('success', 'Case updated.');
    }

    public function destroy(string $id)
    {
        $case = CyberCase::findOrFail($id);
        $num  = $case->case_number;
        $case->delete();

        ActivityLog::create([
            'log_id'  => 'LOG-' . str_pad(ActivityLog::count() + 1, 3, '0', STR_PAD_LEFT),
            'user_id' => Auth::id(),
            'action'  => 'Case Deleted',
            'details' => 'Deleted case ' . $num,
        ]);

        return redirect()->route('cases.index')->with('success', 'Case deleted.');
    }

    public function generateReport(string $id)
    {
        $case  = CyberCase::findOrFail($id);
        $count = Report::count() + 1;

        $report = Report::create([
            'report_id'    => 'RPT-' . date('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT),
            'case_id'      => $case->id,
            'generated_by' => Auth::id(),
        ]);

        ActivityLog::create([
            'log_id'  => 'LOG-' . str_pad(ActivityLog::count() + 1, 3, '0', STR_PAD_LEFT),
            'user_id' => Auth::id(),
            'action'  => 'Report Generated',
            'details' => 'Generated report for case ' . $case->case_number,
        ]);

        return redirect()->route('reports.show', $report->id)->with('success', 'Report generated.');
    }

    // ─── Investigation Notes ─────────────────────────────────────────────────
    public function storeNote(Request $request, string $id)
    {
        $case = CyberCase::findOrFail($id);
        $request->validate(['content' => 'required|string|min:5']);

        InvestigationNote::create([
            'case_id'   => $case->id,
            'author_id' => Auth::id(),
            'content'   => $request->content,
        ]);

        return back()->with('success', 'Note added.')->with('active_tab', 'notes');
    }

    public function destroyNote(string $caseId, string $noteId)
    {
        $note = InvestigationNote::where('case_id', $caseId)->findOrFail($noteId);
        $note->delete();
        return back()->with('success', 'Note deleted.')->with('active_tab', 'notes');
    }

    // ─── Interview Records ────────────────────────────────────────────────────
    public function storeInterview(Request $request, string $id)
    {
        $case = CyberCase::findOrFail($id);
        $request->validate([
            'interviewee_name' => 'required|string|max:255',
            'interviewee_type' => 'required|in:Witness,Suspect,Victim,Expert',
            'interview_date'   => 'required|date',
            'location'         => 'nullable|string|max:255',
            'summary'          => 'required|string|min:10',
        ]);

        InterviewRecord::create([
            'case_id'          => $case->id,
            'interviewer_id'   => Auth::id(),
            'interviewee_name' => $request->interviewee_name,
            'interviewee_type' => $request->interviewee_type,
            'interview_date'   => $request->interview_date,
            'location'         => $request->location,
            'summary'          => $request->summary,
        ]);

        return back()->with('success', 'Interview record added.')->with('active_tab', 'interviews');
    }

    public function destroyInterview(string $caseId, string $interviewId)
    {
        $interview = InterviewRecord::where('case_id', $caseId)->findOrFail($interviewId);
        $interview->delete();
        return back()->with('success', 'Interview record deleted.')->with('active_tab', 'interviews');
    }

    // ─── Suspects ─────────────────────────────────────────────────────────────
    public function storeSuspect(Request $request, string $id)
    {
        $case = CyberCase::findOrFail($id);
        $request->validate([
            'name'        => 'required|string|max:255',
            'alias'       => 'nullable|string|max:255',
            'phone'       => 'nullable|string|max:20',
            'email'       => 'nullable|email|max:255',
            'address'     => 'nullable|string',
            'national_id' => 'nullable|string|max:50',
            'social_media'=> 'nullable|string|max:255',
            'notes'       => 'nullable|string',
        ]);

        Suspect::create(['case_id' => $case->id] + $request->only([
            'name', 'alias', 'phone', 'email', 'address', 'national_id', 'social_media', 'notes',
        ]));

        return back()->with('success', 'Suspect profile added.')->with('active_tab', 'suspects');
    }

    public function destroySuspect(string $caseId, string $suspectId)
    {
        $suspect = Suspect::where('case_id', $caseId)->findOrFail($suspectId);
        $suspect->delete();
        return back()->with('success', 'Suspect removed.')->with('active_tab', 'suspects');
    }

    // ─── Chain of Custody ─────────────────────────────────────────────────────
    public function storeCustody(Request $request, string $evidenceId)
    {
        $evidence = Evidence::findOrFail($evidenceId);
        $request->validate([
            'action'         => 'required|in:Collected,Received,Transferred,Analyzed,Submitted to Court,Returned',
            'transferred_to' => 'nullable|string|max:255',
            'notes'          => 'nullable|string',
        ]);

        ChainOfCustody::create([
            'evidence_id'    => $evidence->id,
            'officer_id'     => Auth::id(),
            'action'         => $request->action,
            'transferred_to' => $request->transferred_to,
            'notes'          => $request->notes,
        ]);

        return back()->with('success', 'Custody entry logged.')->with('active_tab', 'evidence');
    }

    // ─── Complainant Communication ────────────────────────────────────────────
    public function storeMessage(Request $request, string $id)
    {
        $case = CyberCase::with('sourceComplaint')->findOrFail($id);

        if (!$case->sourceComplaint) {
            return back()->with('error', 'No linked complaint found.');
        }

        $request->validate(['message' => 'required|string|min:2']);

        \App\Models\CaseMessage::create([
            'complaint_id'    => $case->sourceComplaint->id,
            'sender_id'       => Auth::id(),
            'message'         => $request->message,
            'is_from_officer' => true,
        ]);

        return back()->with('success', 'Message sent to complainant.')->with('active_tab', 'communication');
    }
}
