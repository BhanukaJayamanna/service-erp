@extends('layouts.enterprise')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Customer Analysis Report</h1>
        <div>
            <a href="{{ route('reports.customer-analysis', ['format' => 'pdf']) }}" class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Download PDF
            </a>
            <a href="{{ route('reports.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Customers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $summary['total_customers'] }}</div>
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
                                Active Customers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $summary['active_customers'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">LKR {{ number_format($summary['total_revenue'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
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
                                Avg Customer Value</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">LKR {{ number_format($summary['average_customer_value'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Analysis Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Customer Analysis Details</h6>
        </div>
        <div class="card-body">
            @if($customerData->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered" id="customerTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Total Jobs</th>
                            <th>Total Spent</th>
                            <th>Average Job Value</th>
                            <th>Vehicles</th>
                            <th>Last Visit</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customerData as $data)
                        <tr>
                            <td>
                                <a href="{{ route('customers.show', $data['customer']) }}">
                                    {{ $data['customer']->name }}
                                </a>
                                <br>
                                <small class="text-muted">{{ $data['customer']->email ?? 'No email' }}</small>
                            </td>
                            <td>
                                <span class="badge badge-primary">{{ $data['total_jobs'] }}</span>
                            </td>
                            <td>
                                <strong class="text-success">LKR {{ number_format($data['total_spent'], 2) }}</strong>
                            </td>
                            <td>
                                LKR {{ number_format($data['average_job_value'], 2) }}
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $data['vehicles_count'] }}</span>
                            </td>
                            <td>
                                @if($data['last_visit'])
                                    {{ \Carbon\Carbon::parse($data['last_visit'])->format('M d, Y') }}
                                    <br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($data['last_visit'])->diffForHumans() }}</small>
                                @else
                                    <span class="text-muted">No visits</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $daysSinceLastVisit = $data['last_visit'] ? \Carbon\Carbon::parse($data['last_visit'])->diffInDays(now()) : null;
                                    if (!$data['last_visit'] || $daysSinceLastVisit > 180) {
                                        $statusClass = 'danger';
                                        $statusText = 'Inactive';
                                    } elseif ($daysSinceLastVisit > 90) {
                                        $statusClass = 'warning';
                                        $statusText = 'At Risk';
                                    } else {
                                        $statusClass = 'success';
                                        $statusText = 'Active';
                                    }
                                @endphp
                                <span class="badge badge-{{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('customers.show', $data['customer']) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($data['customer']->phone)
                                    <button class="btn btn-sm btn-outline-success" onclick="sendSMS('{{ $data['customer']->id }}')">
                                        <i class="fas fa-sms"></i>
                                    </button>
                                    @endif
                                    @if($data['customer']->email)
                                    <a href="mailto:{{ $data['customer']->email }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-users fa-3x text-gray-300 mb-3"></i>
                <h5 class="text-gray-500">No Customer Data</h5>
                <p class="text-gray-400">No customer data available for analysis.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Additional Analytics -->
    @if($customerData->count() > 0)
    <div class="row">
        <!-- Top Customers -->
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top 10 Customers by Revenue</h6>
                </div>
                <div class="card-body">
                    @foreach($customerData->take(10) as $data)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-success">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="small text-gray-500">{{ $data['customer']->name }}</div>
                            <div class="font-weight-bold">LKR {{ number_format($data['total_spent'], 2) }}</div>
                            <small class="text-muted">{{ $data['total_jobs'] }} jobs</small>
                        </div>
                        <div class="text-success font-weight-bold">
                            <a href="{{ route('customers.show', $data['customer']) }}" class="btn btn-sm btn-outline-primary">
                                View
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Customer Segments -->
        <div class="col-xl-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Customer Segments</h6>
                </div>
                <div class="card-body">
                    @php
                        $highValue = $customerData->where('total_spent', '>=', 1000)->count();
                        $mediumValue = $customerData->where('total_spent', '>=', 500)->where('total_spent', '<', 1000)->count();
                        $lowValue = $customerData->where('total_spent', '<', 500)->count();
                        $newCustomers = $customerData->filter(function($data) {
                            return $data['last_visit'] && \Carbon\Carbon::parse($data['last_visit'])->diffInDays(now()) <= 30;
                        })->count();
                        $atRisk = $customerData->filter(function($data) {
                            return $data['last_visit'] && \Carbon\Carbon::parse($data['last_visit'])->diffInDays(now()) > 90 && \Carbon\Carbon::parse($data['last_visit'])->diffInDays(now()) <= 180;
                        })->count();
                        $inactive = $customerData->filter(function($data) {
                            return !$data['last_visit'] || \Carbon\Carbon::parse($data['last_visit'])->diffInDays(now()) > 180;
                        })->count();
                    @endphp

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>High Value (>$1000)</span>
                            <span class="badge badge-success badge-pill">{{ $highValue }}</span>
                        </div>
                        <div class="progress mt-1" style="height: 10px;">
                            <div class="progress-bar bg-success" style="width: {{ $customerData->count() > 0 ? ($highValue / $customerData->count()) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Medium Value ($500-$999)</span>
                            <span class="badge badge-warning badge-pill">{{ $mediumValue }}</span>
                        </div>
                        <div class="progress mt-1" style="height: 10px;">
                            <div class="progress-bar bg-warning" style="width: {{ $customerData->count() > 0 ? ($mediumValue / $customerData->count()) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Low Value (<$500)</span>
                            <span class="badge badge-info badge-pill">{{ $lowValue }}</span>
                        </div>
                        <div class="progress mt-1" style="height: 10px;">
                            <div class="progress-bar bg-info" style="width: {{ $customerData->count() > 0 ? ($lowValue / $customerData->count()) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Recent Customers</span>
                            <span class="badge badge-primary badge-pill">{{ $newCustomers }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>At Risk</span>
                            <span class="badge badge-warning badge-pill">{{ $atRisk }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Inactive</span>
                            <span class="badge badge-danger badge-pill">{{ $inactive }}</span>
                        </div>
                    </div>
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
    $('#customerTable').DataTable({
        "order": [[ 2, "desc" ]],
        "pageLength": 25
    });
});

function sendSMS(customerId) {
    // This would integrate with your SMS system
    alert('SMS functionality would be integrated here for customer ID: ' + customerId);
}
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
