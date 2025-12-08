@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Invoice Management
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 5.25v-.75m0 0V3a.75.75 0 01.75-.75h.75M3 3.75h-.75M8.25 3.75H9a.75.75 0 01.75.75v.75M9 4.5v-.75m0 0V3a.75.75 0 01.75-.75h.75M9 3.75h-.75M12.75 3.75H12a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M12 3.75h-.75M15.75 3.75H15a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M15 3.75h-.75M18.75 3.75H18a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M18 3.75h-.75" />
                </svg>
                Financial Operations Center
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('invoices.create') }}" class="enterprise-btn-primary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Create New Invoice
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
                    <dt class="dashboard-stat-title">Pending</dt>
                    <dd class="dashboard-stat-value">{{ $statusCounts['pending'] ?? 0 }}</dd>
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
                    <dt class="dashboard-stat-title">Partially Paid</dt>
                    <dd class="dashboard-stat-value">{{ $statusCounts['partially_paid'] ?? 0 }}</dd>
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
                    <dt class="dashboard-stat-title">Paid</dt>
                    <dd class="dashboard-stat-value">{{ $statusCounts['paid'] ?? 0 }}</dd>
                </div>
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="flex items-center">
                <div class="dashboard-stat-icon">
                    <div class="metric-icon-red">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                </div>
                <div class="dashboard-stat-content">
                    <dt class="dashboard-stat-title">Overdue</dt>
                    <dd class="dashboard-stat-value">{{ $statusCounts['overdue'] ?? 0 }}</dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoices Table -->
    <div class="enterprise-card">
        <div class="enterprise-card-header">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Recent Invoices</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500">{{ $invoices->firstItem() ?? 0 }}-{{ $invoices->lastItem() ?? 0 }} of {{ $invoices->total() ?? 0 }}</span>
                </div>
            </div>
        </div>

        @if($invoices->count() > 0)
            <div class="overflow-x-auto">
                <table class="enterprise-table">
                    <thead class="enterprise-table-header">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice Details</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="enterprise-table-body">
                        @foreach($invoices as $invoice)
                            <tr class="enterprise-table-row">
                                <td class="enterprise-table-cell">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-12 w-12">
                                            <div class="h-12 w-12 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 5.25v-.75m0 0V3a.75.75 0 01.75-.75h.75M3 3.75h-.75M8.25 3.75H9a.75.75 0 01.75.75v.75M9 4.5v-.75m0 0V3a.75.75 0 01.75-.75h.75M9 3.75h-.75M12.75 3.75H12a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M12 3.75h-.75M15.75 3.75H15a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M15 3.75h-.75M18.75 3.75H18a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M18 3.75h-.75" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $invoice->invoice_number }}</div>
                                            <div class="text-sm text-gray-500">
                                                @if($invoice->jobCard)
                                                    Job Card: {{ $invoice->jobCard->job_number ?? '#' . $invoice->jobCard->id }}
                                                @else
                                                    Manual Invoice
                                                @endif
                                            </div>
                                            <div class="text-xs text-gray-400">ID: {{ $invoice->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-cyan-600 flex items-center justify-center">
                                                <span class="text-sm font-medium text-white">
                                                    {{ strtoupper(substr($invoice->customer->name ?? 'N/A', 0, 2)) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $invoice->customer->name ?? 'N/A' }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $invoice->customer->phone ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <span class="status-badge
                                        @switch($invoice->status)
                                            @case('pending') status-badge-yellow @break
                                            @case('partially_paid') status-badge-orange @break
                                            @case('paid') status-badge-green @break
                                            @case('overdue') status-badge-red @break
                                            @case('cancelled') status-badge-gray @break
                                            @default status-badge-gray
                                        @endswitch">
                                        {{ ucfirst(str_replace('_', ' ', $invoice->status)) }}
                                    </span>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="text-sm font-semibold text-gray-900">
                                        LKR {{ number_format($invoice->total_amount, 2) }}
                                    </div>
                                    @if($invoice->paid_amount > 0)
                                        <div class="text-xs text-gray-500">
                                            Paid: LKR {{ number_format($invoice->paid_amount, 2) }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Balance: LKR {{ number_format($invoice->balance, 2) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="text-sm text-gray-900">
                                        {{ $invoice->due_date->format('Y/m/d') }}
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        @if($invoice->isOverdue())
                                            <span class="text-red-600 font-medium">Overdue</span>
                                        @else
                                            {{ $invoice->due_date->diffForHumans() }}
                                        @endif
                                    </div>
                                </td>
                                <td class="enterprise-table-cell">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('invoices.show', $invoice) }}"
                                           class="action-link action-link-view">
                                            View
                                        </a>

                                        @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
                                            <a href="{{ route('invoices.record-payment-form', $invoice) }}"
                                               class="action-link action-link-success">
                                                Record Payment
                                            </a>
                                        @endif                                        <a href="{{ route('invoices.pdf', $invoice) }}"
                                           target="_blank"
                                           class="action-link action-link-purple">
                                            PDF
                                        </a>                                        @if(Auth::user()->isAdmin())
                                            <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this invoice? This action cannot be undone.')">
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
                {{ $invoices->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-state-content">
                    <svg class="empty-state-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 5.25v-.75m0 0V3a.75.75 0 01.75-.75h.75M3 3.75h-.75M8.25 3.75H9a.75.75 0 01.75.75v.75M9 4.5v-.75m0 0V3a.75.75 0 01.75-.75h.75M9 3.75h-.75M12.75 3.75H12a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M12 3.75h-.75M15.75 3.75H15a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M15 3.75h-.75M18.75 3.75H18a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M18 3.75h-.75" />
                    </svg>
                    <h3 class="empty-state-title">No invoices</h3>
                    <p class="empty-state-description">Get started by creating your first invoice for completed job cards or manual billing.</p>
                    <div class="empty-state-actions">
                        <a href="{{ route('invoices.create') }}" class="enterprise-btn-primary">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Create Invoice
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection