<!-- Dashboard -->
<li>
    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
        </div>
        <span class="flex-1">Dashboard</span>
        @if(request()->routeIs('dashboard'))
            <div class="status-dot bg-blue-400"></div>
        @endif
    </a>
</li>

<!-- Customer Management Section -->
<li>
    <div class="nav-section-title">Customer Management</div>
    <ul role="list" class="space-y-1">
        <li>
            <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
                <span class="flex-1">Customers</span>
                @if(request()->routeIs('customers.*'))
                    <div class="status-dot bg-emerald-400"></div>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('vehicles.index') }}" class="nav-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6m-6 0v-3zm6 3v-3zm0 0h6.75a1.125 1.125 0 001.125-1.125V9.75M12 6.75h2.25A2.25 2.25 0 0116.5 4.5h-2.25m-3.75 0h3.75" />
                    </svg>
                </div>
                <span class="flex-1">Vehicles</span>
                @if(request()->routeIs('vehicles.*'))
                    <div class="status-dot bg-orange-400"></div>
                @endif
            </a>
        </li>
        
        <!-- Vehicle-Material Compatibility (Secondary Navigation) -->
        <li>
            <a href="{{ route('admin.vehicle-material-compatibility.index') }}" class="nav-secondary {{ request()->routeIs('admin.vehicle-material-compatibility.*') ? 'active' : '' }} group flex items-center gap-x-2.5 py-2 px-3 text-xs font-medium text-slate-400 hover:text-slate-200 transition-all" title="Vehicle-material compatibility management">
                <div class="flex-shrink-0">
                    <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="flex-1 truncate">Vehicle Compatibility</span>
                @php
                    $totalCompatibilityRules = \App\Models\VehicleMaterialCompatibility::where('is_active', true)->count();
                    $incompatibleRules = \App\Models\VehicleMaterialCompatibility::where('is_active', true)->where('compatibility_type', 'incompatible')->count();
                @endphp
                @if($totalCompatibilityRules > 0)
                    <span class="nav-badge info">{{ $totalCompatibilityRules }}</span>
                @endif
                @if($incompatibleRules > 0)
                    <span class="nav-badge warning ml-1">⚠{{ $incompatibleRules }}</span>
                @endif
                @if(request()->routeIs('admin.vehicle-material-compatibility.*'))
                    <div class="status-dot bg-blue-400 ml-1"></div>
                @endif
            </a>
        </li>
    </ul>
</li>

<!-- Operations Section -->
<li>
    <div class="nav-section-title">Operations</div>
    <ul role="list" class="space-y-1">
        <li>
            <a href="{{ route('job-cards.index') }}" class="nav-item {{ request()->routeIs('job-cards.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                    </svg>
                </div>
                <span class="flex-1">Job Cards</span>
                @php
                    $activeJobs = \App\Models\JobCard::whereIn('status', ['approved', 'in_progress'])->count();
                @endphp
                @if($activeJobs > 0)
                    <span class="nav-badge info">{{ $activeJobs }}</span>
                @endif
                @if(request()->routeIs('job-cards.*'))
                    <div class="status-dot bg-purple-400"></div>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('employees.index') }}" class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                    </svg>
                </div>
                <span class="flex-1">Employees</span>
                @if(request()->routeIs('employees.*'))
                    <div class="status-dot bg-indigo-400"></div>
                @endif
            </a>
        </li>
        @if(Auth::user()->isAdmin())
        <li>
            <a href="{{ route('employee-categories.index') }}" class="nav-item {{ request()->routeIs('employee-categories.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                    </svg>
                </div>
                <span class="flex-1">Employee Categories</span>
                @if(request()->routeIs('employee-categories.*'))
                    <div class="status-dot bg-emerald-400"></div>
                @endif
            </a>
        </li>
        @endif
    </ul>
</li>

<!-- Financial Management Section -->
<li>
    <div class="nav-section-title">Financial</div>
    <ul role="list" class="space-y-1">
        <li>
            <a href="{{ route('invoices.index') }}" class="nav-item {{ request()->routeIs('invoices.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 5.25v-.75m0 0V3a.75.75 0 01.75-.75h.75M3 3.75h-.75M8.25 3.75H9a.75.75 0 01.75.75v.75M9 4.5v-.75m0 0V3a.75.75 0 01.75-.75h.75M9 3.75h-.75M12.75 3.75H12a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M12 3.75h-.75M15.75 3.75H15a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M15 3.75h-.75M18.75 3.75H18a.75.75 0 00-.75.75v.75m0 .75v-.75m0 0V3a.75.75 0 00.75-.75h.75M18 3.75h-.75" />
                    </svg>
                </div>
                <span class="flex-1">Invoices</span>
                @php
                    $pendingInvoices = \App\Models\Invoice::where('status', 'pending')->count();
                    $overdueInvoices = \App\Models\Invoice::where('status', 'overdue')->count();
                @endphp
                @if($pendingInvoices > 0)
                    <span class="nav-badge info">{{ $pendingInvoices }}</span>
                @endif
                @if($overdueInvoices > 0)
                    <span class="nav-badge danger ml-1">{{ $overdueInvoices }}</span>
                @endif
                @if(request()->routeIs('invoices.*'))
                    <div class="status-dot bg-green-400"></div>
                @endif
            </a>
        </li>
    </ul>
