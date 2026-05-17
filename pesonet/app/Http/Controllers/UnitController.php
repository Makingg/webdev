<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceLog;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    
    public function index()
    {
        $units = Unit::orderBy('terminal_number')->get();
        return view('units.index', compact('units'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'terminal_number' => ['required', 'string', 'max:10', 'unique:units'],
            'unit_label' => ['required', 'string', 'max:50'],
            'activation_date' => ['required', 'date'],
            'status' => ['required', 'in:Active,Under Maintenance,Inactive'],
        ]);

        Unit::create($validated);

        if ($validated['status'] !== 'Active') {
            MaintenanceLog::create([
                'log_id' => MaintenanceLog::nextLogId(),
                'terminal_number' => $validated['terminal_number'],
                'status' => $validated['status'],
                'notes' => 'Initial status set during unit registration.',
                'log_date' => $validated['activation_date'],
            ]);
        }

        return redirect()->route('units.index')->with('success', 'Unit registered successfully.');
    }

    
    public function update(Request $request, string $terminal_number)
    {
        $unit = Unit::findOrFail($terminal_number);
        
        $validated = $request->validate([
            'unit_label' => ['sometimes', 'string', 'max:50'],
            'activation_date' => ['sometimes', 'date'],
            'status' => ['sometimes', 'in:Active,Under Maintenance,Inactive'],
        ]);

        $unit->update($validated);
        return redirect()->route('units.index')->with('success', 'Unit updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $terminal_number)
    {
        Unit::findOrFail($terminal_number)->delete();
        return redirect()->route('units.index')->with('success', 'Unit deleted successfully.');
    }
}
