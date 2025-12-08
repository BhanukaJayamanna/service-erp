@extends('layouts.enterprise')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Employee Payroll</h1>
        <div>
            <button class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm" data-toggle="modal" data-target="#generatePayrollModal">
                <i class="fas fa-plus fa-sm text-white-50"></i> Generate Payroll
            </button>
            <a href="{{ route('employees.show', $employee) }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Employee
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Employee Summary -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Employee Summary</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <h5>{{ $employee->first_name }} {{ $employee->last_name }}</h5>
                        <p class="text-gray-600">{{ $employee->position }}</p>
                        <hr>
                        <div class="mb-3">
                            <strong>Employee ID:</strong>
                            <p>{{ $employee->employee_id }}</p>
                        </div>
                        <div class="mb-3">
                            <strong>Hourly Rate:</strong>
                            <p class="text-success">${{ number_format($employee->hourly_rate, 2) }}</p>
                        </div>
                        <div class="mb-3">
                            <strong>Department:</strong>
                            <p>{{ $employee->department ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payroll Summary Cards -->
        <div class="col-lg-8">
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Earnings</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($payrollSummary['total_earnings'] ?? 0, 2) }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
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
                                        This Month</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($payrollSummary['current_month'] ?? 0, 2) }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Regular Hours</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $payrollSummary['total_regular_hours'] ?? 0 }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-gray-300"></i>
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
                                        Overtime Hours</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $payrollSummary['total_overtime_hours'] ?? 0 }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-business-time fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payroll History -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Payroll History</h6>
        </div>
        <div class="card-body">
            @if($employee->payrolls->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered" id="payrollTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Pay Period</th>
                            <th>Regular Hours</th>
                            <th>Overtime Hours</th>
                            <th>Regular Pay</th>
                            <th>Overtime Pay</th>
                            <th>Bonus</th>
                            <th>Deductions</th>
                            <th>Total Pay</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employee->payrolls as $payroll)
                        <tr>
                            <td>{{ $payroll->pay_period_start->format('Y/m/d') }} - {{ $payroll->pay_period_end->format('Y/m/d') }}</td>
                            <td>{{ $payroll->regular_hours }} hrs</td>
                            <td>{{ $payroll->overtime_hours }} hrs</td>
                            <td>${{ number_format($payroll->regular_pay, 2) }}</td>
                            <td>${{ number_format($payroll->overtime_pay, 2) }}</td>
                            <td>${{ number_format($payroll->bonus, 2) }}</td>
                            <td>${{ number_format($payroll->deductions, 2) }}</td>
                            <td class="font-weight-bold">${{ number_format($payroll->total_pay, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ $payroll->status === 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($payroll->status) }}
                                </span>
                            </td>
                            <td>{{ $payroll->created_at->format('M d, Y') }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewPayrollDetails({{ $payroll->id }})">
                                    View
                                </button>
                                @if($payroll->status === 'pending')
                                <button class="btn btn-sm btn-outline-success" onclick="markAsPaid({{ $payroll->id }})">
                                    Mark Paid
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-money-bill-wave fa-3x text-gray-300 mb-3"></i>
                <h5 class="text-gray-500">No Payroll Records</h5>
                <p class="text-gray-400">Generate the first payroll for this employee.</p>
                <button class="btn btn-primary" data-toggle="modal" data-target="#generatePayrollModal">
                    Generate First Payroll
                </button>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Generate Payroll Modal -->
<div class="modal fade" id="generatePayrollModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('employees.generate-payroll') }}" method="POST">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                <div class="modal-header">
                    <h5 class="modal-title">Generate Payroll</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pay_period_start">Pay Period Start</label>
                                <input type="date" class="enterprise-input" id="pay_period_start" name="pay_period_start" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pay_period_end">Pay Period End</label>
                                <input type="date" class="enterprise-input" id="pay_period_end" name="pay_period_end" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="regular_hours">Regular Hours</label>
                                <input type="number" step="0.01" class="enterprise-input" id="regular_hours" name="regular_hours" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="overtime_hours">Overtime Hours</label>
                                <input type="number" step="0.01" class="enterprise-input" id="overtime_hours" name="overtime_hours" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bonus">Bonus</label>
                                <input type="number" step="0.01" class="enterprise-input" id="bonus" name="bonus" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="deductions">Deductions</label>
                                <input type="number" step="0.01" class="enterprise-input" id="deductions" name="deductions" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <strong>Current Hourly Rate:</strong> ${{ number_format($employee->hourly_rate, 2) }}<br>
                        <strong>Overtime Rate (1.5x):</strong> ${{ number_format($employee->hourly_rate * 1.5, 2) }}
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="enterprise-input" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Generate Payroll</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#payrollTable').DataTable({
        "order": [[ 9, "desc" ]]
    });

    // Auto-calculate hours based on date range
    $('#pay_period_start, #pay_period_end').change(function() {
        if($('#pay_period_start').val() && $('#pay_period_end').val()) {
            // You can add logic here to auto-calculate hours from attendance records
        }
    });
});

function viewPayrollDetails(payrollId) {
    // Implement view payroll details functionality
    alert('View payroll details for ID: ' + payrollId);
}

function markAsPaid(payrollId) {
    if(confirm('Mark this payroll as paid?')) {
        // Implement mark as paid functionality
        alert('Marked as paid: ' + payrollId);
    }
}
</script>
@endsection
