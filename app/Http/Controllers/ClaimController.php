<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClaimController extends Controller
{
        public function store(Request $request, Report $report)
    {
        abort_if($report->user_id === auth()->id(), 403);

        if ($report->status !== 'active') {
            return back()->with('error', 'Laporan ini sudah selesai.');
        }

        $sudahKlaim = Claim::where('report_id', $report->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($sudahKlaim) {
            return back()->with('error', 'Anda sudah mengajukan klaim pada laporan ini.');
        }

        $data = $request->validate([
            'evidence' => 'required|min:10',
        ]);

        auth()->user()->claimedReports()->attach($report->id, [
            'evidence' => $data['evidence'],
            'status'   => Claim::STATUS_PENDING,
        ]);

        return redirect()->route('claims.mine')->with('success', 'Klaim berhasil dikirim.');
    }

    public function incoming()
    {
        $claims = Claim::with(['report', 'user'])
        ->wherehas('report',function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->latest()
        ->get();

        return view('claims.incoming', compact('claims'));
    }

    public function mine()
    {
        $claims = Claim::with(['report.user'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('claims.mine', compact('claims'));
    }

            public function approve(Claim $claim)
    {
        $report = $claim->report;

        abort_if($report->user_id !== auth()->id(), 403);

        if ($report->status !== 'active' || $claim->status !== 'pending') {
            return back()->with('error', 'Klaim ini sudah diproses.');
        }

        DB::transaction(function () use ($claim, $report) {
            $claim->update(['status' => 'approved']);

            $report->update(['status' => 'completed']);

            Claim::where('report_id', $report->id)
                ->where('id', '!=', $claim->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);
        });

        return back()->with('success', 'Klaim disetujui dan status laporan diubah menjadi selesai.');
    }

    public function reject(Claim $claim)
    {
        $report = $claim->report;

        abort_if($report->user_id !== auth()->id(), 403);

        if ($claim->status !== 'pending') {
            return back()->with('error', 'Klaim ini sudah diproses.');
        }

        $claim->update(['status' => 'rejected']);

        return back()->with('success', 'Klaim ditolak.');
    }

     public function destroy(Report $report)
    {
        $pendingClaim = Claim::where('report_id', $report->id)
            ->where('user_id', auth()->id())
            ->where('status', Claim::STATUS_PENDING)
            ->first();

        if (! $pendingClaim) {
            return back()->with('error', 'Klaim tidak dapat dibatalkan.');
        }

        auth()->user()->claimedReports()->detach($report->id);

        return back()->with('success', 'Klaim berhasil dibatalkan.');
    }

}
