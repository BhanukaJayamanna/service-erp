@extends('layouts.enterprise')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Employee Performance Report</h1>
        <div>
            <a href="{{ route('reports.employee-performance', ['format' => 'pdf']) }}" class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Download PDF
            </a>
            <a href="{{ route('reports.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Options</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.employee-performance') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" class="enterprise-input" id="start_date" name="start_date" value="{{ request('start_date', $startDate) }}" placeholder="yyyy/mm/dd">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" class="enterprise-input" id="end_date" name="end_date" value="{{ request('end_date', $endDate) }}" placeholder="yyyy/mm/dd">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="format">Export Format</label>
                            <select class="enterprise-input" id="format" name="format">
                                <option value="">View Report</option>
                                <option value="pdf">Download PDF</option>
                                <option value="excel">Download Excel</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-block">Generate Report</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Performance Summary -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Performance Summary ({{ \Carbon\Carbon::parse($startDate)->format('Y/m/d') }} - {{ \Carbon\Carbon::parse($endDate)->format('Y/m/d') }})</h6>
                </div>
                <div class="card-body">
                    @if($performanceData->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" id="performanceTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Position</th>
                                    <th>Total Days</th>
                                    <th>Present Days</th>
                                    <th>Absent Days</th>
                                    <th>Late Days</th>
                                    <th>Regular Hours</th>
                                    <th>Overtime Hours</th>
                                    <th>Attendance %</th>
                                    <th>Performance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($performanceData as $data)
                                @php
                                    $attendancePercent = $data['attendance_percentage'];
                                    $performanceClass = $attendancePercent >= 95 ? 'success' : ($attendancePercent >= 85 ? 'warning' : 'danger');
                                    $performanceText = $attendancePercent >= 95 ? 'Excellent' : ($attendancePercent >= 85 ? 'Good' : 'Needs Improvement');
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('employees.show', $data['employee']) }}">
                                            {{ $data['employee']->first_name }} {{ $data['employee']->last_name }}
                                        </a>
                                    </td>
                                    <td>{{ $data['employee']->position }}</td>
                                    <td>{{ $data['total_days'] }}</td>
                                    <td>{{ $data['present_days'] }}</td>
                                    <td>
                                        {{ $data['absent_days'] }}
                                        @if($data['absent_days'] > 0)
                                            <i class="fas fa-exclamation-triangle text-warning ml-1"></i>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $data['late_days'] }}
                                        @if($data['late_days'] > 0)
                                            <i class="fas fa-clock text-warning ml-1"></i>
                                        @endif
                                    </td>
                                    <td>{{ number_format($data['total_hours'], 1) }} hrs</td>
                                    <td>{{ number_format($data['overtime_hours'], 1) }} hrs</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-{{ $performanceClass }}" role="progressbar"
                                                 style="width: {{ $attendancePercent }}%"
                                                 aria-valuenow="{{ $attendancePercent }}" aria-valuemin="0" aria-valuemax="100">
                                                {{ number_format($attendancePercent, 1) }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $performanceClass }}">
                                            {{ $performanceText }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-gray-300 mb-3"></i>
                        <h5 class="text-gray-500">No Performance Data</h5>
                        <p class="text-gray-400">No employee performance data available for the selected period.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Charts -->
    @if($performanceData->count() > 0)
    <div class="row">
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Attendance Overview</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <h5 class="text-success">{{ $performanceData->sum('present_days') }}</h5>
                                <small>Total Present Days</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h5 class="text-warning">{{ $performanceData->sum('late_days') }}</h5>
                                <small>Total Late Days</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h5 class="text-danger">{{ $performanceData->sum('absent_days') }}</h5>
                                <small>Total Absent Days</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Hours Summary</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="text-center">
                                <h5 class="text-primary">{{ number_format($performanceData->sum('total_hours'), 1) }}</h5>
                                <small>Total Regular Hours</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-center">
                                <h5 class="text-info">{{ number_format($performanceData->sum('overtime_hours'), 1) }}</h5>
                                <small>Total Overtime Hours</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Performers -->
    <div class="row">
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Performers</h6>
                </div>
                <div class="card-body">
                    @foreach($performanceData->sortByDesc('attendance_percentage')->take(5) as $data)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-success">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="small text-gray-500">{{ $data['employee']->first_name }} {{ $data['employee']->last_name }}</div>
                            <div class="font-weight-bold">{{ number_format($data['attendance_percentage'], 1) }}% attendance</div>
                        </div>
                        <div class="text-success font-weight-bold">
                            {{ $data['present_days'] }}/{{ $data['total_days'] }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Needs Attention</h6>
                </div>
                <div class="card-body">
                    @php
                        $needsAttention = $performanceData->filter(function($data) {
                            return $data['attendance_percentage'] < 85 || $data['late_days'] > 3;
                        })->sortBy('attendance_percentage')->take(5);
                    @endphp

                    @if($needsAttention->count() > 0)
                        @foreach($needsAttention as $data)
                        <div class="d-flex align-items-center mb-3">
                            <div class="mr-3">
                                <div class="icon-circle bg-warning">
                                    <i class="fas fa-exclamation text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small text-gray-500">{{ $data['employee']->first_name }} {{ $data['employee']->last_name }}</div>
                                <div class="font-weight-bold">{{ number_format($data['attendance_percentage'], 1) }}% attendance</div>
                                @if($data['late_days'] > 3)
                                    <small class="text-warning">{{ $data['late_days'] }} late days</small>
                                @endif
                            </div>
                            <div class="text-warning font-weight-bold">
                                {{ $data['absent_days'] }} absent
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h6 class="text-success">All Good!</h6>
                            <small class="text-gray-500">All employees are performing well.</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#performanceTable').DataTable({
        "order": [[ 8, "desc" ]]
    });
});
</script>
@endsection

@section('styles')
<style>
.icon-circle {
    height: 2rem;
    width: 2rem;
    border-radius: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection
