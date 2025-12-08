@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Profile Settings
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Manage your account settings and preferences
            </div>
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Profile Information</h3>
            <p class="mt-1 text-sm text-gray-600">Update your account's profile information and email address</p>
        </div>
        <div class="px-6 py-6">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Update Password</h3>
            <p class="mt-1 text-sm text-gray-600">Ensure your account is using a long, random password to stay secure</p>
        </div>
        <div class="px-6 py-6">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="enterprise-card rounded-xl border-red-200">
        <div class="px-6 py-4 border-b border-red-200">
            <h3 class="text-lg font-semibold text-red-900">Delete Account</h3>
            <p class="mt-1 text-sm text-red-600">Permanently delete your account and all associated data</p>
        </div>
        <div class="px-6 py-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
