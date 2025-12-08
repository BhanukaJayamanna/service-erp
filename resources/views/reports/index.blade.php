                                @extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Reports & Analytics
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                </svg>
                Comprehensive business intelligence and reporting
            </div>
        </div>
    </div>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Quick Reports Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Daily Operations -->
        <div class="enterprise-card rounded-xl hover:shadow-lg transition-shadow duration-200">
            <div class="px-6 py-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-sm font-medium text-gray-900">Daily Jobs</h3>
                        <p class="text-xs text-gray-500">Job completion summary</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('reports.daily-jobs') }}" class="enterprise-btn-primary text-xs w-full">Generate Report</a>
                </div>
            </div>
        </div>

        <!-- Monthly Sales -->
        <div class="enterprise-card rounded-xl hover:shadow-lg transition-shadow duration-200">
            <div class="px-6 py-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-sm font-medium text-gray-900">Monthly Sales</h3>
                        <p class="text-xs text-gray-500">Revenue analysis</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('reports.monthly-sales') }}" class="enterprise-btn-success text-xs w-full">Generate Report</a>
                </div>
            </div>
        </div>

        <!-- Customer Analysis -->
        <div class="enterprise-card rounded-xl hover:shadow-lg transition-shadow duration-200">
            <div class="px-6 py-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-sm font-medium text-gray-900">Customer Analysis</h3>
                        <p class="text-xs text-gray-500">Customer insights</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('reports.customer-analysis') }}" class="enterprise-btn-secondary text-xs w-full">Generate Report</a>
                </div>
            </div>
        </div>

        <!-- Employee Performance -->
        <div class="enterprise-card rounded-xl hover:shadow-lg transition-shadow duration-200">
            <div class="px-6 py-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-sm font-medium text-gray-900">Employee Performance</h3>
                        <p class="text-xs text-gray-500">Performance metrics</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('reports.employee-performance') }}" class="enterprise-btn-warning text-xs w-full">Generate Report</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Report Categories -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Employee Reports -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Employee Reports</h3>
                <p class="mt-1 text-sm text-gray-600">Workforce management and performance analytics</p>
            </div>
            <div class="px-6 py-6 space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Employee Directory</h4>
                        <p class="text-xs text-gray-500">Complete employee listing with details</p>
                    </div>
                    <a href="{{ route('employees.index') }}" class="enterprise-btn-primary text-xs">View Employees</a>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Payroll Summary</h4>
                        <p class="text-xs text-gray-500">Monthly payroll and cost analysis</p>
                    </div>
                    <button class="enterprise-btn-secondary text-xs" onclick="alert('Feature coming soon!')">Generate Report</button>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Attendance Summary</h4>
                        <p class="text-xs text-gray-500">Attendance tracking and analysis</p>
                    </div>
                    <button class="enterprise-btn-secondary text-xs" onclick="alert('Feature coming soon!')">Generate Report</button>
                </div>
            </div>
        </div>

        <!-- Financial Reports -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Financial Reports</h3>
                <p class="mt-1 text-sm text-gray-600">Revenue, costs, and profitability analysis</p>
            </div>
            <div class="px-6 py-6 space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Revenue Analysis</h4>
                        <p class="text-xs text-gray-500">Track revenue trends and profitability</p>
                    </div>
                    <button class="enterprise-btn-success text-xs" onclick="alert('Feature coming soon!')">Generate Report</button>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Profit & Loss</h4>
                        <p class="text-xs text-gray-500">Monthly P&L statements with breakdown</p>
                    </div>
                    <button class="enterprise-btn-secondary text-xs" onclick="alert('Feature coming soon!')">Generate Report</button>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Tax Reports</h4>
                        <p class="text-xs text-gray-500">Tax compliance and filing reports</p>
                    </div>
                    <button class="enterprise-btn-secondary text-xs" onclick="alert('Feature coming soon!')">Generate Report</button>
                </div>
            </div>
        </div>

        <!-- Inventory Reports -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Inventory Reports</h3>
                <p class="mt-1 text-sm text-gray-600">Stock levels, movements, and procurement analysis</p>
            </div>
            <div class="px-6 py-6 space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Stock Report</h4>
                        <p class="text-xs text-gray-500">Current stock levels by category</p>
                    </div>
                    <a href="{{ route('reports.inventory') }}" class="enterprise-btn-secondary text-xs">Generate Report</a>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Low Stock Alert</h4>
                        <p class="text-xs text-gray-500">Items requiring immediate attention</p>
                    </div>
                    <a href="{{ route('inventory.low-stock-reports') }}" class="enterprise-btn-danger text-xs">View Low Stock</a>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Purchase Orders</h4>
                        <p class="text-xs text-gray-500">Procurement tracking and analysis</p>
                    </div>
                    <a href="{{ route('purchase-orders.index') }}" class="enterprise-btn-success text-xs">View Orders</a>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Stock Movement</h4>
                        <p class="text-xs text-gray-500">Inventory movement tracking</p>
                    </div>
                    <button class="enterprise-btn-secondary text-xs" onclick="alert('Feature coming soon!')">View Movement</button>
                </div>
            </div>
        </div>

        <!-- Business Intelligence -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Business Intelligence</h3>
                <p class="mt-1 text-sm text-gray-600">Advanced analytics and insights</p>
            </div>
            <div class="px-6 py-6 space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Custom Reports</h4>
                        <p class="text-xs text-gray-500">Build and generate custom reports</p>
                    </div>
                    <button class="enterprise-btn-secondary text-xs" onclick="generateCustomReport()">Create Report</button>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Data Export</h4>
                        <p class="text-xs text-gray-500">Export data for external analysis</p>
                    </div>
                    <button class="enterprise-btn-success text-xs" onclick="exportData()">Export Data</button>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Scheduled Reports</h4>
                        <p class="text-xs text-gray-500">Automate report generation</p>
                    </div>
                    <button class="enterprise-btn-secondary text-xs" onclick="scheduleReport()">Schedule Report</button>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Analytics Dashboard</h4>
                        <p class="text-xs text-gray-500">Interactive business analytics</p>
                    </div>
                    <button class="enterprise-btn-warning text-xs" onclick="viewAnalytics()">View Analytics</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function generateCustomReport() {
    alert('Custom report builder feature coming soon! This will allow you to create tailored reports with specific metrics and time ranges.');
}

