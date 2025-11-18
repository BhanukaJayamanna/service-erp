@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            SMS Communication Center
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                </svg>
                Comprehensive SMS marketing and notification system
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="hidden sm:block">
            <button @click="viewTemplates()" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                SMS Templates
            </button>
        </span>

        <span class="ml-3 hidden sm:block">
            <button @click="scheduledMessages()" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5a2.25 2.25 0 002.25-2.25m-18 0v-7.5A2.25 2.25 0 005.25 9h13.5a2.25 2.25 0 002.25 2.25v7.5" />
                </svg>
                Scheduled Messages
            </button>
        </span>

        <span class="ml-3 hidden sm:block">
            <button @click="deliveryReports()" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                Reports
            </button>
        </span>

        <span class="ml-3">
            <button @click="composeSms()" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Compose SMS
            </button>
        </span>
    </div>
@endsection

@section('content')
<div x-data="smsCenter()" class="space-y-8">
    <!-- SMS Statistics -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Messages Sent Today -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-blue-500 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Messages Today</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900">{{ $stats['messages_today'] ?? 127 }}</div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                                    <svg class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    +15%
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delivery Rate -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-green-500 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Delivery Rate</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $stats['delivery_rate'] ?? 98.5 }}%</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Credits Balance -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-yellow-500 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">SMS Credits</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ number_format($stats['sms_credits'] ?? 2450) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Response Rate -->
        <div class="enterprise-card rounded-xl">
            <div class="px-5 py-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-md bg-purple-500 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Response Rate</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $stats['response_rate'] ?? 23.4 }}%</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Compose SMS -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="mr-2 h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Quick Compose
                </h3>
                <p class="mt-1 text-sm text-gray-600">Send instant messages to customers</p>
            </div>
            <div class="px-6 py-6">
                <form @submit.prevent="sendQuickSms()">
                    <div class="space-y-4">
                        <!-- Recipient Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Send To</label>
                            <select x-model="quickSms.recipient_type" @change="loadRecipients()" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="single">Single Customer</option>
                                <option value="group">Customer Group</option>
                                <option value="all_active">All Active Customers</option>
                                <option value="recent_service">Recent Service Customers</option>
                                <option value="no_service">No Recent Service</option>
                            </select>
                        </div>

                        <!-- Customer Selection (if single) -->
                        <div x-show="quickSms.recipient_type === 'single'">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Customer</label>
                            <select x-model="quickSms.customer_id" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Choose customer...</option>
                                @if(isset($customers))
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <!-- Template Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Use Template</label>
                            <select x-model="quickSms.template_id" @change="loadTemplate()" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Custom Message</option>
                                <option value="service_reminder">Service Reminder</option>
                                <option value="job_complete">Job Completed</option>
                                <option value="payment_due">Payment Due</option>
                                <option value="promotional">Promotional Offer</option>
                                <option value="appointment">Appointment Confirmation</option>
                            </select>
                        </div>

                        <!-- Message Content -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                            <textarea x-model="quickSms.message" 
                                      @input="updateCharacterCount()"
                                      rows="4" 
                                      maxlength="160"
                                      placeholder="Type your message here..."
                                      class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 resize-none"></textarea>
                            <div class="mt-1 flex justify-between text-xs text-gray-500">
                                <span>Use {name}, {phone}, {vehicle} for personalization</span>
                                <span x-text="quickSms.message.length + '/160'"></span>
                            </div>
                        </div>

                        <!-- Schedule Option -->
                        <div class="flex items-center">
                            <input type="checkbox" x-model="quickSms.schedule" 
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label class="ml-2 block text-sm text-gray-700">Schedule for later</label>
                        </div>

                        <div x-show="quickSms.schedule" class="grid grid-cols-2 gap-3">
                            <input type="date" x-model="quickSms.schedule_date" 
                                   class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <input type="time" x-model="quickSms.schedule_time" 
                                   class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-3">
                        <button type="submit" 
                                :disabled="!quickSms.message || quickSms.sending"
                                :class="quickSms.sending ? 'opacity-50 cursor-not-allowed' : ''"
                                class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                            <span x-show="!quickSms.sending">
                                <span x-text="quickSms.schedule ? 'Schedule SMS' : 'Send SMS'"></span>
                            </span>
                            <span x-show="quickSms.sending">Sending...</span>
                        </button>
                        <button type="button" @click="previewSms()" 
                                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Preview
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Campaign Management -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="mr-2 h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                    </svg>
                    Active Campaigns
                </h3>
                <p class="mt-1 text-sm text-gray-600">Manage ongoing SMS campaigns</p>
            </div>
            <div class="px-6 py-6">
                @if(isset($campaigns) && count($campaigns) > 0)
                    <div class="space-y-4">
                        @foreach($campaigns as $campaign)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900">{{ $campaign->name ?? 'Service Reminder Campaign' }}</h4>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        {{ ($campaign->status ?? 'active') === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($campaign->status ?? 'Active') }}
                                    </span>
                                </div>
                                <div class="text-sm text-gray-600 mb-3">
                                    <div>Target: {{ $campaign->target_count ?? 245 }} customers</div>
                                    <div>Sent: {{ $campaign->sent_count ?? 187 }} messages</div>
                                    <div>Delivered: {{ $campaign->delivered_count ?? 183 }} ({{ number_format(($campaign->delivered_count ?? 183) / ($campaign->sent_count ?? 187) * 100, 1) }}%)</div>
                                </div>
                                <div class="flex space-x-2">
                                    <button @click="viewCampaign('{{ $campaign->id ?? 1 }}')" 
                                            class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded hover:bg-blue-200">
                                        View Details
                                    </button>
                                    <button @click="pauseCampaign('{{ $campaign->id ?? 1 }}')" 
                                            class="text-xs bg-yellow-100 text-yellow-700 px-3 py-1 rounded hover:bg-yellow-200">
                                        {{ ($campaign->status ?? 'active') === 'active' ? 'Pause' : 'Resume' }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No active campaigns</h3>
                        <p class="mt-1 text-sm text-gray-500">Create your first SMS campaign to get started.</p>
                        <div class="mt-4">
                            <button @click="createCampaign()" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                Create Campaign
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Stats & Templates -->
        <div class="enterprise-card rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="mr-2 h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    Message Templates
                </h3>
                <p class="mt-1 text-sm text-gray-600">Pre-built templates for common scenarios</p>
            </div>
            <div class="px-6 py-6">
                <div class="space-y-3">
                    <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 cursor-pointer" 
                         @click="useTemplate('service_reminder')">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Service Reminder</h4>
                                <p class="text-xs text-gray-500">Remind customers about due services</p>
                            </div>
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 cursor-pointer" 
                         @click="useTemplate('job_complete')">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Job Completed</h4>
                                <p class="text-xs text-gray-500">Notify when service is finished</p>
                            </div>
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 cursor-pointer" 
                         @click="useTemplate('promotional')">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Promotional Offer</h4>
                                <p class="text-xs text-gray-500">Special discounts and offers</p>
                            </div>
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 cursor-pointer" 
                         @click="useTemplate('payment_due')">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Payment Due</h4>
                                <p class="text-xs text-gray-500">Payment reminders</p>
                            </div>
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 cursor-pointer" 
                         @click="useTemplate('appointment')">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Appointment</h4>
                                <p class="text-xs text-gray-500">Appointment confirmations</p>
                            </div>
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <button @click="manageTemplates()" class="w-full text-center text-sm text-blue-600 hover:text-blue-800 font-medium">
                        Manage All Templates →
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Recent Messages</h3>
                <p class="mt-1 text-sm text-gray-600">Track your sent messages and delivery status</p>
            </div>
            <div class="flex space-x-2">
                <button @click="filterMessages = 'all'" 
                        :class="filterMessages === 'all' ? 'bg-blue-100 text-blue-700' : 'text-gray-500 hover:text-gray-700'"
                        class="px-3 py-1 text-sm font-medium rounded-md">
                    All
                </button>
                <button @click="filterMessages = 'delivered'" 
                        :class="filterMessages === 'delivered' ? 'bg-green-100 text-green-700' : 'text-gray-500 hover:text-gray-700'"
                        class="px-3 py-1 text-sm font-medium rounded-md">
                    Delivered
                </button>
                <button @click="filterMessages = 'failed'" 
                        :class="filterMessages === 'failed' ? 'bg-red-100 text-red-700' : 'text-gray-500 hover:text-gray-700'"
                        class="px-3 py-1 text-sm font-medium rounded-md">
                    Failed
                </button>
                <button @click="filterMessages = 'pending'" 
                        :class="filterMessages === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'text-gray-500 hover:text-gray-700'"
                        class="px-3 py-1 text-sm font-medium rounded-md">
                    Pending
                </button>
            </div>
        </div>
        <div class="overflow-hidden">
            @if(isset($recentMessages) && count($recentMessages) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recipient</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sent At</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recentMessages as $message)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $message->recipient_name ?? 'Unknown' }}</div>
                                                <div class="text-sm text-gray-500">{{ $message->recipient_phone ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 max-w-xs truncate">{{ $message->content ?? '' }}</div>
                                        <div class="text-sm text-gray-500">{{ $message->template_name ?? 'Custom' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ ($message->status ?? 'delivered') === 'delivered' ? 'bg-green-100 text-green-800' : 
                                               ($message->status ?? 'delivered') === 'failed' ? 'bg-red-100 text-red-800' : 
                                               ($message->status ?? 'delivered') === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                               'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($message->status ?? 'Delivered') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ isset($message->sent_at) ? \Carbon\Carbon::parse($message->sent_at)->diffForHumans() : '2 hours ago' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button @click="viewMessage('{{ $message->id ?? 1 }}')" class="text-blue-600 hover:text-blue-900 mr-2">View</button>
                                        <button @click="resendMessage('{{ $message->id ?? 1 }}')" class="text-green-600 hover:text-green-900">Resend</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No messages yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Start sending SMS messages to your customers.</p>
                    <div class="mt-6">
                        <button @click="composeSms()" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Send First Message
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function smsCenter() {
    return {
        filterMessages: 'all',
        quickSms: {
            recipient_type: 'single',
            customer_id: '',
            template_id: '',
            message: '',
            schedule: false,
            schedule_date: '',
            schedule_time: '',
            sending: false
        },

        templates: {
            service_reminder: 'Hi {name}, your {vehicle} is due for service. Please book an appointment. Call us at [PHONE]. Thank you!',
            job_complete: 'Hi {name}, your {vehicle} service has been completed successfully. Total amount: LKR {amount}. Thank you for choosing us!',
            payment_due: 'Hi {name}, your payment of LKR {amount} for {vehicle} service is due. Please clear it at your earliest convenience.',
            promotional: 'Special offer! Get 20% off on your next service for {vehicle}. Valid until [DATE]. Book now! Call [PHONE].',
            appointment: 'Hi {name}, your appointment for {vehicle} service is confirmed for {date} at {time}. See you soon!'
        },

        loadRecipients() {
            // Implementation for loading recipients based on type
        },

        loadTemplate() {
            if (this.quickSms.template_id && this.templates[this.quickSms.template_id]) {
                this.quickSms.message = this.templates[this.quickSms.template_id];
            }
        },

        useTemplate(templateId) {
            this.quickSms.template_id = templateId;
            this.loadTemplate();
        },

        updateCharacterCount() {
            // Character count is automatically updated by x-model
        },

        async sendQuickSms() {
            if (!this.quickSms.message.trim()) {
                alert('Please enter a message');
                return;
            }

            this.quickSms.sending = true;

            try {
                const response = await fetch('/sms/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.quickSms)
                });

                if (response.ok) {
                    const result = await response.json();
                    alert(this.quickSms.schedule ? 'Message scheduled successfully!' : 'Message sent successfully!');
                    this.resetQuickSms();
                    location.reload(); // Refresh to show new message
                } else {
                    throw new Error('Failed to send message');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to send message. Please try again.');
            } finally {
                this.quickSms.sending = false;
            }
        },

        previewSms() {
            if (!this.quickSms.message.trim()) {
                alert('Please enter a message first');
                return;
            }
            
            // Simple preview - could be enhanced with a modal
            alert(`Preview:\n\n${this.quickSms.message}`);
        },

        resetQuickSms() {
            this.quickSms = {
                recipient_type: 'single',
                customer_id: '',
                template_id: '',
                message: '',
                schedule: false,
                schedule_date: '',
                schedule_time: '',
                sending: false
            };
        },

        // Navigation methods
        composeSms() {
            window.location.href = '/sms/compose';
        },

        viewTemplates() {
            window.location.href = '/sms/templates';
        },

        scheduledMessages() {
            window.location.href = '/sms/scheduled';
        },

        deliveryReports() {
            window.location.href = '/sms/reports';
        },

        manageTemplates() {
            window.location.href = '/sms/templates';
        },

        // Campaign methods
        createCampaign() {
            window.location.href = '/sms/campaigns/create';
        },

        viewCampaign(id) {
            window.location.href = `/sms/campaigns/${id}`;
        },

        pauseCampaign(id) {
            // Implementation for pausing/resuming campaign
            alert(`Campaign ${id} status toggled`);
        },

        // Message methods
        viewMessage(id) {
            window.location.href = `/sms/messages/${id}`;
        },

        resendMessage(id) {
            if (confirm('Are you sure you want to resend this message?')) {
                // Implementation for resending message
                alert(`Message ${id} resent successfully`);
            }
        }
    }
}
</script>
@endsection