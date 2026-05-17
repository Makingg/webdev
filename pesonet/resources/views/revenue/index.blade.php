@extends('layouts.app')

@section('title', 'Revenue')

@section('content')
<h1>Daily Revenue Entry</h1>

<div class="form-section">
    <h3>Record Revenue Collection</h3>
    <form action="{{ route('revenue.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="terminal_number" class="form-label">Terminal Number *</label>
                <select class="form-select @error('terminal_number') is-invalid @enderror"
                        id="terminal_number" name="terminal_number" required>
                    <option value="">Select Terminal</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->terminal_number }}" @selected(old('terminal_number') === $unit->terminal_number)>
                            {{ $unit->terminal_number }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="collection_date" class="form-label">Date *</label>
                <input type="date" class="form-control @error('collection_date') is-invalid @enderror"
                       id="collection_date" name="collection_date" value="{{ old('collection_date', now()->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="amount_collected" class="form-label">Amount Collected (&#8369;) *</label>
                <input type="number" class="form-control @error('amount_collected') is-invalid @enderror"
                       id="amount_collected" name="amount_collected" value="{{ old('amount_collected') }}"
                       placeholder="0.00" step="0.01" min="0.01" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>

<h2>Revenue Logs</h2>

<!-- Filter Form -->
<div class="form-section" style="margin-bottom: 1.5rem;">
    <form method="GET" action="{{ route('revenue.index') }}" class="row g-3">
        <div class="col-md-6">
            <label for="filter_terminal" class="form-label">Filter by Unit</label>
            <select class="form-select" id="filter_terminal" name="terminal_number" onchange="this.form.submit()">
                <option value="">All Units</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->terminal_number }}" @selected($filter === $unit->terminal_number)>
                        {{ $unit->terminal_number }} - {{ $unit->unit_label }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>
</div>

<!-- Total Revenue Summary -->
<div class="form-section" style="margin-bottom: 1.5rem; background-color: #16212f; border-left: 4px solid #00bfff;">
    <div style="font-size: 0.9rem; color: #b3c0cf; margin-bottom: 0.5rem;">
        {{ $filter ? 'Unit ' . $filter . ' Total' : 'All Units Total' }}
    </div>
    <div style="font-size: 1.8rem; font-weight: 700; color: #00bfff;">
        &#8369;{{ number_format($totalRevenue, 2) }}
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr style="color: white; background-color: #2d3748 !important;">
                <th style="color: white; background-color: #2d3748 !important;">Terminal</th>
                <th style="color: white; background-color: #2d3748 !important;">Date</th>
                <th style="color: white; background-color: #2d3748 !important;">Amount</th>
                <th style="color: white; background-color: #2d3748 !important;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($revenues as $revenue)
                <tr style="color: white;">
                    <td style="color: white;">{{ $revenue->terminal_number }}</td>
                    <td style="color: white;">{{ $revenue->collection_date->format('M d, Y') }}</td>
                    <td style="color: white;">&#8369;{{ number_format($revenue->amount_collected, 2) }}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editRevenueModal" onclick="editRevenue({{ json_encode($revenue) }})">Edit</button>
                        <form action="{{ route('revenue.destroy', $revenue->collection_id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No revenue records yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editRevenueModal" tabindex="-1" aria-labelledby="editRevenueModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: #0a0f1e; color: white;">
            <div class="modal-header">
                <h5 class="modal-title" id="editRevenueModalLabel">Edit Revenue</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editRevenueForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editTerminal" class="form-label">Terminal Number</label>
                        <select class="form-select" id="editTerminal" name="terminal_number" required>
                            @foreach($units as $unit)
                                <option value="{{ $unit->terminal_number }}">{{ $unit->terminal_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editDate" class="form-label">Date</label>
                        <input type="date" class="form-control" id="editDate" name="collection_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="editAmount" class="form-label">Amount</label>
                        <input type="number" class="form-control" id="editAmount" name="amount_collected" step="0.01" min="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editRevenue(revenue) {
    document.getElementById('editRevenueForm').action = '/revenue/' + revenue.collection_id;
    document.getElementById('editTerminal').value = revenue.terminal_number;
    document.getElementById('editDate').value = revenue.collection_date;
    document.getElementById('editAmount').value = revenue.amount_collected;
}
</script>
@endsection
