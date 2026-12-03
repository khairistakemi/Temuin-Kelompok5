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

        return back()->with('success', 'Klaim berhasil dikirim.');
    }
}
