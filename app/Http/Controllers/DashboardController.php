<?php

namespace App\Http\Controllers;

use App\Models\Scan;

class DashboardController extends Controller
{
    public function index()
    {
        $allScans = Scan::query()->get(['host', 'score', 'findings']);

        $totalScans = $allScans->count();
        $totalSites = $allScans->pluck('host')->filter()->unique()->count();
        $totalFindings = $allScans->sum(fn (Scan $scan) => count($scan->findings ?? []));
        $averageScore = $totalScans > 0 ? (int) round($allScans->avg('score')) : 0;

        $latestScans = Scan::query()
            ->orderByDesc('scanned_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalScans',
            'totalSites',
            'totalFindings',
            'averageScore',
            'latestScans'
        ));
    }
}
