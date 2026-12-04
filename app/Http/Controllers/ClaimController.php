<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Report;
use Illuminate\Http\Request;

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

        Claim::create([
            'report_id' => $report->id,
            'user_id'   => auth()->id(),
            'evidence'  => $data['evidence'],
            'status'    => 'pending',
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
}
