<x-guest-layout>
    <div class="space-y-6">
        <!-- Simple Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl flex items-center justify-center mx-auto mb-4 p-2">
                @if(file_exists(public_path('images/logo-white.png')))
                    <img src="{{ asset('images/logo-white.png') }}" alt="Vehicle Washing Centre Salawa" class="w-full h-full object-contain rounded-lg" />
                @else
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0V6a1.5 1.5 0 013 0v12.75zM12 18.75a1.5 1.5 0 01-3 0V6a1.5 1.5 0 013 0v12.75zM15.75 18.75a1.5 1.5 0 01-3 0V6a1.5 1.5 0 013 0v12.75z" />
                    </svg>
                @endif
            </div>
            <h2 class="text-xl font-semibold text-gray-900 mb-1">Vehicle Washing Centre</h2>
            <p class="text-sm text-gray-600">Salawa - Sign in to your account</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input id="email" 
                       name="email" 
                       type="email" 
                       autocomplete="username" 
                       required 
                       autofocus
                       value="{{ old('email') }}"
                       class="enterprise-input" 
                       placeholder="Enter your email">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input id="password" 
                       name="password" 
                       type="password" 
                       autocomplete="current-password" 
                       required
                       class="enterprise-input" 
                       placeholder="Enter your password">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember & Forgot -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-gray-900 border-gray-300 rounded focus:ring-gray-900 focus:ring-2">
                    <span class="ml-2 text-gray-700">Remember me</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-gray-600 hover:text-gray-900">
                        Forgot password?
                    </a>
                @endif
            </div>

            <!-- Sign In Button -->
            <button type="submit" class="enterprise-btn mt-6">
                Sign in
            </button>
        </form>
    </div>
</x-guest-layout>
