<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['case', 'generator']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('case', fn($q) => $q->where('case_number', 'like', "%$s%")->orWhere('title', 'like', "%$s%"));
        }

        $reports = $query->latest()->paginate(10)->withQueryString();
        return view('reports.index', compact('reports'));
    }

    public function show(string $id)
    {
        $report = Report::with(['case.evidence.uploader', 'case.assignedInvestigator', 'generator'])->findOrFail($id);

        $timeline = ActivityLog::where('details', 'like', '%' . $report->case->case_number . '%')
            ->with('user')
            ->latest()
            ->get();

        return view('reports.show', compact('report', 'timeline'));
    }

    public function create() { return redirect()->route('reports.index'); }
    public function store(Request $request) { return redirect()->route('reports.index'); }
    public function edit(string $id) { return redirect()->route('reports.index'); }
    public function update(Request $request, string $id) { return redirect()->route('reports.index'); }
    public function destroy(string $id) { return redirect()->route('reports.index'); }
}
