@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1>Dashboard</h1>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-value">{{ $totalUnits }}</div>
            <div class="stat-label">Total Units</div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-value">&#8369;{{ number_format($todayRevenue, 2) }}</div>
            <div class="stat-label">Latest Revenue</div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-value">{{ $activeUnits }}</div>
            <div class="stat-label">Active Units</div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-value">{{ $maintenanceCount }}</div>
            <div class="stat-label">Maintenance Count</div>
        </div>
    </div>
</div>

<h2>Recent Collections</h2>
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr style="color: white; background-color: #2d3748 !important;">
                <th style="color: white; background-color: #2d3748 !important;">Terminal</th>
                <th style="color: white; background-color: #2d3748 !important;">Date</th>
                <th style="color: white; background-color: #2d3748 !important;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentCollections as $collection)
                <tr style="color: white;">
                    <td style="color: white;">{{ $collection->terminal_number }}</td>
                    <td style="color: white;">{{ $collection->collection_date->format('M d, Y') }}</td>
                    <td style="color: white;">&#8369;{{ number_format($collection->amount_collected, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No collections recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
