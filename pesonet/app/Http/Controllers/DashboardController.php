<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Collection;
use App\Models\MaintenanceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUnits = Unit::count();
        $activeUnits = Unit::where('status', 'Active')->count();
        
        // Latest revenue (most recent collection)
        $latestRevenue = Collection::latest('collection_date')
            ->latest('created_at')
            ->first();
        $todayRevenue = $latestRevenue ? $latestRevenue->amount_collected : 0;
        
        // Maintenance count
        $maintenanceCount = Unit::where('status', 'Under Maintenance')->count();
        
        // Recent collections (last 10)
        $recentCollections = Collection::with('unit')
            ->orderBy('collection_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('dashboard', compact(
            'totalUnits',
            'activeUnits',
            'todayRevenue',
            'maintenanceCount',
            'recentCollections'
        ));
    }
}

