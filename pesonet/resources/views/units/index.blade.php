@extends('layouts.app')

@section('title', 'Units')

@section('content')
<h1>Units</h1>

<div class="form-section">
    <h3>Register New Unit</h3>
    <form action="{{ route('units.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="terminal_number" class="form-label">Terminal Number *</label>
                <input type="text" class="form-control @error('terminal_number') is-invalid @enderror"
                       id="terminal_number" name="terminal_number" value="{{ old('terminal_number') }}"
                       placeholder="TN-001" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="unit_label" class="form-label">Unit Label *</label>
                <input type="text" class="form-control @error('unit_label') is-invalid @enderror"
                       id="unit_label" name="unit_label" value="{{ old('unit_label') }}"
                       placeholder="Unit 1" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="activation_date" class="form-label">Activation Date *</label>
                <input type="date" class="form-control @error('activation_date') is-invalid @enderror"
                       id="activation_date" name="activation_date" value="{{ old('activation_date') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status *</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="">Select Status</option>
                    <option value="Active" @selected(old('status') === 'Active')>Active</option>
                    <option value="Under Maintenance" @selected(old('status') === 'Under Maintenance')>Under Maintenance</option>
                    <option value="Inactive" @selected(old('status') === 'Inactive')>Inactive</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Register Unit</button>
    </form>
</div>

<h2>Registered Units</h2>
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr style="color: white; background-color: #2d3748 !important;">
                <th style="color: white; background-color: #2d3748 !important;">Terminal</th>
                <th style="color: white; background-color: #2d3748 !important;">Label</th>
                <th style="color: white; background-color: #2d3748 !important;">Status</th>
                <th style="color: white; background-color: #2d3748 !important;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($units as $unit)
                <tr style="color: white;">
                    <td style="color: white;">{{ $unit->terminal_number }}</td>
                    <td style="color: white;">{{ $unit->unit_label }}</td>
                    <td style="color: white;">{{ $unit->status }}</td>
                    <td>
                        <form action="{{ route('units.destroy', $unit->terminal_number) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this unit?');">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No units registered yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
