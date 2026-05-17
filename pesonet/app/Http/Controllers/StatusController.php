<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\MaintenanceLog;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    /**
     * Display status monitoring page
     */
    public function index()
    {
        $units = Unit::orderBy('terminal_number')->get();
        $statusLogs = MaintenanceLog::with('unit')
            ->orderBy('log_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('status.index', compact('units', 'statusLogs'));
    }

    /**
     * Store a new status update
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'terminal_number' => ['required', 'exists:units,terminal_number'],
            'status' => ['required', 'in:Active,Under Maintenance,Inactive'],
            'notes' => ['nullable', 'string'],
            'log_date' => ['required', 'date'],
        ]);

        $validated['log_id'] = MaintenanceLog::nextLogId();
        MaintenanceLog::create($validated);
        Unit::where('terminal_number', $validated['terminal_number'])->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('status.index')->with('success', 'Status updated successfully.');
    }

    /**
     * Update a status log entry
     */
    public function update(Request $request, $log_id)
    {
        $log = MaintenanceLog::findOrFail($log_id);
        
        $validated = $request->validate([
            'terminal_number' => ['required', 'exists:units,terminal_number'],
            'status' => ['required', 'in:Active,Under Maintenance,Inactive'],
            'notes' => ['nullable', 'string'],
            'log_date' => ['required', 'date'],
        ]);

        $log->update($validated);
        Unit::where('terminal_number', $validated['terminal_number'])->update([
            'status' => $validated['status'],
        ]);
        return redirect()->route('status.index')->with('success', 'Status log updated successfully.');
    }

    /**
     * Delete a status log entry
     */
    public function destroy($log_id)
    {
        MaintenanceLog::findOrFail($log_id)->delete();
        return redirect()->route('status.index')->with('success', 'Status log deleted successfully.');
    }
}
