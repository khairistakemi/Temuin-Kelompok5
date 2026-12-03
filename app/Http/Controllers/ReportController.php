<?php

namespace App\Http\Controllers;

use App\Models\Report;

class ReportController extends Controller
{
    public function show(Report $report)
    {
        $report->load(['category', 'user']);

        $alreadyClaimed = false;
        if (auth()->check()) {
            $alreadyClaimed = $report->claims()
                ->where('user_id', auth()->id())
                ->exists();
        }

        return view('reports.show', compact('report',  'alreadyClaimed'));
    }
}
