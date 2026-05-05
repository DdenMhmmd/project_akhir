<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Unit;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $totalReports = Report::count();
        $pendingReports = Report::where('status', 'pending')->count();
        $generatedReports = Report::where('status', 'generated')->count();
        $failedReports = Report::where('status', 'failed')->count();

        $recentReports = Report::where('created_at', '>=', now()->subDays(7))->count();

        $previousWeekReports = Report::whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])->count();
        $growthPercentage = $previousWeekReports > 0
            ? round(($recentReports - $previousWeekReports) / $previousWeekReports * 100)
            : 100;

        $stats = [
            'total_reports' => $totalReports,
            'pending_reports' => $pendingReports,
            'generated_reports' => $generatedReports,
            'failed_reports' => $failedReports,
            'recent_reports' => $recentReports,
            'growth_percentage' => $growthPercentage,
        ];

        $months = [];
        $reportData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            $reportData[] = Report::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        $reportsByUnitType = DB::table('reports')
            ->leftJoin('units', 'reports.unit_id', '=', 'units.id')
            ->select('units.jenis', DB::raw('count(*) as total'))
            ->groupBy('units.jenis')
            ->get();

        $query = Report::with('unit', 'createdBy');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('report_id', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhereHas('unit', function ($unitQuery) use ($search) {
                      $unitQuery->where('nama', 'like', "%{$search}%")
                          ->orWhere('kode', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $reports = $query->latest()->paginate(10);

        return view('admin.report.index', compact('stats', 'reports', 'reportData', 'reportsByUnitType', 'months'));
    }

    public function create()
    {
        $units = Unit::select('id', 'nama', 'kode')->orderBy('nama')->get();
        return view('admin.report.create', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'unit_id' => 'nullable|exists:units,id',
            'type' => 'required|in:ratings,feedback,unit_analysis,monthly_summary,custom',
            'date_range_start' => 'nullable|date',
            'date_range_end' => 'nullable|date|after_or_equal:date_range_start',
            'format' => 'required|in:pdf,excel,csv',
            'include_charts' => 'nullable|boolean',
            'include_tables' => 'nullable|boolean',
            'include_summary' => 'nullable|boolean',
        ]);

        $reportId = 'RPT-' . strtoupper(uniqid());

        $report = Report::create([
            'report_id' => $reportId,
            'title' => $validated['title'],
            'unit_id' => $validated['unit_id'],
            'type' => $validated['type'],
            'date_range_start' => $validated['date_range_start'],
            'date_range_end' => $validated['date_range_end'],
            'format' => $validated['format'],
            'config' => json_encode([
                'include_charts' => $validated['include_charts'] ?? false,
                'include_tables' => $validated['include_tables'] ?? false,
                'include_summary' => $validated['include_summary'] ?? false,
            ]),
            'status' => 'pending',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.report.index')
            ->with('success', 'Report created successfully. It will be generated shortly.');
    }

    public function show(string $id)
    {
        $report = Report::with('unit', 'createdBy')->findOrFail($id);

        $config = json_decode($report->config, true) ?? [];
        $reportData = [];

        if ($config['include_summary'] ?? true) {
            $reportData['summary'] = [
                'total_ratings' => Rating::count(),
                'average_rating' => Rating::avg('rating') ?? 0,
                'total_units' => Unit::count(),
            ];
        }

        return view('admin.report.show', compact('report', 'reportData'));
    }

    public function edit(string $id)
    {
        $report = Report::findOrFail($id);
        $units = Unit::select('id', 'nama', 'kode')->orderBy('nama')->get();

        return view('admin.report.edit', compact('report', 'units'));
    }

    public function update(Request $request, string $id)
    {
        $report = Report::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'unit_id' => 'nullable|exists:units,id',
            'type' => 'required|in:ratings,feedback,unit_analysis,monthly_summary,custom',
            'date_range_start' => 'nullable|date',
            'date_range_end' => 'nullable|date|after_or_equal:date_range_start',
            'format' => 'required|in:pdf,excel,csv',
            'include_charts' => 'nullable|boolean',
            'include_tables' => 'nullable|boolean',
            'include_summary' => 'nullable|boolean',
        ]);

        $report->update([
            'title' => $validated['title'],
            'unit_id' => $validated['unit_id'],
            'type' => $validated['type'],
            'date_range_start' => $validated['date_range_start'],
            'date_range_end' => $validated['date_range_end'],
            'format' => $validated['format'],
            'config' => json_encode([
                'include_charts' => $validated['include_charts'] ?? false,
                'include_tables' => $validated['include_tables'] ?? false,
                'include_summary' => $validated['include_summary'] ?? false,
            ]),
        ]);

        return redirect()->route('admin.report.index')
            ->with('success', 'Report updated successfully.');
    }

    public function destroy(string $id)
    {
        $report = Report::findOrFail($id);

        if ($report->file_path && file_exists(storage_path('app/' . $report->file_path))) {
            unlink(storage_path('app/' . $report->file_path));
        }

        $report->delete();

        return redirect()->route('admin.report.index')
            ->with('success', 'Report deleted successfully.');
    }

    public function download(string $id)
    {
        $report = Report::findOrFail($id);

        if ($report->status !== 'generated') {
            return back()->with('error', 'Report is not ready for download yet.');
        }

        if (!$report->file_path || !file_exists(storage_path('app/' . $report->file_path))) {
            return back()->with('error', 'Report file not found.');
        }

        return response()->download(storage_path('app/' . $report->file_path), $report->title . '.' . $report->format);
    }

    public function regenerate(string $id)
    {
        $report = Report::findOrFail($id);
        $report->update(['status' => 'pending']);

        return back()->with('success', 'Report regeneration started.');
    }
}