function exportData() {
    alert('Data export feature coming soon! You will be able to export data in various formats including CSV, Excel, and PDF.');
}

function scheduleReport() {
    alert('Report scheduling feature coming soon! You will be able to set up automatic report generation and email delivery.');
}

function viewAnalytics() {
    alert('Advanced analytics dashboard coming soon! This will provide interactive charts and business intelligence insights.');
}
</script>
@endsection
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-primary h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Employee Directory</h6>
                                    <p class="card-text text-sm">Complete list of all employees with details.</p>
                                    <a href="{{ route('employees.index') }}" class="btn btn-primary btn-sm">View Employees</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Reports -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Financial Reports</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-success h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Revenue Analysis</h6>
                                    <p class="card-text text-sm">Track revenue trends and profitability.</p>
                                    <a href="#" class="btn btn-success btn-sm" onclick="alert('Feature coming soon!')">Generate Report</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-info h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Profit & Loss</h6>
                                    <p class="card-text text-sm">Monthly P&L statements with detailed breakdown.</p>
                                    <a href="#" class="btn btn-info btn-sm" onclick="alert('Feature coming soon!')">Generate Report</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-warning h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Tax Reports</h6>
                                    <p class="card-text text-sm">Tax calculations and compliance reports.</p>
                                    <a href="#" class="btn btn-warning btn-sm" onclick="alert('Feature coming soon!')">Generate Report</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-danger h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Outstanding Invoices</h6>
                                    <p class="card-text text-sm">Track pending payments and follow-ups.</p>
                                    <a href="#" class="btn btn-danger btn-sm" onclick="alert('Feature coming soon!')">View Outstanding</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-primary btn-block" onclick="generateCustomReport()">
                                <i class="fas fa-chart-bar"></i> Custom Report
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-success btn-block" onclick="exportData()">
                                <i class="fas fa-download"></i> Export Data
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-info btn-block" onclick="scheduleReport()">
                                <i class="fas fa-clock"></i> Schedule Report
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-warning btn-block" onclick="viewAnalytics()">
                                <i class="fas fa-analytics"></i> Analytics Dashboard
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function generateCustomReport() {
    alert('Custom report builder will be available soon!');
}

