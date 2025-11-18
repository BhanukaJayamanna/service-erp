<?php

namespace App\Http\Controllers;

use App\Models\JobCard;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class JobCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobCards = JobCard::with(['customer', 'vehicle'])
                          ->latest()
                          ->paginate(20);
        
        $statusCounts = JobCard::selectRaw('status, count(*) as count')
                             ->groupBy('status')
                             ->pluck('count', 'status')
                             ->toArray();
        
        return view('job-cards.index', compact('jobCards', 'statusCounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $customers = Customer::orderBy('name')->get();
        $technicians = Employee::where('position', 'technician')
                              ->orWhere('position', 'mechanic')
                              ->orWhere('position', 'LIKE', '%tech%')
                              ->orderBy('first_name')
                              ->get();
        
        // If no technicians found, get all employees
        if ($technicians->isEmpty()) {
            $technicians = Employee::where('status', 'active')->orderBy('first_name')->get();
        }
        
        $selectedCustomerId = $request->get('customer_id');
        
        return view('job-cards.create', compact('customers', 'technicians', 'selectedCustomerId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_type' => 'required|string|max:255',
            'priority' => 'required|in:normal,high,urgent',
            'assigned_to' => 'nullable|exists:employees,id',
            'description' => 'required|string',
            'customer_complaint' => 'nullable|string',
            'estimated_hours' => 'nullable|numeric|min:0',
            'expected_delivery' => 'nullable|date',
            'service_cost' => 'nullable|numeric|min:0',
            'material_cost' => 'nullable|numeric|min:0',
            'total_amount' => 'nullable|numeric|min:0'
        ]);

        try {
            // Generate job number
            $jobNumber = JobCard::generateJobNumber();
            
            // Map form fields to database fields
            $jobCardData = [
                'job_number' => $jobNumber,
                'customer_id' => $validated['customer_id'],
                'vehicle_id' => $validated['vehicle_id'],
                'customer_complaints' => $validated['description'] . 
                    ($validated['customer_complaint'] ? "\n\nCustomer Complaint: " . $validated['customer_complaint'] : ''),
                'subtotal' => $validated['total_amount'] ?? 0,
                'total_amount' => $validated['total_amount'] ?? 0,
                'status' => 'created',
                'cashier_id' => Auth::id(),
            ];
            
            $jobCard = JobCard::create($jobCardData);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Job card created successfully.',
                    'job_card' => $jobCard
                ]);
            }

            return redirect()->route('job-cards.index')
                           ->with('success', 'Job card created successfully.');
                           
        } catch (\Exception $e) {
            Log::error('Job card creation failed: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create job card. Please try again.'
                ], 500);
            }

            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to create job card. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(JobCard $jobCard)
    {
        $jobCard->load([
            'customer', 
            'vehicle', 
            'cashier',
            'supervisor'
        ]);

        return view('job-cards.show', compact('jobCard'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Approve a job card.
     */
    public function approve(JobCard $jobCard): RedirectResponse
    {
        if (in_array($jobCard->status, ['created', 'waiting_approval'])) {
            $jobCard->update([
                'status' => 'approved',
                'approved_at' => now()
            ]);

            return redirect()->route('job-cards.index')
                           ->with('success', 'Job card approved successfully.');
        }

        return redirect()->route('job-cards.index')
                       ->with('error', 'Job card cannot be approved.');
    }

    /**
     * Complete a job card.
     */
    public function complete(JobCard $jobCard): RedirectResponse
    {
        if (in_array($jobCard->status, ['approved', 'in_progress'])) {
            $jobCard->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);

            return redirect()->route('job-cards.index')
                           ->with('success', 'Job card marked as completed.');
        }

        return redirect()->route('job-cards.index')
                       ->with('error', 'Job card cannot be completed.');
    }

    /**
     * Generate invoice for a completed job card.
     */
    public function generateInvoice(JobCard $jobCard)
    {
        if ($jobCard->status !== 'completed') {
            return redirect()->route('job-cards.index')
                           ->with('error', 'Only completed job cards can be invoiced.');
        }

        return view('job-cards.invoice', compact('jobCard'));
    }
}
