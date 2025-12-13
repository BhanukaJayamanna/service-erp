<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Vehicle Washing Centre Salawa') }} - Login</title>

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
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .enterprise-input {
                display: block;
                width: 100%;
                border-radius: 0.375rem;
                border: 1px solid #e5e7eb;
                padding: 0.75rem 1rem;
                color: #111827;
                background: #ffffff;
                transition: all 0.15s ease-in-out;
                font-size: 0.875rem;
                line-height: 1.5rem;
            }
            .enterprise-input:focus {
                border-color: #3b82f6;
                outline: none;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            }
            .enterprise-input::placeholder {
                color: #9ca3af;
            }
            .enterprise-btn {
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 0.75rem 1rem;
                border: none;
                border-radius: 0.375rem;
                font-size: 0.875rem;
                font-weight: 500;
                color: white;
                background: #111827;
                transition: all 0.15s ease-in-out;
                cursor: pointer;
            }
            .enterprise-btn:hover {
                background: #1f2937;
            }
            .enterprise-btn:focus {
                outline: none;
                box-shadow: 0 0 0 3px rgba(17, 24, 39, 0.1);
            }
        </style>
    </head>
    <body class="font-inter text-gray-900 antialiased bg-gray-50 min-h-screen">
        <div class="min-h-screen flex flex-col justify-center items-center px-6">
            <!-- Login Card -->
            <div class="w-full max-w-sm">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
