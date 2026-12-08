<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Models\Category;
use App\Models\Report;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $reports = auth()->user()->reports()->with('category')->latest()->get();

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('reports.create', compact('categories'));
    }

    public function store(StoreReportRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('reports', 'public');
        }

        $validated['user_id'] = auth()->id();

        Report::create($validated);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dibuat.');
    }

    public function edit(Report $report)
    {
        $this->authorize('update', $report);

        $categories = Category::all();

        return view('reports.edit', compact('report', 'categories'));
    }

    public function update(UpdateReportRequest $request, Report $report)
    {
        $this->authorize('update', $report);

        $validated = $request->validated();

        if ($request->hasFile('image')) {
            if ($report->image) {
                Storage::disk('public')->delete($report->image);
            }
            $validated['image'] = $request->file('image')->store('reports', 'public');
        }

        $report->update($validated);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Report $report)
    {
        $this->authorize('delete', $report);

        if ($report->image) {
            Storage::disk('public')->delete($report->image);
        }

        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dihapus.');
    }

    public function show(Report $report)
    {
        $report->load(['category', 'user']);

        $userClaim = null;
        if (auth()->check()) {
            $userClaim = $report->claims()
                ->where('user_id', auth()->id())
                ->first();
        }

        $alreadyClaimed = $userClaim !== null;

        return view('reports.show', compact('report', 'alreadyClaimed', 'userClaim'));
    }

    public function downloadImage(Report $report)
    {
        abort_if(!$report->image || !Storage::disk('public')->exists($report->image), 404);

        return Storage::disk('public')->download($report->image);
    }
}
