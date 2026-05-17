<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    
    public function index()
    {
        return view('reports.index', [
            'report' => collect(),
            'grandTotal' => 0,
            'filters' => null,
        ]);
    }

    /**
     * Generate reports based on date range
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        // Get revenue by terminal
        $report = Collection::whereBetween('collection_date', [$validated['start_date'], $validated['end_date']])
            ->selectRaw('terminal_number, SUM(amount_collected) as total_revenue')
            ->with('unit')
            ->groupBy('terminal_number')
            ->get();

        // Calculate grand total
        $grandTotal = $report->sum('total_revenue');

        return view('reports.index', [
            'report' => $report,
            'grandTotal' => $grandTotal,
            'filters' => $validated,
        ]);
    }
}