</li>

<!-- Point of Sale Section -->
@if(in_array(Auth::user()->user_type, ['cashier', 'supervisor', 'manager', 'admin']))
<li>
    <div class="nav-section-title">Point of Sale</div>
    <ul role="list" class="space-y-1">
        <li>
            <a href="{{ route('pos.index') }}" class="nav-item {{ request()->routeIs('pos.index') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                </div>
                <span class="flex-1">POS Terminal</span>
                @php
                    try {
                        $activeShift = \App\Models\PosShift::where('user_id', Auth::id())
                            ->whereNull('end_time')
                            ->first();
                    } catch (\Exception $e) {
                        $activeShift = null;
                    }
                @endphp
                @if($activeShift)
                    <span class="nav-badge success">Active</span>
                @endif
                @if(request()->routeIs('pos.index'))
                    <div class="status-dot bg-green-400"></div>
                @endif
            </a>
        </li>
        
        @if(in_array(Auth::user()->user_type, ['supervisor', 'manager', 'admin']))
        <li>
            <a href="{{ route('pos.shift.history') }}" class="nav-item {{ request()->routeIs('pos.shift.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="flex-1">Shifts Management</span>
                @if(request()->routeIs('pos.shift.*'))
                    <div class="status-dot bg-blue-400"></div>
                @endif
            </a>
        </li>
        @endif
        
        @if(in_array(Auth::user()->user_type, ['supervisor', 'manager', 'admin']))
        <li>
            <a href="{{ route('pos.reports.index') }}" class="nav-item {{ request()->routeIs('pos.reports.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                </div>
                <span class="flex-1">POS Reports</span>
                @if(request()->routeIs('pos.reports.*'))
                    <div class="status-dot bg-purple-400"></div>
                @endif
            </a>
        </li>
        @endif
    </ul>
</li>
@endif

<!-- Inventory Management Section -->
<li>
    <div class="nav-section-title">Inventory</div>
    <ul role="list" class="space-y-1">
        <li>
            <a href="{{ route('inventory.dashboard') }}" class="nav-item {{ request()->routeIs('inventory.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" />
                    </svg>
                </div>
                <span class="flex-1">Inventory Overview</span>
                @if(request()->routeIs('inventory.*'))
                    <div class="status-dot bg-blue-400"></div>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
                <span class="flex-1">Products</span>
                @php
                    $lowStock = \App\Models\Product::where('current_stock', '<=', \Illuminate\Support\Facades\DB::raw('minimum_stock'))->count();
                @endphp
                @if($lowStock > 0)
                    <span class="nav-badge warning">{{ $lowStock }}</span>
                @endif
                @if(request()->routeIs('products.*'))
                    <div class="status-dot bg-amber-400"></div>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('suppliers.index') }}" class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                    </svg>
                </div>
                <span class="flex-1">Suppliers</span>
                @if(request()->routeIs('suppliers.*'))
                    <div class="status-dot bg-cyan-400"></div>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('purchase-orders.index') }}" class="nav-item {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
                <span class="flex-1">Purchase Orders</span>
                @if(request()->routeIs('purchase-orders.*'))
                    <div class="status-dot bg-pink-400"></div>
                @endif
            </a>
        </li>
    </ul>
</li>

@if(Auth::user()->isAdmin())
<li>
    <div class="nav-section-title">Administration</div>
    <ul role="list" class="space-y-1">
        <li>
            <a href="{{ route('admin.data-management.index') }}" class="nav-item {{ request()->routeIs('admin.data-management.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                    </svg>
                </div>
                <span class="flex-1">Data Management</span>
                @if(request()->routeIs('admin.data-management.*'))
                    <div class="status-dot bg-red-400"></div>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('admin.roles.index') }}" class="nav-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }} group flex items-center gap-x-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-all">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                    </svg>
                </div>
                <span class="flex-1">Role Management</span>
                @if(request()->routeIs('admin.roles.*'))
                    <div class="status-dot bg-purple-400"></div>
                @endif
            </a>
        </li>
    </ul>
</li>
@endif