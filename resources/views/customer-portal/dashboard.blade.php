<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Service Station Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .enterprise-gradient {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }
        
        .enterprise-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .status-badge {
            @apply px-2 py-1 text-xs font-semibold rounded-full;
        }
        
        .status-completed { @apply bg-green-100 text-green-800; }
        .status-pending { @apply bg-yellow-100 text-yellow-800; }
        .status-in-progress { @apply bg-blue-100 text-blue-800; }
        .status-approved { @apply bg-purple-100 text-purple-800; }
    </style>
</head>
<body class="enterprise-gradient min-h-screen">
    <div x-data="customerDashboard" class="min-h-screen">
        <!-- Navigation Header -->
        <header class="bg-white shadow-lg border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <!-- Logo and Title -->
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-car-side text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">Service Portal</h1>
                            <p class="text-sm text-gray-600">Welcome, {{ $customer->name }}</p>
                        </div>
                    </div>

                    <!-- Navigation Menu -->
                    <nav class="hidden md:flex items-center space-x-6">
                        <a href="{{ route('customer.dashboard') }}" class="text-indigo-600 font-medium">Dashboard</a>
                        <a href="{{ route('customer.vehicles') }}" class="text-gray-600 hover:text-indigo-600">My Vehicles</a>
                        <a href="{{ route('customer.service-history') }}" class="text-gray-600 hover:text-indigo-600">Service History</a>
                        <a href="{{ route('customer.loyalty-rewards') }}" class="text-gray-600 hover:text-indigo-600">Rewards</a>
                        
                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-gray-600 hover:text-indigo-600 focus:outline-none">
                                <i class="fas fa-user-circle text-xl mr-2"></i>
                                <span class="hidden lg:inline">Profile</span>
                                <i class="fas fa-chevron-down ml-1 text-xs"></i>
                            </button>
                            
                            <div x-show="open" @click.away="open = false" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                                <div class="py-1">
                                    <a href="{{ route('customer.profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        <i class="fas fa-user mr-3"></i>My Profile
                                    </a>
                                    <form method="POST" action="{{ route('customer.logout') }}">
                                        @csrf
                                        <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 text-left">
                                            <i class="fas fa-sign-out-alt mr-3"></i>Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </nav>

                    <!-- Mobile menu button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-600 hover:text-indigo-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>

                <!-- Mobile Navigation -->
                <div x-show="mobileMenuOpen" x-transition class="md:hidden border-t border-gray-200 py-4">
                    <div class="space-y-2">
                        <a href="{{ route('customer.dashboard') }}" class="block px-3 py-2 text-indigo-600 font-medium">Dashboard</a>
                        <a href="{{ route('customer.vehicles') }}" class="block px-3 py-2 text-gray-600">My Vehicles</a>
                        <a href="{{ route('customer.service-history') }}" class="block px-3 py-2 text-gray-600">Service History</a>
                        <a href="{{ route('customer.loyalty-rewards') }}" class="block px-3 py-2 text-gray-600">Rewards</a>
                        <a href="{{ route('customer.profile') }}" class="block px-3 py-2 text-gray-600">Profile</a>
                        <form method="POST" action="{{ route('customer.logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-3 py-2 text-gray-600">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg" role="alert">
                    <div class="flex">
                        <i class="fas fa-check-circle mr-2 mt-0.5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Jobs -->
                <div class="enterprise-card rounded-xl p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-wrench text-blue-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Services</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_jobs']) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pending Jobs -->
                <div class="enterprise-card rounded-xl p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-clock text-yellow-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Pending Jobs</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['pending_jobs']) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Total Spent -->
                <div class="enterprise-card rounded-xl p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-rupee-sign text-green-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Spent</p>
                            <p class="text-2xl font-bold text-gray-900">LKR {{ number_format($stats['total_spent'], 2) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Loyalty Points -->
                <div class="enterprise-card rounded-xl p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-star text-purple-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Loyalty Points</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['loyalty_points']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Recent Service History -->
                <div class="lg:col-span-2">
                    <div class="enterprise-card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-gray-900">Recent Services</h2>
                            <a href="{{ route('customer.service-history') }}" class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                                View All <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>

                        @if($recentJobs->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentJobs as $job)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-3 mb-2">
                                                    <h3 class="font-semibold text-gray-900">{{ $job->job_number ?? 'JOB-' . str_pad($job->id, 4, '0', STR_PAD_LEFT) }}</h3>
                                                    <span class="status-badge status-{{ $job->status }}">{{ ucfirst($job->status) }}</span>
                                                </div>
                                                <p class="text-sm text-gray-600 mb-1">
                                                    <i class="fas fa-car mr-1"></i>
                                                    {{ $job->vehicle->make ?? 'N/A' }} {{ $job->vehicle->model ?? '' }}
                                                </p>
                                                <p class="text-xs text-gray-500">
                                                    {{ $job->created_at->format('M d, Y') }}
                                                    @if($job->total_amount)
                                                        • LKR {{ number_format($job->total_amount, 2) }}
                                                    @endif
                                                </p>
                                            </div>
                                            <a href="{{ route('customer.job-card-details', $job->id) }}" 
                                               class="text-indigo-600 hover:text-indigo-700 ml-4">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12 text-gray-500">
                                <i class="fas fa-clipboard-list text-4xl mb-4"></i>
                                <p>No service history yet</p>
                                <p class="text-sm">Your completed services will appear here</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar Information -->
                <div class="space-y-6">
                    <!-- Vehicles Due for Service -->
                    <div class="enterprise-card rounded-xl p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">
                            <i class="fas fa-calendar-exclamation text-orange-500 mr-2"></i>
                            Service Due Soon
                        </h3>
                        
                        @if($vehiclesDueForService->count() > 0)
                            <div class="space-y-3">
                                @foreach($vehiclesDueForService as $vehicle)
                                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-3">
                                        <h4 class="font-medium text-gray-900">{{ $vehicle->make }} {{ $vehicle->model }}</h4>
                                        <p class="text-sm text-gray-600">{{ $vehicle->license_plate }}</p>
                                        <p class="text-xs text-orange-600 mt-1">
                                            Due: {{ $vehicle->pivot->next_service_date ? \Carbon\Carbon::parse($vehicle->pivot->next_service_date)->format('M d, Y') : 'Not set' }}
                                        </p>
                                    </div>
                                @endforeach
                                <button class="w-full bg-orange-600 text-white py-2 px-4 rounded-lg text-sm font-medium hover:bg-orange-700 transition-colors">
                                    <i class="fas fa-calendar-plus mr-2"></i>Book Service
                                </button>
                            </div>
                        @else
                            <div class="text-center py-6 text-gray-500">
                                <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
                                <p class="text-sm">All vehicles are up to date!</p>
                            </div>
                        @endif
                    </div>

                    <!-- Quick Actions -->
                    <div class="enterprise-card rounded-xl p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <button class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                                <i class="fas fa-calendar-plus mr-2"></i>Book New Service
                            </button>
                            <a href="{{ route('customer.vehicles') }}" 
                               class="block w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg font-medium hover:bg-gray-200 transition-colors text-center">
                                <i class="fas fa-car mr-2"></i>Manage Vehicles
                            </a>
                            <a href="{{ route('customer.profile') }}" 
                               class="block w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg font-medium hover:bg-gray-200 transition-colors text-center">
                                <i class="fas fa-user-edit mr-2"></i>Update Profile
                            </a>
                        </div>
                    </div>

                    <!-- Customer Support -->
                    <div class="enterprise-card rounded-xl p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Need Help?</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-phone text-indigo-600 mr-3"></i>
                                <span>+94 11 234 5678</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-envelope text-indigo-600 mr-3"></i>
                                <span>support@servicestation.lk</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-clock text-indigo-600 mr-3"></i>
                                <span>Mon-Sat 8AM-6PM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function customerDashboard() {
            return {
                mobileMenuOpen: false,
                
                init() {
                    console.log('Customer Dashboard Initialized');
                }
            }
        }
    </script>
</body>
</html>