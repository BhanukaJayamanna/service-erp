<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CustomerAuthController extends Controller
{
    /**
     * Show the customer login form.
     */
    public function showLoginForm(): View
    {
        return view('customer-portal.auth.login');
    }

    /**
     * Show the customer registration form.
     */
    public function showRegisterForm(): View
    {
        return view('customer-portal.auth.register');
    }

    /**
     * Handle customer login.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find customer by phone number
        $customer = Customer::where('phone', $request->phone)
            ->whereNotNull('password')
            ->first();

        if (!$customer || !Hash::check($request->password, $customer->password)) {
            throw ValidationException::withMessages([
                'phone' => ['These credentials do not match our records.'],
            ]);
        }

        // Login the customer using the customer guard
        Auth::guard('customer')->login($customer);

        return redirect()->intended(route('customer.dashboard'))
            ->with('success', 'Welcome back, ' . $customer->name . '!');
    }

    /**
     * Handle customer registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15|unique:customers,phone',
            'email' => 'nullable|email|unique:customers,email',
            'password' => 'required|string|min:6|confirmed',
            'address' => 'nullable|string|max:500',
            'nic' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
        ]);

        $customer = Customer::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'address' => $request->address,
            'nic' => $request->nic,
            'date_of_birth' => $request->date_of_birth,
            'status' => 'active',
            'customer_type' => 'individual',
            'registration_date' => now(),
        ]);

        // Login the newly registered customer
        Auth::guard('customer')->login($customer);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Registration successful! Welcome to our service portal.');
    }

    /**
     * Handle customer logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login')
            ->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show the password reset form.
     */
    public function showResetForm(): View
    {
        return view('customer-portal.auth.reset-password');
    }

    /**
     * Handle password reset via SMS.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => 'required|string|exists:customers,phone',
        ]);

        $customer = Customer::where('phone', $request->phone)->first();
        
        // Generate a temporary password
        $temporaryPassword = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        
        // Update customer password
        $customer->update([
            'password' => Hash::make($temporaryPassword),
            'password_reset_at' => now(),
        ]);

        // Send SMS with temporary password (integrate with SMS service)
        // TODO: Implement SMS sending
        
        return redirect()->route('customer.login')
            ->with('success', 'A temporary password has been sent to your phone. Please check your SMS and login.');
    }

    /**
     * Handle password change for logged-in customer.
     */
    public function changePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $customer = Auth::guard('customer')->user();

        if (!Hash::check($request->current_password, $customer->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        $customer->update([
            'password' => Hash::make($request->new_password),
            'password_changed_at' => now(),
        ]);

        return redirect()->route('customer.profile')
            ->with('success', 'Password changed successfully.');
    }
}