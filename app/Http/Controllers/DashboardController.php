<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $jobsQuery = $user->jobs();

        $statusCounts = (clone $jobsQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $sourceCounts = (clone $jobsQuery)
            ->selectRaw('source, count(*) as total')
            ->groupBy('source')
            ->orderByDesc('total')
            ->pluck('total', 'source')
            ->toArray();

        return view('dashboard', [
            'totalJobs' => $jobsQuery->count(),
            'statusCounts' => $statusCounts,
            'sourceCounts' => $sourceCounts,
            'dueSoon' => $jobsQuery->whereNotNull('deadline')
                ->whereDate('deadline', '>=', now()->startOfDay())
                ->whereDate('deadline', '<=', now()->addDays(7))
                ->orderBy('deadline')
                ->get(),
            'recentJobs' => $jobsQuery->latest('created_at')->take(5)->get(),
        ]);
    }
}
