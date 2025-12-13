<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Vehicle Washing Centre Salawa') }} - Professional Vehicle Care Services</title>

        <!-- Favicons (only if files exist) -->
        @if(file_exists(public_path('favicon.ico')))
            <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        @endif
        @if(file_exists(public_path('images/favicon-32x32.png')))
            <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
        @endif
        @if(file_exists(public_path('images/apple-touch-icon.png')))
            <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Heroicons -->
        <script src="https://cdn.jsdelivr.net/npm/heroicons@2.0.18/24/outline/index.js"></script>
        
        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
            /* Modern Minimalist Sidebar Design */
            .enterprise-gradient {
                background: linear-gradient(145deg, #0f172a 0%, #1e293b 50%, #334155 100%);
                position: relative;
            }
            
            .enterprise-gradient::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
                           radial-gradient(circle at 80% 20%, rgba(168, 85, 247, 0.1) 0%, transparent 50%);
                pointer-events: none;
            }
            
            /* Clean Navigation Items */
            .nav-item {
                transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                border-radius: 0.75rem;
                font-weight: 500;
                letter-spacing: -0.025em;
            }
            
            .nav-item::before {
                content: '';
                position: absolute;
                left: -0.5rem;
                top: 50%;
                transform: translateY(-50%);
                width: 3px;
                height: 0;
                background: linear-gradient(180deg, #60a5fa 0%, #3b82f6 100%);
                border-radius: 2px;
                transition: height 0.2s ease;
            }
            
            .nav-item:hover {
                background: rgba(255, 255, 255, 0.06);
                transform: translateX(4px);
                color: #f1f5f9;
            }
            
            .nav-item:hover::before {
                height: 60%;
            }
            
            .nav-item.active {
                background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(99, 102, 241, 0.15) 100%);
                color: #ffffff;
                border: 1px solid rgba(59, 130, 246, 0.3);
                box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
            }
            
            .nav-item.active::before {
                height: 80%;
                background: linear-gradient(180deg, #60a5fa 0%, #3b82f6 100%);
            }
            
            /* Minimalist Secondary Navigation */
            .nav-secondary {
                position: relative;
                border-radius: 0.5rem;
                margin: 0.25rem 0 0.25rem 1.75rem;
                padding: 0.5rem 0.75rem !important;
                background: rgba(15, 23, 42, 0.3);
                border: 1px solid rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(8px);
            }
            
            .nav-secondary::before {
                content: '';
                position: absolute;
                left: -1.25rem;
                top: 50%;
                transform: translateY(-50%);
                width: 0.75rem;
                height: 1px;
                background: rgba(148, 163, 184, 0.3);
            }
            
            .nav-secondary:hover {
                background: rgba(59, 130, 246, 0.08);
                border-color: rgba(59, 130, 246, 0.2);
                transform: translateX(2px);
            }
            
            .nav-secondary:hover::before {
                background: rgba(59, 130, 246, 0.4);
            }
            
            .nav-secondary.active {
                background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0.1) 100%);
                border-color: rgba(59, 130, 246, 0.4);
                color: #e2e8f0;
            }
            
            .nav-secondary.active::before {
                background: #3b82f6;
                width: 1rem;
            }
            
            .nav-secondary .nav-icon {
                width: 0.875rem;
                height: 0.875rem;
                opacity: 0.75;
            }
            
            /* Section Headers */
            .nav-section-title {
                font-size: 0.6875rem;
                font-weight: 700;
                letter-spacing: 0.1em;
                text-transform: uppercase;
                color: rgba(148, 163, 184, 0.7);
                margin: 1.75rem 0 0.75rem 0.5rem;
                padding: 0;
                position: relative;
            }
            
            .nav-section-title::after {
                content: '';
                position: absolute;
                bottom: -0.25rem;
                left: 0;
                width: 1.5rem;
                height: 1px;
                background: linear-gradient(90deg, rgba(59, 130, 246, 0.4) 0%, transparent 100%);
            }
            
            /* Smart Badges */
            .nav-badge {
                font-size: 0.625rem;
                font-weight: 600;
                padding: 0.125rem 0.375rem;
                border-radius: 9999px;
                min-width: 1.125rem;
                height: 1.125rem;
                display: flex;
                align-items: center;
                justify-content: center;
                backdrop-filter: blur(8px);
            }
            
            .nav-badge.warning {
                background: rgba(239, 68, 68, 0.15);
                color: #fca5a5;
                border: 1px solid rgba(239, 68, 68, 0.25);
                box-shadow: 0 2px 4px rgba(239, 68, 68, 0.1);
            }
            
            .nav-badge.info {
                background: rgba(59, 130, 246, 0.15);
                color: #93c5fd;
                border: 1px solid rgba(59, 130, 246, 0.25);
                box-shadow: 0 2px 4px rgba(59, 130, 246, 0.1);
            }
            
            .nav-badge.success {
                background: rgba(34, 197, 94, 0.15);
                color: #86efac;
                border: 1px solid rgba(34, 197, 94, 0.25);
                box-shadow: 0 2px 4px rgba(34, 197, 94, 0.1);
            }
            
            /* Status Indicators */
            .status-dot {
                width: 0.375rem;
                height: 0.375rem;
                border-radius: 50%;
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 0 0 6px currentColor;
            }
            
            /* Enhanced Logo Area */
            .glass-effect {
                background: rgba(255, 255, 255, 0.08);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.15);
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            }
            
            /* User Profile Enhancement */
            .user-profile {
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.02) 100%);
                border: 1px solid rgba(255, 255, 255, 0.08);
                backdrop-filter: blur(10px);
            }
            
            /* Scroll Enhancements */
            .sidebar-scroll {
                scrollbar-width: thin;
                scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
            }
            
            .sidebar-scroll::-webkit-scrollbar {
                width: 4px;
            }
            
            .sidebar-scroll::-webkit-scrollbar-track {
                background: transparent;
            }
            
            .sidebar-scroll::-webkit-scrollbar-thumb {
                background: rgba(255, 255, 255, 0.2);
                border-radius: 2px;
            }
            
            .sidebar-scroll::-webkit-scrollbar-thumb:hover {
                background: rgba(255, 255, 255, 0.3);
            }
            
            /* Enterprise Shadow */
            .enterprise-shadow {
                box-shadow: 
                    0 0 0 1px rgba(255, 255, 255, 0.05),
                    0 25px 50px -12px rgba(0, 0, 0, 0.25),
                    0 0 80px rgba(59, 130, 246, 0.05);
            }
        </style>
    </head>

    <body class="h-full bg-gray-50" x-data="{ sidebarOpen: false }">
        <!-- Off-canvas menu for mobile -->
        <div x-show="sidebarOpen" class="relative z-50 lg:hidden" x-description="Off-canvas menu for mobile, show/hide based on off-canvas menu state.">
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/80" @click="sidebarOpen = false"></div>

            <div class="fixed inset-0 flex">
                <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="relative mr-16 flex w-full max-w-xs flex-1">
                    <div x-show="sidebarOpen" x-transition:enter="ease-in-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute left-full top-0 flex w-16 justify-center pt-5">
                        <button type="button" class="-m-2.5 p-2.5" @click="sidebarOpen = false">
                            <span class="sr-only">Close sidebar</span>
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <!-- Mobile Sidebar content -->
                    <div class="flex grow flex-col gap-y-5 overflow-y-auto enterprise-gradient px-6 pb-4">
                        <div class="flex h-16 shrink-0 items-center">
                            <div class="flex items-center space-x-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 p-1">
                                    @if(file_exists(public_path('images/logo-white.png')))
                                        <img src="{{ asset('images/logo-white.png') }}" alt="Vehicle Washing Centre Salawa" class="w-full h-full object-contain rounded-lg" />
                                    @else
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0V6a1.5 1.5 0 013 0v12.75zM12 18.75a1.5 1.5 0 01-3 0V6a1.5 1.5 0 013 0v12.75zM15.75 18.75a1.5 1.5 0 01-3 0V6a1.5 1.5 0 013 0v12.75z" />
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <h1 class="text-lg font-bold text-white">Vehicle Washing Centre</h1>
                                    <p class="text-xs text-blue-200">Salawa</p>
                                </div>
                            </div>
                        </div>
                        <!-- Mobile Navigation -->
                        @include('components.navigation-items')
                    </div>
                </div>
            </div>
        </div>

        <!-- Static sidebar for desktop -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
            <div class="flex grow flex-col overflow-y-auto sidebar-scroll enterprise-gradient px-5 py-6 enterprise-shadow">
                <!-- Enhanced Logo -->
                <div class="flex h-16 shrink-0 items-center border-b border-white/8 pb-4 mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl glass-effect p-1">
                            @if(file_exists(public_path('images/logo-white.png')))
                                <img src="{{ asset('images/logo-white.png') }}" alt="Vehicle Washing Centre Salawa" class="w-full h-full object-contain rounded-xl" />
                            @else
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0V6a1.5 1.5 0 013 0v12.75zM12 18.75a1.5 1.5 0 01-3 0V6a1.5 1.5 0 013 0v12.75zM15.75 18.75a1.5 1.5 0 01-3 0V6a1.5 1.5 0 013 0v12.75z" />
                                </svg>
                            @endif
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-white tracking-tight">Vehicle Washing Centre</h1>
                            <p class="text-xs text-blue-200 font-medium tracking-wide">Salawa</p>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Navigation -->
                <nav class="flex flex-1 flex-col">
                    <ul role="list" class="flex flex-1 flex-col">
                        <li>
                            <ul role="list" class="-mx-1 space-y-0.5">
                                @include('components.navigation-items')
                            </ul>
                        </li>
                    </ul>
                </nav>

                <!-- Enhanced User Profile -->
                <div class="mt-auto pt-4">
                    <div class="border-t border-white/8 pt-4">
                        <div class="flex items-center gap-x-3 px-3 py-3 text-sm font-medium leading-6 text-white user-profile rounded-xl">
                            <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-blue-500 via-blue-600 to-purple-600 flex items-center justify-center ring-2 ring-white/20">
                                <span class="text-sm font-bold text-white">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-slate-400 truncate capitalize">{{ Auth::user()->user_type ?? 'User' }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('profile.edit') }}" class="text-slate-400 hover:text-white transition-colors p-1 rounded-lg hover:bg-white/10" title="Settings">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-slate-400 hover:text-red-400 transition-colors p-1 rounded-lg hover:bg-white/10" title="Logout">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:pl-72">
            <!-- Top navigation -->
            <div class="sticky top-0 z-40 flex h-24 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white/95 backdrop-blur-xl px-4 py-6 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
                <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden" @click="sidebarOpen = true">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <!-- Separator -->
                <div class="h-6 w-px bg-gray-900/10 lg:hidden" aria-hidden="true"></div>

                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    <div class="flex flex-1 items-center">
                        @hasSection('header')
                            @yield('header')
                        @endif
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>
                    
                    <!-- Right side -->
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <!-- Search -->
                        <div class="hidden lg:block">
                            <div class="search-box">
                                <div class="search-icon">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="search" placeholder="Search customers, jobs, products..." class="search-input w-full sm:w-64">
                            </div>
                        </div>

                        <!-- Notifications -->
                        <button type="button" class="-m-2.5 p-2.5 text-gray-400 hover:text-gray-500">
                            <span class="sr-only">View notifications</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                            </svg>
                        </button>

                        <!-- Settings -->
                        <a href="{{ route('profile.edit') }}" class="-m-2.5 p-2.5 text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Settings</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <main class="py-6 lg:py-10 min-h-screen">
                <div class="container-responsive">
                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>