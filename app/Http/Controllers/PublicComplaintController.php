<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintEvidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('portal.dashboard', compact('complaints'));
    }

    public function create()
    {
        return view('portal.complaints.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'type'           => 'required|in:Online Fraud,Identity Theft,Romance Scam,Investment Scam,Phishing,Cyberbullying,Hacking,Data Breach,Other',
            'description'    => 'required|string|min:20',
            'amount_lost'    => 'nullable|numeric|min:0',
            'suspect_name'   => 'nullable|string|max:255',
            'suspect_email'  => 'nullable|email|max:255',
            'suspect_phone'  => 'nullable|string|max:20',
            'evidence'       => 'nullable|array',
            'evidence.*'     => 'file|max:10240',
        ]);

        $count = Complaint::count() + 1;
        $complaintNumber = 'COMP-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $complaint = Complaint::create([
            'complaint_number' => $complaintNumber,
            'user_id'          => Auth::id(),
            'title'            => $request->title,
            'type'             => $request->type,
            'description'      => $request->description,
            'amount_lost'      => $request->amount_lost,
            'suspect_name'     => $request->suspect_name,
            'suspect_email'    => $request->suspect_email,
            'suspect_phone'    => $request->suspect_phone,
            'status'           => 'Submitted',
        ]);

        if ($request->hasFile('evidence')) {
            foreach ($request->file('evidence') as $file) {
                $path = $file->store('complaint-evidence/' . $complaint->id, 'public');
                ComplaintEvidence::create([
                    'complaint_id' => $complaint->id,
                    'file_name'    => $file->getClientOriginalName(),
                    'file_path'    => $path,
                    'mime_type'    => $file->getMimeType(),
                    'file_size'    => $file->getSize(),
                    'uploaded_by'  => Auth::id(),
                ]);
            }
        }

        return redirect()->route('portal.complaints.show', $complaint->id)
            ->with('success', 'Complaint submitted successfully. Your reference number is ' . $complaintNumber . '.');
    }

    public function show(string $id)
    {
        $complaint = Complaint::where('user_id', Auth::id())
            ->with(['investigator', 'evidence', 'case', 'messages.sender'])
            ->findOrFail($id);

        return view('portal.complaints.show', compact('complaint'));
    }

    public function addEvidence(Request $request, string $id)
    {
        $complaint = Complaint::where('user_id', Auth::id())->findOrFail($id);

        if (in_array($complaint->status, ['Resolved', 'Closed'])) {
            return back()->with('error', 'Evidence cannot be added to a resolved or closed complaint.');
        }

        $request->validate([
            'evidence'   => 'required|array|min:1',
            'evidence.*' => 'file|max:10240',
        ]);

        foreach ($request->file('evidence') as $file) {
            ComplaintEvidence::create([
                'complaint_id' => $complaint->id,
                'file_name'    => $file->getClientOriginalName(),
                'file_path'    => $file->store('complaint-evidence/' . $complaint->id, 'public'),
                'mime_type'    => $file->getMimeType(),
                'file_size'    => $file->getSize(),
                'uploaded_by'  => Auth::id(),
            ]);
        }

        return back()->with('success', 'Evidence uploaded successfully.');
    }

    public function sendMessage(Request $request, string $id)
    {
        $complaint = Complaint::where('user_id', Auth::id())->findOrFail($id);

        if (in_array($complaint->status, ['Resolved', 'Closed'])) {
            return back()->with('error', 'This complaint is closed.');
        }

        $request->validate(['message' => 'required|string|min:2']);

        \App\Models\CaseMessage::create([
            'complaint_id'    => $complaint->id,
            'sender_id'       => Auth::id(),
            'message'         => $request->message,
            'is_from_officer' => false,
        ]);

        return back()->with('success', 'Message sent.');
    }
}
