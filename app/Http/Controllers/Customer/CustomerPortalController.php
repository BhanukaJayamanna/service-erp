<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\JobCard;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class CustomerPortalController extends Controller
{
    /**
     * Show the customer dashboard.
     */
    public function dashboard(): View
    {
        $customer = Auth::guard('customer')->user();
        
        // Get customer statistics
        $stats = $this->getCustomerStats($customer);
        
        // Get recent job cards
        $recentJobs = JobCard::where('customer_id', $customer->id)
            ->with(['vehicle', 'items.serviceType'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get vehicles that need service soon
        $vehiclesDueForService = $customer->vehicles()
            ->wherePivot('next_service_date', '<=', Carbon::now()->addDays(30))
            ->wherePivot('next_service_date', '>=', Carbon::now())
            ->with('pivot')
            ->get();

        return view('customer-portal.dashboard', compact(
            'customer', 
            'stats', 
            'recentJobs', 
            'vehiclesDueForService'
        ));
    }

    /**
     * Show customer profile.
     */
    public function profile(): View
    {
        $customer = Auth::guard('customer')->user();
        
        return view('customer-portal.profile', compact('customer'));
    }

    /**
     * Update customer profile.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'address' => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:15',
            'date_of_birth' => 'nullable|date',
            'preferred_contact_method' => 'nullable|in:phone,email,sms',
            'notification_preferences' => 'nullable|array',
        ]);

        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'emergency_contact' => $request->emergency_contact,
            'date_of_birth' => $request->date_of_birth,
            'preferred_contact_method' => $request->preferred_contact_method ?? 'phone',
            'notification_preferences' => json_encode($request->notification_preferences ?? []),
        ]);

        return redirect()->route('customer.profile')
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Show customer vehicles.
     */
    public function vehicles(): View
    {
        $customer = Auth::guard('customer')->user();
        
        $vehicles = $customer->vehicles()
            ->withPivot([
                'last_service_date',
                'next_service_date', 
                'last_service_mileage',
                'notes'
            ])
            ->get();

        return view('customer-portal.vehicles', compact('customer', 'vehicles'));
    }

    /**
     * Show customer service history.
     */
    public function serviceHistory(): View
    {
        $customer = Auth::guard('customer')->user();
        
        $jobCards = JobCard::where('customer_id', $customer->id)
            ->with(['vehicle', 'items.serviceType', 'materials.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer-portal.service-history', compact('customer', 'jobCards'));
    }

    /**
     * Show specific job card details.
     */
    public function jobCardDetails($id): View
    {
        $customer = Auth::guard('customer')->user();
        
        $jobCard = JobCard::where('customer_id', $customer->id)
            ->where('id', $id)
            ->with([
                'vehicle',
                'items.serviceType',
                'materials.product',
                'assignedTo',
                'approvedBy'
            ])
            ->firstOrFail();

        return view('customer-portal.job-card-details', compact('customer', 'jobCard'));
    }

    /**
     * Download job card invoice.
     */
    public function downloadInvoice($id)
    {
        $customer = Auth::guard('customer')->user();
        
        $jobCard = JobCard::where('customer_id', $customer->id)
            ->where('id', $id)
            ->with([
                'customer',
                'vehicle', 
                'items.serviceType',
                'materials.product'
            ])
            ->firstOrFail();

        return view('job-cards.invoice', compact('jobCard'));
    }

    /**
     * Get customer statistics.
     */
    private function getCustomerStats(Customer $customer): array
    {
        $totalJobs = JobCard::where('customer_id', $customer->id)->count();
        $completedJobs = JobCard::where('customer_id', $customer->id)
            ->where('status', 'completed')
            ->count();
        $pendingJobs = JobCard::where('customer_id', $customer->id)
            ->whereIn('status', ['pending', 'in_progress', 'approved'])
            ->count();
        $totalSpent = JobCard::where('customer_id', $customer->id)
            ->where('status', 'completed')
            ->sum('total_amount');
        $vehicleCount = $customer->vehicles()->count();
        
        $lastServiceDate = JobCard::where('customer_id', $customer->id)
            ->where('status', 'completed')
            ->latest('created_at')
            ->value('created_at');

        return [
            'total_jobs' => $totalJobs,
            'completed_jobs' => $completedJobs,
            'pending_jobs' => $pendingJobs,
            'total_spent' => $totalSpent,
            'vehicle_count' => $vehicleCount,
            'last_service_date' => $lastServiceDate,
            'loyalty_points' => floor($totalSpent / 100), // 1 point per 100 LKR
        ];
    }

    /**
     * Show loyalty rewards page.
     */
    public function loyaltyRewards(): View
    {
        $customer = Auth::guard('customer')->user();
        $stats = $this->getCustomerStats($customer);
        
        // Calculate loyalty tier based on total spent
        $loyaltyTier = $this->calculateLoyaltyTier($stats['total_spent']);
        
        return view('customer-portal.loyalty-rewards', compact(
            'customer', 
            'stats', 
            'loyaltyTier'
        ));
    }

    /**
     * Calculate loyalty tier.
     */
    private function calculateLoyaltyTier($totalSpent): array
    {
        if ($totalSpent >= 100000) {
            return [
                'name' => 'Platinum',
                'color' => 'gray-400',
                'discount' => 15,
                'benefits' => [
                    '15% discount on all services',
                    'Priority booking slots',
                    'Free pickup and delivery',
                    'Extended warranty coverage'
                ]
            ];
        } elseif ($totalSpent >= 50000) {
            return [
                'name' => 'Gold',
                'color' => 'yellow-400',
                'discount' => 10,
                'benefits' => [
                    '10% discount on all services',
                    'Priority customer support',
                    'Free annual vehicle inspection',
                    'Complimentary car wash'
                ]
            ];
        } elseif ($totalSpent >= 20000) {
            return [
                'name' => 'Silver',
                'color' => 'gray-300',
                'discount' => 5,
                'benefits' => [
                    '5% discount on services',
                    'Service reminder SMS',
                    'Birthday special offers'
                ]
            ];
        } else {
            return [
                'name' => 'Bronze',
                'color' => 'orange-400',
                'discount' => 0,
                'benefits' => [
                    'Service history tracking',
                    'Online appointment booking',
                    'Digital invoices'
                ]
            ];
        }
    }
}