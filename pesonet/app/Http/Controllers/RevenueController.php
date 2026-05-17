<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Unit;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    /**
     * Display revenue management page
     */
    public function index(Request $request)
    {
        $units = Unit::orderBy('terminal_number')->get();
        $filter = $request->get('terminal_number', '');
        
        $revenues = Collection::with('unit')
            ->when($filter, function($query) use ($filter) {
                return $query->where('terminal_number', $filter);
            })
            ->orderBy('collection_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calculate total revenue
        $totalRevenue = $revenues->sum('amount_collected');
        
        return view('revenue.index', compact('units', 'revenues', 'filter', 'totalRevenue'));
    }

    /**
     * Store a new revenue entry
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'terminal_number' => ['required', 'exists:units,terminal_number'],
            'collection_date' => ['required', 'date'],
            'amount_collected' => ['required', 'numeric', 'min:0.01'],
        ]);

        Collection::create($validated);
        return redirect()->route('revenue.index')->with('success', 'Revenue recorded successfully.');
    }

    /**
     * Update a revenue entry
     */
    public function update(Request $request, $collection_id)
    {
        $revenue = Collection::findOrFail($collection_id);
        
        $validated = $request->validate([
            'terminal_number' => ['required', 'exists:units,terminal_number'],
            'collection_date' => ['required', 'date'],
            'amount_collected' => ['required', 'numeric', 'min:0.01'],
        ]);

        $revenue->update($validated);
        return redirect()->route('revenue.index')->with('success', 'Revenue updated successfully.');
    }

    /**
     * Delete a revenue entry
     */
    public function destroy($collection_id)
    {
        Collection::findOrFail($collection_id)->delete();
        return redirect()->route('revenue.index')->with('success', 'Revenue deleted successfully.');
    }
}

