@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Job Cards Management
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                </svg>
                Service Operations Center
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('job-cards.create') }}" class="enterprise-btn-primary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Create New Job Card
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <!-- Status Dashboard -->
    <div class="grid-responsive">
        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-yellow">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dt class="dashboard-stat-title">Created Jobs</dt>
                    <dd class="dashboard-stat-value">{{ $statusCounts['created'] ?? 0 }}</dd>
                </div>
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-orange">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dt class="dashboard-stat-title">In Progress</dt>
                    <dd class="dashboard-stat-value">{{ $statusCounts['in_progress'] ?? 0 }}</dd>
                </div>
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-blue">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dt class="dashboard-stat-title">Approved</dt>
                    <dd class="dashboard-stat-value">{{ $statusCounts['approved'] ?? 0 }}</dd>
                </div>
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-green">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dt class="dashboard-stat-title">Completed</dt>
                    <dd class="dashboard-stat-value">{{ $statusCounts['completed'] ?? 0 }}</dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Job Cards Table -->
    <div class="enterprise-card">
        <div class="enterprise-card-header">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Recent Job Cards</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500">{{ $jobCards->firstItem() ?? 0 }}-{{ $jobCards->lastItem() ?? 0 }} of {{ $jobCards->total() ?? 0 }}</span>
                </div>
            </div>
        </div>
        
        @if($jobCards->count() > 0)
            <div class="overflow-x-auto">
                <table class="enterprise-table">
                    <thead class="enterprise-table-header">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Job Details</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer & Vehicle</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="enterprise-table-body">
                        @foreach($jobCards as $jobCard)
                            <tr class="enterprise-table-row">
                                <td class="enterprise-table-cell">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-12 w-12">
                                            <div class="h-12 w-12 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $jobCard->job_number ?? '#' . $jobCard->id }}</div>
                                            <div class="text-sm text-gray-500">{{ $jobCard->service_type ?? 'General Service' }}</div>
                                            <div class="text-xs text-gray-400">ID: {{ $jobCard->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-cyan-600 flex items-center justify-center">
                                                <span class="text-sm font-medium text-white">
                                                    {{ strtoupper(substr($jobCard->customer->name ?? 'N/A', 0, 2)) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $jobCard->customer->name ?? 'N/A' }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                @if($jobCard->vehicle)
                                                    {{ $jobCard->vehicle->license_plate ?? 'N/A' }}
                                                @else
                                                    No vehicle assigned
                                                @endif
                                            </div>
                                            <div class="text-xs text-gray-400">
                                                @if($jobCard->vehicle)
                                                    {{ $jobCard->vehicle->make }} {{ $jobCard->vehicle->model }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <span class="status-badge
                                        @switch($jobCard->status)
                                            @case('created') status-badge-yellow @break
                                            @case('waiting_approval') status-badge-yellow @break
                                            @case('approved') status-badge-blue @break
                                            @case('in_progress') status-badge-orange @break
                                            @case('completed') status-badge-green @break
                                            @case('invoiced') status-badge-purple @break
                                            @case('cancelled') status-badge-red @break
                                            @default status-badge-gray
                                        @endswitch">
                                        {{ ucfirst(str_replace('_', ' ', $jobCard->status)) }}
                                    </span>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="text-sm font-semibold text-gray-900">
                                        LKR {{ number_format($jobCard->total_amount ?? 0, 2) }}
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="text-sm text-gray-900">
                                        {{ $jobCard->created_at->format('Y/m/d') }}
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        {{ $jobCard->created_at->format('g:i A') }}
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('job-cards.show', $jobCard) }}" 
                                           class="action-link action-link-view">
                                            View
                                        </a>
                                        
                                        @if(in_array($jobCard->status, ['created', 'waiting_approval']))
                                            <form method="POST" action="{{ route('job-cards.approve', $jobCard) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="action-link action-link-success">
                                                    Approve
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if(in_array($jobCard->status, ['approved', 'in_progress']))
                                            <form method="POST" action="{{ route('job-cards.complete', $jobCard) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="action-link action-link-primary">
                                                    Complete
                                                </button>
                                            </form>
                                        @endif
                                        
                        @if($jobCard->status === 'completed' && $jobCard->hasInvoice())
                            <a href="{{ route('invoices.show', $jobCard->invoice) }}" 
                               class="action-link action-link-purple">
                                Invoice
                            </a>
                        @elseif($jobCard->status === 'completed' && !$jobCard->hasInvoice())
                            <span class="action-link action-link-gray cursor-not-allowed">
                                Generating...
                            </span>
                        @endif                                        @if(Auth::user()->isAdmin())
                                            <form method="POST" action="{{ route('job-cards.destroy', $jobCard) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this job card? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-link action-link-danger">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="enterprise-pagination">
                {{ $jobCards->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-state-content">
                    <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                    </svg>
                    <h3 class="empty-state-title">No job cards</h3>
                    <p class="empty-state-description">Get started by creating your first job card for a customer's vehicle service.</p>
                    <div class="empty-state-actions">
                        <a href="{{ route('job-cards.create') }}" class="enterprise-btn-primary">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Create Job Card
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection