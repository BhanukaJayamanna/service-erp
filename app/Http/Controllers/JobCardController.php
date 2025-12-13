<?php

namespace App\Http\Controllers;

use App\Models\JobCard;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\JobCardMaterial;
use App\Models\ServiceType;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        
        $serviceTypes = \App\Models\ServiceType::active()->orderBy('category')->orderBy('name')->get();
        $selectedCustomerId = $request->get('customer_id');
        
        return view('job-cards.create', compact('customers', 'technicians', 'serviceTypes', 'selectedCustomerId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:service_types,id',
            'materials' => 'nullable|array',
            'materials.*.product_id' => 'required|exists:products,id',
            'materials.*.quantity' => 'required|numeric|min:0.01',
            'materials.*.unit_cost' => 'required|numeric|min:0',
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

        // Debug: check if services are in validated data
        if (!isset($validated['services']) || empty($validated['services'])) {
            Log::error('No services in validated data', ['validated' => $validated, 'request_all' => $request->all()]);
        } else {
            Log::info('Services found in validated data', ['services' => $validated['services']]);
        }

        try {
            // Generate job number in format JC2025001, JC2025002, etc.
            $currentYear = date('Y');
            $lastJobCard = JobCard::where('job_number', 'like', 'JC' . $currentYear . '%')
                ->orderBy('job_number', 'desc')
                ->first();
            
            if ($lastJobCard) {
                // Extract the sequential number from the last job number (last 3 digits)
                $lastNumber = (int) substr($lastJobCard->job_number, -3);
                $nextNumber = $lastNumber + 1;
            } else {
                // Start from 001 if no job cards exist for this year
                $nextNumber = 1;
            }
            
            $jobNumber = 'JC' . $currentYear . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            
            // Map form fields to database fields
            $jobCardData = [
                'job_number' => $jobNumber,
                'customer_id' => $validated['customer_id'],
                'vehicle_id' => $validated['vehicle_id'],
                'customer_complaints' => $validated['description'] . 
                    (isset($validated['customer_complaint']) && $validated['customer_complaint'] ? "\n\nCustomer Complaint: " . $validated['customer_complaint'] : ''),
                'subtotal' => $validated['total_amount'] ?? 0,
                'total_amount' => $validated['total_amount'] ?? 0,
                'status' => 'created',
                'cashier_id' => Auth::id() ?? 1, // Use authenticated user or default to 1
            ];
            
            $jobCard = JobCard::create($jobCardData);

            // Create job card items for selected services
            if (isset($validated['services']) && is_array($validated['services'])) {
                Log::info('Processing services loop', ['service_count' => count($validated['services'])]);
                foreach ($validated['services'] as $serviceId) {
                    Log::info('Processing service', ['service_id' => $serviceId]);
                    $service = \App\Models\ServiceType::find($serviceId);
                    if ($service) {
                        Log::info('Creating JobCardItem', ['service' => $service->name]);
                        \App\Models\JobCardItem::create([
                            'job_card_id' => $jobCard->id,
                            'service_type_id' => $serviceId,
                            'description' => $service->name,
                            'quantity' => 1,
                            'unit_price' => $service->price,
                            'total_price' => $service->price,
                            'estimated_time' => $service->estimated_time,
                        ]);
                        Log::info('JobCardItem created successfully');
                    } else {
                        Log::error('Service not found', ['service_id' => $serviceId]);
                    }
                }
            } else {
                Log::error('Services condition not met', ['services' => $validated['services'] ?? null]);
            }

            // Create job card materials
            if (isset($validated['materials']) && is_array($validated['materials'])) {
                foreach ($validated['materials'] as $material) {
                    $product = \App\Models\Product::find($material['product_id']);
                    if ($product) {
                        \App\Models\JobCardMaterial::create([
                            'job_card_id' => $jobCard->id,
                            'product_id' => $material['product_id'],
                            'quantity_used' => $material['quantity'],
                            'unit_cost' => $material['unit_cost'],
                            'total_cost' => $material['quantity'] * $material['unit_cost'],
                            'issued_at' => now(),
                            'issued_by' => Auth::id() ?? 1,
                        ]);
                    }
                }
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Job card created successfully.',
                    'job_card' => $jobCard
                ]);
            }

            return redirect()->route('job-cards.index')->with('success', 'Job card created successfully.');
                           
        } catch (\Exception $e) {
            Log::error('Job card creation failed: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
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
            'supervisor',
            'invoice'
        ]);

        return view('job-cards.show', compact('jobCard'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jobCard = JobCard::with(['customer', 'vehicle', 'items.serviceType', 'materials.product', 'cashier', 'supervisor'])
                          ->findOrFail($id);
        
        // Get all required data for the edit form
        $customers = Customer::orderBy('name')->get();
        $vehicles = Vehicle::orderBy('license_plate')->get();
        $serviceTypes = ServiceType::where('status', 'active')->orderBy('name')->get();
        $products = Product::where('status', 'active')->orderBy('name')->get();
        $users = User::where('status', 'active')->orderBy('name')->get();
        $technicians = Employee::where('status', 'active')->orderBy('first_name')->get();
        
        return view('job-cards.edit', compact(
            'jobCard',
            'customers', 
            'vehicles', 
            'serviceTypes', 
            'products', 
            'users',
            'technicians'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $jobCard = JobCard::findOrFail($id);
        
        // Validate the request
        $validatedData = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'cashier_id' => 'required|exists:users,id',
            'supervisor_id' => 'nullable|exists:users,id',
            'current_mileage' => 'nullable|integer|min:0',
            'customer_complaints' => 'nullable|string',
            'inspection_notes' => 'nullable|string',
            'items' => 'nullable|array',
            'items.*.service_type_id' => 'required_with:items|exists:service_types,id',
            'items.*.description' => 'required_with:items|string',
            'items.*.quantity' => 'required_with:items|numeric|min:1',
            'items.*.unit_price' => 'required_with:items|numeric|min:0',
            'materials' => 'nullable|array',
            'materials.*.product_id' => 'required_with:materials|exists:products,id',
            'materials.*.quantity' => 'required_with:materials|numeric|min:1',
            'materials.*.unit_cost' => 'required_with:materials|numeric|min:0',
        ]);

        try {
            // Update job card
            $jobCard->update([
                'customer_id' => $validatedData['customer_id'],
                'vehicle_id' => $validatedData['vehicle_id'],
                'cashier_id' => $validatedData['cashier_id'],
                'supervisor_id' => $validatedData['supervisor_id'] ?? null,
                'current_mileage' => $validatedData['current_mileage'],
                'customer_complaints' => $validatedData['customer_complaints'],
                'inspection_notes' => $validatedData['inspection_notes'],
            ]);

            // Update items
            if (isset($validatedData['items'])) {
                $jobCard->items()->delete();
                foreach ($validatedData['items'] as $item) {
                    $jobCard->items()->create([
                        'service_type_id' => $item['service_type_id'],
                        'description' => $item['description'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['quantity'] * $item['unit_price'],
                    ]);
                }
            }

            // Update materials
            if (isset($validatedData['materials'])) {
                $jobCard->materials()->delete();
                foreach ($validatedData['materials'] as $material) {
                    $jobCard->materials()->create([
                        'product_id' => $material['product_id'],
                        'quantity' => $material['quantity'],
                        'unit_cost' => $material['unit_cost'],
                        'total_cost' => $material['quantity'] * $material['unit_cost'],
                    ]);
                }
            }

            // Recalculate totals
            $jobCard->calculateTotals();
            $jobCard->saveQuietly();

            return redirect()->route('job-cards.show', $jobCard)
                           ->with('success', 'Job card updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to update job card: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jobCard = JobCard::findOrFail($id);
        
        // Delete related records to maintain data integrity
        $jobCard->items()->delete();
        $jobCard->materials()->delete();
        $jobCard->invoice()->delete();
        $jobCard->approvalWorkflow()->delete();
        
        // Delete the job card itself
        $jobCard->delete();
        
        return redirect()->route('job-cards.index')
                        ->with('success', 'Job card deleted successfully.');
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
            try {
                $jobCard->update([
                    'status' => 'completed',
                    'completed_at' => now()
                ]);
                // Invoice will be automatically created by JobCardObserver

                return redirect()->route('job-cards.show', $jobCard)
                               ->with('success', 'Job card completed successfully. Invoice has been generated automatically.');
            } catch (\Exception $e) {
                return redirect()->route('job-cards.index')
                               ->with('error', 'Failed to complete job card: ' . $e->getMessage());
            }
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

        // If invoice already exists, redirect to invoice show page
        if ($jobCard->invoice) {
            return redirect()->route('invoices.show', $jobCard->invoice)
                           ->with('info', 'Invoice already exists for this job card.');
        }

        // Load relationships needed for the invoice
        $jobCard->load([
            'customer',
            'vehicle',
            'items.serviceType',
            'materials.product'
        ]);

        return view('job-cards.invoice', compact('jobCard'));
    }
}
