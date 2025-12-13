@extends('layouts.enterprise')

@section('header')
    <div class="min-w-0 flex-1">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Send Bulk SMS
        </h2>
        <div class="mt-1 flex flex-col sm:mt-0 sm:flex-row sm:flex-wrap sm:space-x-6">
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9 8.25z" />
                </svg>
                Send SMS to multiple customers
            </div>
        </div>
    </div>
    <div class="mt-5 flex lg:ml-4 lg:mt-0">
        <span class="sm:ml-3">
            <a href="{{ route('customers.index') }}" class="enterprise-btn-secondary">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Customers
            </a>
        </span>
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto" x-data="smsCompose()">
    <!-- Selected Customers -->
    @if(count($selectedCustomers) > 0)
    <div class="enterprise-card rounded-xl mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Selected Recipients ({{ count($selectedCustomers) }})</h3>
        </div>
        <div class="px-6 py-6">
            <div class="flex flex-wrap gap-2">
                @foreach($selectedCustomers as $customer)
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        {{ $customer->name }}
                        <span class="ml-1 text-xs text-blue-600">({{ $customer->phone }})</span>
                    </span>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- SMS Compose Form -->
    <div class="enterprise-card rounded-xl">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Compose Message</h3>
        </div>
        <div class="px-6 py-6">
            <form action="{{ route('sms.send') }}" method="POST" class="space-y-6">
                @csrf
                
                @foreach($selectedCustomers as $customer)
                    <input type="hidden" name="customer_ids[]" value="{{ $customer->id }}">
                @endforeach

                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                    <textarea id="message" 
                              name="message" 
                              rows="4" 
                              maxlength="160"
                              x-model="message"
                              @input="updateCharCount()"
                              class="enterprise-input resize-none" 
                              placeholder="Type your message here..."
                              required></textarea>
                    <div class="mt-2 flex justify-between text-sm">
                        <span class="text-gray-500">Maximum 160 characters</span>
                        <span :class="characterCount > 160 ? 'text-red-600' : 'text-gray-500'" x-text="characterCount + '/160'"></span>
                    </div>
                    @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Message Templates -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quick Templates</label>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <button type="button" 
                                @click="useTemplate('Dear valued customer, thank you for choosing our service. We appreciate your business!')"
                                class="text-left p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <div class="text-sm font-medium text-gray-900">Thank You Message</div>
                            <div class="text-xs text-gray-500 mt-1">General appreciation</div>
                        </button>
                        
                        <button type="button" 
                                @click="useTemplate('Your vehicle service is due soon. Please schedule an appointment with us!')"
                                class="text-left p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <div class="text-sm font-medium text-gray-900">Service Reminder</div>
                            <div class="text-xs text-gray-500 mt-1">Maintenance reminder</div>
                        </button>
                        
                        <button type="button" 
                                @click="useTemplate('Special offer! Get 20% off your next service. Valid until end of month.')"
                                class="text-left p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <div class="text-sm font-medium text-gray-900">Promotion</div>
                            <div class="text-xs text-gray-500 mt-1">Special offers</div>
                        </button>
                        
                        <button type="button" 
                                @click="useTemplate('Your service is complete! Please visit us to collect your vehicle. Thank you!')"
                                class="text-left p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <div class="text-sm font-medium text-gray-900">Service Complete</div>
                            <div class="text-xs text-gray-500 mt-1">Completion notice</div>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <div class="text-sm text-gray-600">
                        @if(count($selectedCustomers) > 0)
                            SMS will be sent to {{ count($selectedCustomers) }} customer(s)
                        @else
                            No customers selected
                        @endif
                    </div>
                    <div class="flex space-x-3">
                        <button type="button" onclick="window.history.back()" class="enterprise-btn-secondary">
                            Cancel
                        </button>
                        <button type="submit" 
                                :disabled="!message || characterCount > 160 || {{ count($selectedCustomers) }} === 0"
                                :class="(!message || characterCount > 160 || {{ count($selectedCustomers) }} === 0) ? 'opacity-50 cursor-not-allowed' : ''"
                                class="enterprise-btn-primary">
                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            Send SMS
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- SMS Preview -->
    <div class="enterprise-card rounded-xl" x-show="message">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Message Preview</h3>
        </div>
        <div class="px-6 py-6">
            <div class="max-w-sm mx-auto">
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 font-mono text-sm">
                    <div class="text-gray-600 text-xs mb-2">SMS Preview:</div>
                    <div class="text-gray-900" x-text="message || 'Your message will appear here...'"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function smsCompose() {
    return {
        message: '',
        characterCount: 0,
        
        updateCharCount() {
            this.characterCount = this.message.length;
        },
        
        useTemplate(template) {
            this.message = template;
            this.updateCharCount();
        }
    }
}
</script>
@endsection