<?php

namespace App\Http\Controllers;

use App\Models\Report;

class ReportController extends Controller
{
    public function show(Report $report)
    {
        $report->load(['category', 'user']);

        return view('reports.show', compact('report'));
    }
}
