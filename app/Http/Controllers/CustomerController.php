<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\SmsLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Customer::with(['vehicles', 'jobCards']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $customers = $query->orderBy('name')->paginate(20);

        // Ensure relationships are loaded
        $customers->load(['vehicles', 'jobCards']);

        if ($request->expectsJson()) {
            return response()->json($customers);
        }

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email',
            'phone' => 'required|string|unique:customers,phone',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'id_number' => 'nullable|string|unique:customers,id_number',
        ]);

        $customer = Customer::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Customer created successfully',
                'customer' => $customer
            ], 201);
        }

        return redirect()->route('customers.show', $customer)
                        ->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        $customer->load([
            'vehicles', 
            'jobCards.vehicle', 
            'invoices',
            'smsLogs' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            }
        ]);

        // Get service history
        $serviceHistory = $customer->jobCards()
                                  ->with(['vehicle', 'items.serviceType'])
                                  ->orderBy('created_at', 'desc')
                                  ->paginate(10);

        return view('customers.show', compact('customer', 'serviceHistory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|unique:customers,phone,' . $customer->id,
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'id_number' => 'nullable|string|unique:customers,id_number,' . $customer->id,
            'status' => 'required|in:active,inactive',
        ]);

        $customer->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Customer updated successfully',
                'customer' => $customer
            ]);
        }

        return redirect()->route('customers.show', $customer)
                        ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();
            
            return response()->json([
                'message' => 'Customer deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Cannot delete customer with existing records',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Add vehicle to customer.
     */
    public function addVehicle(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'purchase_date' => 'nullable|date',
            'mileage' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $customer->vehicles()->attach($validated['vehicle_id'], [
            'purchase_date' => $validated['purchase_date'],
            'mileage' => $validated['mileage'],
            'notes' => $validated['notes'],
        ]);

        return response()->json([
            'message' => 'Vehicle added to customer successfully'
        ]);
    }

    /**
     * Send birthday SMS to customers.
     */
    public function sendBirthdayMessages()
    {
        $customers = Customer::whereMonth('date_of_birth', now()->month)
                            ->whereDay('date_of_birth', now()->day)
                            ->where('status', 'active')
                            ->whereNotNull('phone')
                            ->get();

        $sent = 0;
        foreach ($customers as $customer) {
            $message = "Happy Birthday {$customer->name}! 🎉 Thank you for being our valued customer. Visit us today for a special birthday discount!";
            
            SmsLog::create([
                'phone_number' => $customer->phone,
                'message' => $message,
                'type' => 'birthday',
                'reference_type' => 'customer',
                'reference_id' => $customer->id,
                'sent_by' => Auth::id(),
            ]);
            
            $sent++;
        }

        return response()->json([
            'message' => "Birthday messages queued for {$sent} customers"
        ]);
    }

    /**
     * Get customers with vehicles due for service.
     */
    public function serviceDue()
    {
        $customers = Customer::whereHas('vehicles', function ($query) {
            $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
        })->with(['vehicles' => function ($query) {
            $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
        }])->get();

        return response()->json($customers);
    }

    /**
     * Send service reminder SMS.
     */
    public function sendServiceReminders(Request $request)
    {
        $customerIds = $request->input('customer_ids', []);

        if (!empty($customerIds)) {
            // Send reminders to specific customers
            $customers = Customer::whereIn('id', $customerIds)
                ->whereHas('vehicles', function ($query) {
                    $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
                })
                ->with(['vehicles' => function ($query) {
                    $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
                }])
                ->get();
        } else {
            // Send reminders to all customers due for service
            $customers = Customer::whereHas('vehicles', function ($query) {
                $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
            })->with(['vehicles' => function ($query) {
                $query->whereRaw('next_service_date <= ?', [now()->addDays(7)]);
            }])->get();
        }

        $sent = 0;
        foreach ($customers as $customer) {
            foreach ($customer->vehicles as $vehicle) {
                if ($vehicle->pivot->next_service_date && $vehicle->pivot->next_service_date <= now()->addDays(7)) {
                    $message = "Dear {$customer->name}, your {$vehicle->full_description} is due for service on {$vehicle->pivot->next_service_date->format('Y-m-d')}. Please schedule your appointment today!";
                    
                    SmsLog::create([
                        'phone_number' => $customer->phone,
                        'message' => $message,
                        'type' => 'service_reminder',
                        'reference_type' => 'customer',
                        'reference_id' => $customer->id,
                        'sent_by' => Auth::id(),
                    ]);
                    
                    $sent++;
                }
            }
        }

        return response()->json([
            'message' => "Service reminder messages queued for {$sent} customers"
        ]);
    }

    /**
     * Get vehicles for a specific customer (API endpoint)
     */
    public function getVehicles(Customer $customer)
    {
        $vehicles = $customer->vehicles()
            ->select('vehicles.id', 'vehicles.make', 'vehicles.model', 'vehicles.year', 'vehicles.license_plate', 'vehicles.vehicle_type', 'vehicles.color', 'vehicles.fuel_type')
            ->get()
            ->map(function ($vehicle) {
                $vehicle->display_name = $vehicle->full_description;
                return $vehicle;
            });

        return response()->json([
            'vehicles' => $vehicles
        ]);
    }
}
