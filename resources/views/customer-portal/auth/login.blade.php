<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal - Vehicle Washing Centre Salawa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .enterprise-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .enterprise-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .floating-animation {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="enterprise-gradient min-h-screen">
    <div class="min-h-screen flex items-center justify-center px-4 py-12 relative overflow-hidden">
        <!-- Background decorations -->
        <div class="absolute inset-0">
            <div class="floating-animation absolute top-20 left-20 w-20 h-20 bg-white bg-opacity-10 rounded-full"></div>
            <div class="floating-animation absolute top-40 right-32 w-16 h-16 bg-white bg-opacity-10 rounded-full" style="animation-delay: 1s;"></div>
            <div class="floating-animation absolute bottom-40 left-1/4 w-12 h-12 bg-white bg-opacity-10 rounded-full" style="animation-delay: 2s;"></div>
            <div class="floating-animation absolute bottom-20 right-20 w-24 h-24 bg-white bg-opacity-10 rounded-full" style="animation-delay: 0.5s;"></div>
        </div>

        <div class="w-full max-w-md relative z-10" x-data="{ showPassword: false, loading: false }">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="mx-auto w-20 h-20 bg-white rounded-full flex items-center justify-center mb-4 shadow-xl p-2">
                    @if(file_exists(public_path('images/logo-white.png')))
                        <img src="{{ asset('images/logo-white.png') }}" alt="Vehicle Washing Centre Salawa" class="w-full h-full object-contain rounded-full" />
                    @else
                        <i class="fas fa-car-side text-3xl text-indigo-600"></i>
                    @endif
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Vehicle Washing Centre</h1>
                <p class="text-indigo-100">Salawa - Access your service portal</p>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg" role="alert">
                    <div class="flex">
                        <i class="fas fa-check-circle mr-2 mt-0.5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg" role="alert">
                    <div class="flex">
                        <i class="fas fa-exclamation-circle mr-2 mt-0.5"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Login Form -->
            <div class="enterprise-card rounded-2xl p-8">
                <form method="POST" action="{{ route('customer.login') }}" @submit="loading = true">
                    @csrf
                    
                    <!-- Phone Number -->
                    <div class="mb-6">
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone mr-2 text-indigo-600"></i>Phone Number
                        </label>
                        <input type="text" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone') }}"
                               placeholder="Enter your phone number"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('phone') border-red-500 @enderror"
                               required>
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-indigo-600"></i>Password
                        </label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Enter your password"
                                   class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('password') border-red-500 @enderror"
                                   required>
                            <button type="button" 
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <input id="remember" 
                                   name="remember" 
                                   type="checkbox" 
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-700">Remember me</label>
                        </div>
                        <a href="{{ route('customer.reset-password') }}" 
                           class="text-sm text-indigo-600 hover:text-indigo-500">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" 
                            :disabled="loading"
                            class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!loading">
                            <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                        </span>
                        <span x-show="loading" class="flex items-center justify-center">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Signing in...
                        </span>
                    </button>
                </form>

                <!-- Register Link -->
                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Don't have an account? 
                        <a href="{{ route('customer.register') }}" class="text-indigo-600 hover:text-indigo-500 font-semibold">
                            Create Account
                        </a>
                    </p>
                </div>

                <!-- Quick Access Info -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="text-center">
                        <h3 class="text-sm font-medium text-gray-700 mb-3">Customer Portal Features</h3>
                        <div class="grid grid-cols-2 gap-3 text-xs text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-check text-indigo-500 mr-2"></i>
                                <span>Book Services</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-history text-indigo-500 mr-2"></i>
                                <span>Service History</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-file-invoice text-indigo-500 mr-2"></i>
                                <span>Digital Invoices</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-bell text-indigo-500 mr-2"></i>
                                <span>SMS Reminders</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="text-center mt-8 text-indigo-100">
                <p class="text-sm">Need help? Contact us at</p>
                <p class="font-semibold">📞 +94 11 234 5678 | 📧 support@servicestation.lk</p>
            </div>
        </div>
    </div>
</body>
</html>