function exportData() {
    alert('Data export functionality will be available soon!');
}

function scheduleReport() {
    alert('Report scheduling will be available soon!');
}

function viewAnalytics() {
    alert('Analytics dashboard will be available soon!');
}
</script>
@endsection
@extends('layouts.enterprise')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Reports & Analytics</h1>
    </div>

    <!-- Overview Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Jobs Today</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_jobs_today'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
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
                                Sales Today</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">LKR {{ number_format($stats['total_sales_today'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Customers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_customers'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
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
                                Low Stock Items</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['low_stock_items'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Section -->
    <div class="row">
        <!-- Operations Reports -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Operations Reports</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-primary h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Daily Jobs Report</h6>
                                    <p class="card-text text-sm">View all jobs completed today with detailed breakdown.</p>
                                    <a href="{{ route('reports.daily-jobs') }}" class="btn btn-primary btn-sm">Generate Report</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-success h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Monthly Sales</h6>
                                    <p class="card-text text-sm">Monthly sales analysis with trends and patterns.</p>
                                    <a href="{{ route('reports.monthly-sales') }}" class="btn btn-success btn-sm">Generate Report</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-info h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Customer Analysis</h6>
                                    <p class="card-text text-sm">Analyze customer behavior and spending patterns.</p>
                                    <a href="{{ route('reports.customer-analysis') }}" class="btn btn-info btn-sm">Generate Report</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-warning h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Job Performance</h6>
                                    <p class="card-text text-sm">Track job completion rates and efficiency.</p>
                                    <a href="#" class="btn btn-warning btn-sm" onclick="alert('Feature coming soon!')">Generate Report</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inventory Reports -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Inventory Reports</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-info h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Inventory Report</h6>
                                    <p class="card-text text-sm">Current stock levels and valuation report.</p>
                                    <a href="{{ route('reports.inventory') }}" class="btn btn-info btn-sm">Generate Report</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-danger h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Low Stock Alert</h6>
                                    <p class="card-text text-sm">Items that need immediate restocking.</p>
                                    <a href="{{ route('inventory.low-stock-reports') }}" class="btn btn-danger btn-sm">View Low Stock</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-success h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Purchase Orders</h6>
                                    <p class="card-text text-sm">Track purchase orders and supplier performance.</p>
                                    <a href="{{ route('purchase-orders.index') }}" class="btn btn-success btn-sm">View Orders</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-secondary h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Stock Movement</h6>
                                    <p class="card-text text-sm">Track inventory movement and trends.</p>
                                    <a href="#" class="btn btn-secondary btn-sm" onclick="alert('Feature coming soon!')">View Movement</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- HR Reports -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Human Resources Reports</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-warning h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Employee Performance</h6>
                                    <p class="card-text text-sm">Analyze employee attendance and performance metrics.</p>
                                    <a href="{{ route('reports.employee-performance') }}" class="btn btn-warning btn-sm">Generate Report</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-info h-100">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Attendance Report</h6>
                                    <p class="card-text text-sm">Detailed attendance tracking and analysis.</p>
                                    <a href="{{ route('attendance.index') }}" class="btn btn-info btn-sm">View Attendance</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-success h-100">
