<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $user = auth()->user();

        $totalReports = $user->reports()->count();
        $lostReports = $user->reports()
            ->where('type', Report::TYPE_LOST)
            ->count();
        $foundReports = $user->reports()
            ->where('type', Report::TYPE_FOUND)
            ->count();
        $activeReports = $user->reports()->active()->count();
        $completedReports = $user->reports()
            ->where('status', Report::STATUS_COMPLETED)
            ->count();

        $hasEstimatedValue = $user->reports()
            ->whereNotNull('estimated_value')
            ->exists();

        if ($hasEstimatedValue) {
            $avgEstimatedValue = $user->reports()->avg('estimated_value');
            $minEstimatedValue = $user->reports()->min('estimated_value');
            $maxEstimatedValue = $user->reports()->max('estimated_value');
        } else {
            $avgEstimatedValue = 0;
            $minEstimatedValue = 0;
            $maxEstimatedValue = 0;
        }

        $reports = $user->reports()
            ->with('category')
            ->latest()
            ->get();

        $incomingClaims = Claim::with(['report', 'user'])
            ->where('status', Claim::STATUS_PENDING)
            ->whereHas('report', fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->get();

        $incomingClaimsCount = $incomingClaims->count();

        return view('dashboard', compact(
            'totalReports',
            'lostReports',
            'foundReports',
            'activeReports',
            'completedReports',
            'avgEstimatedValue',
            'minEstimatedValue',
            'maxEstimatedValue',
            'incomingClaimsCount',
            'reports',
            'incomingClaims',
        ));
    }

    public function complete(Report $report): RedirectResponse
    {
        $this->authorize('update', $report);

        if ($report->status === Report::STATUS_COMPLETED) {
            return back()->with('error', 'Laporan ini sudah selesai.');
        }

        DB::transaction(function () use ($report) {
            $report->update([
                'status' => Report::STATUS_COMPLETED,
            ]);

            $report->claims()
                ->where('status', Claim::STATUS_PENDING)
                ->update(['status' => Claim::STATUS_REJECTED]);
        });

        return back()->with('success', 'Laporan berhasil ditandai selesai.');
    }
}
