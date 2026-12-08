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

    /**
     * Display the authenticated user's dashboard with statistics, report history, and incoming claims.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = auth()->user();

        $totalReports = $user->reports()->count();
        $activeReports = $user->reports()->active()->count();
        $completedReports = $user->reports()
            ->where('status', Report::STATUS_COMPLETED)
            ->count();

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
            'activeReports',
            'completedReports',
            'incomingClaimsCount',
            'reports',
            'incomingClaims',
        ));
    }

    /**
     * Mark an active report owned by the authenticated user as completed.
     */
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
