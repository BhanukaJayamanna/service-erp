<x-guest-layout>
    <div class="space-y-6">
        <!-- Simple Header -->
        <div class="text-center mb-8">
            <div class="w-12 h-12 bg-gray-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m6.75 4.5v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m-6 0a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5m-6 0h6" />
                </svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-900 mb-1">Welcome back</h2>
            <p class="text-sm text-gray-600">Sign in to your account</p>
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
