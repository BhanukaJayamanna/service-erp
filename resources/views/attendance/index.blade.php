@extends('layouts.enterprise')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Attendance Management</h1>
        <div>
            <button class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm" data-toggle="modal" data-target="#bulkAttendanceModal">
                <i class="fas fa-users fa-sm text-white-50"></i> Bulk Attendance
            </button>
            <button class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm" data-toggle="modal" data-target="#attendanceReportModal">
                <i class="fas fa-chart-bar fa-sm text-white-50"></i> Generate Report
            </button>
        </div>
    </div>

    <!-- Attendance Summary Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Employees</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEmployees }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Present Today</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $presentToday }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Late Today</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $lateToday }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Absent Today</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $absentToday }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Filter -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Attendance</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('attendance.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date_from">Date From</label>
                            <input type="date" class="enterprise-input" id="date_from" name="date_from" value="{{ request('date_from') }}" placeholder="yyyy/mm/dd">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date_to">Date To</label>
                            <input type="date" class="enterprise-input" id="date_to" name="date_to" value="{{ request('date_to') }}" placeholder="yyyy/mm/dd">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="employee_id">Employee</label>
                            <select class="enterprise-input" id="employee_id" name="employee_id">
                                <option value="">All Employees</option>
                                @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="enterprise-input" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                <option value="half_day" {{ request('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                                <option value="leave" {{ request('status') == 'leave' ? 'selected' : '' }}>Leave</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('attendance.index') }}" class="btn btn-secondary">Clear</a>
            </form>
        </div>
    </div>

    <!-- Attendance Records -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Attendance Records</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="attendanceTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Date</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Break Time</th>
                            <th>Regular Hours</th>
                            <th>Overtime</th>
                            <th>Status</th>
                            <th>Late Minutes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendanceRecords as $record)
                        <tr>
                            <td>{{ $record->employee->first_name }} {{ $record->employee->last_name }}</td>
                            <td>{{ $record->attendance_date->format('Y/m/d') }}</td>
                            <td>{{ $record->clock_in ?? 'N/A' }}</td>
                            <td>{{ $record->clock_out ?? 'N/A' }}</td>
                            <td>
                                @if($record->break_start && $record->break_end)
                                    {{ $record->break_start }} - {{ $record->break_end }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $record->regular_hours }} hrs</td>
                            <td>{{ $record->overtime_hours }} hrs</td>
                            <td>
                                <span class="badge badge-{{ $record->status === 'present' ? 'success' : ($record->status === 'absent' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($record->status) }}
                                </span>
                            </td>
                            <td>{{ $record->late_minutes }} min</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="editAttendance({{ $record->id }})">
                                    Edit
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $attendanceRecords->links() }}
        </div>
    </div>
</div>

<!-- Bulk Attendance Modal -->
<div class="modal fade" id="bulkAttendanceModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Attendance Entry</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('attendance.bulk-create') }}" method="POST" id="bulkAttendanceForm">
                    @csrf
                    <div class="form-group">
                        <label for="bulk_date">Date</label>
                        <input type="date" class="form-control" id="bulk_date" name="date" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Status</th>
                                    <th>Clock In</th>
                                    <th>Clock Out</th>
                                    <th>Break Start</th>
                                    <th>Break End</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employees as $employee)
                                <tr>
                                    <td>
                                        {{ $employee->first_name }} {{ $employee->last_name }}
                                        <input type="hidden" name="employees[{{ $employee->id }}][employee_id]" value="{{ $employee->id }}">
                                    </td>
                                    <td>
                                        <select class="form-control form-control-sm" name="employees[{{ $employee->id }}][status]">
                                            <option value="present">Present</option>
                                            <option value="absent">Absent</option>
                                            <option value="half_day">Half Day</option>
                                            <option value="leave">Leave</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="time" class="form-control form-control-sm" name="employees[{{ $employee->id }}][clock_in]">
                                    </td>
                                    <td>
                                        <input type="time" class="form-control form-control-sm" name="employees[{{ $employee->id }}][clock_out]">
                                    </td>
                                    <td>
                                        <input type="time" class="form-control form-control-sm" name="employees[{{ $employee->id }}][break_start]">
                                    </td>
                                    <td>
                                        <input type="time" class="form-control form-control-sm" name="employees[{{ $employee->id }}][break_end]">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" form="bulkAttendanceForm" class="btn btn-success">Save Attendance</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Attendance Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Attendance</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editAttendanceForm" method="POST">
                    @csrf
                    @method('PUT')

                    <div id="editAttendanceContent">
                        <!-- Content will be loaded via AJAX -->
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" form="editAttendanceForm" class="btn btn-primary">Update</button>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Report Modal -->
<div class="modal fade" id="attendanceReportModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Attendance Report</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('reports.attendance') }}" method="GET" target="_blank">
                    <div class="form-group">
                        <label for="report_date_from">Date From</label>
                        <input type="date" class="form-control" id="report_date_from" name="date_from" required>
                    </div>

                    <div class="form-group">
                        <label for="report_date_to">Date To</label>
                        <input type="date" class="form-control" id="report_date_to" name="date_to" required>
                    </div>

                    <div class="form-group">
                        <label for="report_employee">Employee (Optional)</label>
                        <select class="form-control" id="report_employee" name="employee_id">
                            <option value="">All Employees</option>
                            @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->first_name }} {{ $employee->last_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="report_format">Format</label>
                        <select class="form-control" id="report_format" name="format">
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" form="attendanceReportForm" class="btn btn-info">Generate Report</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#attendanceTable').DataTable({
        "order": [[ 1, "desc" ]]
    });
});

function editAttendance(attendanceId) {
    // Load attendance data via AJAX
    fetch(`/api/attendance/${attendanceId}`)
        .then(response => response.json())
        .then(data => {
            // Populate edit form
            const content = `
                <div class="form-group">
                    <label>Employee</label>
                    <input type="text" class="form-control" value="${data.employee.first_name} ${data.employee.last_name}" readonly>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" class="form-control" name="attendance_date" value="${data.attendance_date}" required>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Clock In</label>
                            <input type="time" class="form-control" name="clock_in" value="${data.clock_in || ''}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Clock Out</label>
                            <input type="time" class="form-control" name="clock_out" value="${data.clock_out || ''}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Break Start</label>
                            <input type="time" class="form-control" name="break_start" value="${data.break_start || ''}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Break End</label>
                            <input type="time" class="form-control" name="break_end" value="${data.break_end || ''}">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select class="form-control" name="status" required>
                        <option value="present" ${data.status === 'present' ? 'selected' : ''}>Present</option>
                        <option value="absent" ${data.status === 'absent' ? 'selected' : ''}>Absent</option>
                        <option value="half_day" ${data.status === 'half_day' ? 'selected' : ''}>Half Day</option>
                        <option value="leave" ${data.status === 'leave' ? 'selected' : ''}>Leave</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea class="form-control" name="notes" rows="3">${data.notes || ''}</textarea>
                </div>
            `;

            document.getElementById('editAttendanceContent').innerHTML = content;
            document.getElementById('editAttendanceForm').action = `/attendance/${attendanceId}`;
            $('#editAttendanceModal').modal('show');
        });
}
</script>
@endsection
