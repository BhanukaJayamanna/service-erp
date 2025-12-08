@extends('layouts.app')

@section('title', 'Loyalty Rewards')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Loyalty Rewards Program</h1>
            <p class="mt-2 text-gray-600">Earn points with every service and unlock exclusive benefits and discounts.</p>
        </div>

        <!-- Current Tier Display -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-{{ $loyaltyTier['color'] }}-100 rounded-full">
                        <svg class="h-8 w-8 text-{{ $loyaltyTier['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $loyaltyTier['name'] }} Member</h2>
                        <p class="text-gray-600">Current loyalty tier</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['loyalty_points']) }}</div>
                    <div class="text-sm text-gray-600">Loyalty Points</div>
                </div>
            </div>

            @if($loyaltyTier['discount'] > 0)
            <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-md">
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-green-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-6 0l6 6m6-6l-6 6M9 14l6-6" />
                    </svg>
                    <span class="text-sm font-medium text-green-800">You save {{ $loyaltyTier['discount'] }}% on all services!</span>
                </div>
            </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Your Stats -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Your Statistics</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Services</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $stats['total_jobs'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Completed Services</span>
                        <span class="text-sm font-semibold text-green-600">{{ $stats['completed_jobs'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Pending Services</span>
                        <span class="text-sm font-semibold text-yellow-600">{{ $stats['pending_jobs'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Spent</span>
                        <span class="text-sm font-semibold text-gray-900">LKR {{ number_format($stats['total_spent'], 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Registered Vehicles</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $stats['vehicle_count'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Last Service</span>
                        <span class="text-sm font-semibold text-gray-900">
                            @if($stats['last_service_date'])
                                {{ \Carbon\Carbon::parse($stats['last_service_date'])->format('Y/m/d') }}
                            @else
                                Never
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Tier Benefits -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">{{ $loyaltyTier['name'] }} Benefits</h3>
                </div>
                <div class="p-6">
                    <ul class="space-y-3">
                        @foreach($loyaltyTier['benefits'] as $benefit)
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-500 mr-3 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm text-gray-700">{{ $benefit }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Loyalty Tiers -->
        <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Loyalty Tiers</h3>
                <p class="mt-1 text-sm text-gray-600">Earn more to unlock higher tiers and better benefits.</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Bronze -->
                    <div class="border border-gray-200 rounded-lg p-4 {{ $loyaltyTier['name'] === 'Bronze' ? 'ring-2 ring-orange-400 bg-orange-50' : '' }}">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-orange-100 rounded-full mr-3">
                                <svg class="h-5 w-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">Bronze</h4>
                                <p class="text-sm text-gray-600">$0+</p>
                            </div>
                        </div>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• Service history tracking</li>
                            <li>• Online appointment booking</li>
                            <li>• Digital invoices</li>
                        </ul>
                    </div>

                    <!-- Silver -->
                    <div class="border border-gray-200 rounded-lg p-4 {{ $loyaltyTier['name'] === 'Silver' ? 'ring-2 ring-gray-400 bg-gray-50' : '' }}">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-gray-100 rounded-full mr-3">
                                <svg class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">Silver</h4>
                                <p class="text-sm text-gray-600">$20,000+</p>
                            </div>
                        </div>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• 5% discount on services</li>
                            <li>• Service reminder SMS</li>
                            <li>• Birthday special offers</li>
                        </ul>
                    </div>

                    <!-- Gold -->
                    <div class="border border-gray-200 rounded-lg p-4 {{ $loyaltyTier['name'] === 'Gold' ? 'ring-2 ring-yellow-400 bg-yellow-50' : '' }}">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-yellow-100 rounded-full mr-3">
                                <svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">Gold</h4>
                                <p class="text-sm text-gray-600">$50,000+</p>
                            </div>
                        </div>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• 10% discount on services</li>
                            <li>• Priority customer support</li>
                            <li>• Free annual inspection</li>
                            <li>• Complimentary car wash</li>
                        </ul>
                    </div>

                    <!-- Platinum -->
                    <div class="border border-gray-200 rounded-lg p-4 {{ $loyaltyTier['name'] === 'Platinum' ? 'ring-2 ring-gray-500 bg-gray-50' : '' }}">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-gray-200 rounded-full mr-3">
                                <svg class="h-5 w-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">Platinum</h4>
                                <p class="text-sm text-gray-600">$100,000+</p>
                            </div>
                        </div>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• 15% discount on services</li>
                            <li>• Priority booking slots</li>
                            <li>• Free pickup & delivery</li>
                            <li>• Extended warranty</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- How to Earn Points -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">How to Earn Loyalty Points</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Earn 1 point for every $100 spent on services</li>
                            <li>Bonus points for completing vehicle maintenance on schedule</li>
                            <li>Extra points for referring new customers</li>
                            <li>Seasonal promotions and special campaigns</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection