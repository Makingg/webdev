@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<h1>Revenue Reports</h1>

<div class="form-section">
    <h3>Generate Report</h3>
    <form action="{{ route('reports.generate') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="start_date" class="form-label">Start Date *</label>
                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                       id="start_date" name="start_date" value="{{ old('start_date', $filters['start_date'] ?? '') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="end_date" class="form-label">End Date *</label>
                <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                       id="end_date" name="end_date" value="{{ old('end_date', $filters['end_date'] ?? '') }}" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Generate</button>
    </form>
</div>

@if($filters)
    <h2>Results</h2>
    <p style="color: #888;">
        Report Period: {{ \Carbon\Carbon::parse($filters['start_date'])->format('M d, Y') }} to {{ \Carbon\Carbon::parse($filters['end_date'])->format('M d, Y') }}
    </p>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Terminal</th>
                    <th>Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report as $item)
                    <tr>
                        <td>{{ $item->terminal_number }}</td>
                        <td>&#8369;{{ number_format($item->total_revenue, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center">No revenue data for the selected period.</td>
                    </tr>
                @endforelse
                @if($report->isNotEmpty())
                    <tr style="background-color: #1a2a3a; font-weight: 700;">
                        <td>Grand Total</td>
                        <td>&#8369;{{ number_format($grandTotal, 2) }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endif
@endsection
