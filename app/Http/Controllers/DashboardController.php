<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CyberCase;
use App\Models\Evidence;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => CyberCase::count(),
            'open' => CyberCase::where('status', 'Open')->count(),
            'ongoing' => CyberCase::where('status', 'Ongoing')->count(),
            'closed' => CyberCase::where('status', 'Closed')->count(),
        ];

        $casesByType = CyberCase::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->orderByDesc('count')
            ->get();

        $recentCases = CyberCase::with('assignedInvestigator')
            ->latest()
            ->take(5)
            ->get();

        $recentEvidence = Evidence::with(['case', 'uploader'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'casesByType', 'recentCases', 'recentEvidence'));
    }
}
