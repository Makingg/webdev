@extends('layouts.app')

@section('title', 'Unit Status Monitoring')

@section('content')
<h1>Unit Status Monitoring</h1>

<div class="form-section">
    <h3>Update Unit Status</h3>
    <form action="{{ route('status.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="terminal_number" class="form-label">Terminal Number *</label>
                <select class="form-select @error('terminal_number') is-invalid @enderror"
                        id="terminal_number" name="terminal_number" required>
                    <option value="">Select Terminal</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->terminal_number }}" @selected(old('terminal_number') === $unit->terminal_number)>
                            {{ $unit->terminal_number }} - {{ $unit->unit_label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status *</label>
                <select class="form-select @error('status') is-invalid @enderror"
                        id="status" name="status" required>
                    <option value="">Select Status</option>
                    <option value="Active" @selected(old('status') === 'Active')>Active</option>
                    <option value="Under Maintenance" @selected(old('status') === 'Under Maintenance')>Under Maintenance</option>
                    <option value="Inactive" @selected(old('status') === 'Inactive')>Inactive</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="log_date" class="form-label">Log Date *</label>
                <input type="date" class="form-control @error('log_date') is-invalid @enderror"
                       id="log_date" name="log_date" value="{{ old('log_date', now()->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control @error('notes') is-invalid @enderror"
                          id="notes" name="notes" rows="3" placeholder="Add any notes about the status change">{{ old('notes') }}</textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update Status</button>
    </form>
</div>

<h2>Status Logs</h2>
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr style="color: white; background-color: #2d3748 !important;">
                <th style="color: white; background-color: #2d3748 !important;">Terminal</th>
                <th style="color: white; background-color: #2d3748 !important;">Status</th>
                <th style="color: white; background-color: #2d3748 !important;">Log Date</th>
                <th style="color: white; background-color: #2d3748 !important;">Notes</th>
                <th style="color: white; background-color: #2d3748 !important;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($statusLogs as $log)
                <tr style="color: white;">
                    <td style="color: white;">{{ $log->terminal_number }}</td>
                    <td>
                        <span class="badge" style="background-color: {{ $log->status === 'Active' ? '#28a745' : ($log->status === 'Under Maintenance' ? '#ffc107' : '#dc3545') }}; color: white;">
                            {{ $log->status }}
                        </span>
                    </td>
                    <td style="color: white;">{{ $log->log_date->format('M d, Y') }}</td>
                    <td style="color: white;">{{ $log->notes ?: 'No notes' }}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editStatusModal" onclick="editStatus({{ json_encode($log) }})">Edit</button>
                        <form action="{{ route('status.destroy', $log->log_id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No status logs yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editStatusModal" tabindex="-1" aria-labelledby="editStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: #0a0f1e; color: white;">
            <div class="modal-header">
                <h5 class="modal-title" id="editStatusModalLabel">Edit Status Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editStatusForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editStatusTerminal" class="form-label">Terminal Number</label>
                        <select class="form-select" id="editStatusTerminal" name="terminal_number" required>
                            @foreach($units as $unit)
                                <option value="{{ $unit->terminal_number }}">{{ $unit->terminal_number }} - {{ $unit->unit_label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editStatusValue" class="form-label">Status</label>
                        <select class="form-select" id="editStatusValue" name="status" required>
                            <option value="Active">Active</option>
                            <option value="Under Maintenance">Under Maintenance</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editStatusDate" class="form-label">Log Date</label>
                        <input type="date" class="form-control" id="editStatusDate" name="log_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="editStatusNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="editStatusNotes" name="notes" rows="3"></textarea>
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
function editStatus(log) {
    document.getElementById('editStatusForm').action = '/status/' + log.log_id;
    document.getElementById('editStatusTerminal').value = log.terminal_number;
    document.getElementById('editStatusValue').value = log.status;
    document.getElementById('editStatusDate').value = log.log_date;
    document.getElementById('editStatusNotes').value = log.notes || '';
}
</script>
@endsection
