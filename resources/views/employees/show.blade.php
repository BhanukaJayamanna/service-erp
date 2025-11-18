@extends('layouts.enterprise')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Employee Details</h1>
        <div>
            <a href="{{ route('employees.edit', $employee) }}" class="d-none d-sm-inline-block btn btn-sm btn-warning shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit Employee
            </a>
            <a href="{{ route('employees.payroll', $employee) }}" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm">
                <i class="fas fa-money-bill-wave fa-sm text-white-50"></i> Payroll
            </a>
            <a href="{{ route('employees.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Employees
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Employee Information -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Employee Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Name:</strong>
                                <p class="text-gray-900">{{ $employee->first_name }} {{ $employee->last_name }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Employee ID:</strong>
                                <p class="text-gray-900">{{ $employee->employee_id }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Biometric ID:</strong>
                                <p class="text-gray-900">{{ $employee->biometric_id ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Email:</strong>
                                <p class="text-gray-900">{{ $employee->email ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Phone:</strong>
                                <p class="text-gray-900">{{ $employee->phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Position:</strong>
                                <p class="text-gray-900">{{ $employee->position }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Department:</strong>
                                <p class="text-gray-900">{{ $employee->department ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Hourly Rate:</strong>
                                <p class="text-gray-900">${{ number_format($employee->hourly_rate, 2) }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Shift Time:</strong>
                                <p class="text-gray-900">{{ $employee->normal_start_time ?? 'N/A' }} - {{ $employee->normal_end_time ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Hire Date:</strong>
                                <p class="text-gray-900">{{ $employee->hire_date?->format('F d, Y') ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Status:</strong>
                        <span class="badge badge-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'inactive' ? 'warning' : 'danger') }}">
                            {{ ucfirst($employee->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Stats -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Employee Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <h4 class="text-primary">{{ $employee->attendances->count() }}</h4>
                            <span class="text-gray-600">Total Attendance Records</span>
                        </div>
                        <div class="mb-3">
                            <h4 class="text-info">{{ $employee->attendances->where('status', 'present')->count() }}</h4>
                            <span class="text-gray-600">Present Days</span>
                        </div>
                        <div class="mb-3">
                            <h4 class="text-warning">{{ $employee->attendances->where('status', 'absent')->count() }}</h4>
                            <span class="text-gray-600">Absent Days</span>
                        </div>
                        <div class="mb-3">
                            <h4 class="text-success">${{ number_format($employee->payrolls->sum('total_pay'), 2) }}</h4>
                            <span class="text-gray-600">Total Earnings</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('employees.attendance', $employee) }}" method="POST" class="mb-3">
                        @csrf
                        <input type="hidden" name="attendance_date" value="{{ date('Y-m-d') }}">
                        <button type="submit" class="btn btn-success btn-sm btn-block">Record Attendance</button>
                    </form>
                    <a href="{{ route('employees.payroll', $employee) }}" class="btn btn-info btn-sm btn-block">View Payroll</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance -->
    @if($employee->attendances->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Recent Attendance</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Break Start</th>
                            <th>Break End</th>
                            <th>Regular Hours</th>
                            <th>Overtime Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employee->attendances->take(10) as $attendance)
                        <tr>
                            <td>{{ $attendance->attendance_date->format('M d, Y') }}</td>
                            <td>{{ $attendance->clock_in ?? 'N/A' }}</td>
                            <td>{{ $attendance->clock_out ?? 'N/A' }}</td>
                            <td>{{ $attendance->break_start ?? 'N/A' }}</td>
                            <td>{{ $attendance->break_end ?? 'N/A' }}</td>
                            <td>{{ $attendance->regular_hours }} hrs</td>
                            <td>{{ $attendance->overtime_hours }} hrs</td>
                            <td>
                                <span class="badge badge-{{ $attendance->status === 'present' ? 'success' : ($attendance->status === 'absent' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Payrolls -->
    @if($employee->payrolls->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Recent Payrolls</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Pay Period</th>
                            <th>Regular Hours</th>
                            <th>Overtime Hours</th>
                            <th>Regular Pay</th>
                            <th>Overtime Pay</th>
                            <th>Deductions</th>
                            <th>Total Pay</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employee->payrolls->take(5) as $payroll)
                        <tr>
                            <td>{{ $payroll->pay_period_start->format('M d') }} - {{ $payroll->pay_period_end->format('M d, Y') }}</td>
                            <td>{{ $payroll->regular_hours }} hrs</td>
                            <td>{{ $payroll->overtime_hours }} hrs</td>
                            <td>${{ number_format($payroll->regular_pay, 2) }}</td>
                            <td>${{ number_format($payroll->overtime_pay, 2) }}</td>
                            <td>${{ number_format($payroll->deductions, 2) }}</td>
                            <td>${{ number_format($payroll->total_pay, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ $payroll->status === 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($payroll->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
