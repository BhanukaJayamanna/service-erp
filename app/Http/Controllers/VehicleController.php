<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\VehicleDefaultMaterial;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $vehicles = Vehicle::with(['customers', 'jobCards' => function($query) {
            $query->latest()->limit(5);
        }])->paginate(15);

        // Generate statistics
        $stats = [
            'total_vehicles' => Vehicle::count(),
            'active_vehicles' => Vehicle::where('status', 'active')->count(),
            'service_due' => Vehicle::whereHas('customers', function($query) {
                $query->where('next_service_date', '<=', now()->addDays(30));
            })->count(),
            'new_this_month' => Vehicle::whereMonth('created_at', now()->month)
                                     ->whereYear('created_at', now()->year)
                                     ->count()
        ];

        return view('vehicles.index', compact('vehicles', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $customers = Customer::orderBy('name')->get();
        return view('vehicles.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'vehicle_type' => 'required|in:sedan,suv,hatchback,pickup,van,truck,motorcycle,other',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => ['required', 'string', 'max:20', 'unique:vehicles', 'regex:/^[A-Z]{3}-[0-9]{4}$/'],
            'vin' => 'nullable|string|max:17|unique:vehicles',
            'color' => 'nullable|string|max:50',
            'fuel_type' => 'required|in:petrol,diesel,hybrid,electric',
            'status' => 'required|in:active,inactive,maintenance',
            'customer_id' => 'nullable|exists:customers,id',
            'purchase_date' => 'nullable|date',
            'mileage' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
            'default_materials' => 'nullable|array',
            'default_materials.*.product_id' => 'required|exists:products,id',
            'default_materials.*.quantity' => 'required|numeric|min:0.01'
        ], [
            'license_plate.regex' => 'License plate must be in the format XXX-XXXX (e.g., CAA-1234). Only uppercase letters and numbers are allowed.'
        ]);

        try {
            $vehicle = Vehicle::create($validated);

            // Attach to customer if provided
            if ($request->customer_id) {
                $vehicle->customers()->attach($request->customer_id, [
                    'purchase_date' => $request->purchase_date,
                    'mileage' => $request->mileage,
                    'notes' => $request->notes
                ]);
            }

            // Save default materials
            if ($request->has('default_materials') && is_array($request->default_materials)) {
                foreach ($request->default_materials as $material) {
                    $vehicle->defaultMaterials()->create([
                        'product_id' => $material['product_id'],
                        'default_quantity' => $material['quantity'],
                        'is_active' => true
                    ]);
                }
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Vehicle registered successfully.',
                    'vehicle' => $vehicle
                ]);
            }

            return redirect()->route('vehicles.index')->with('success', 'Vehicle registered successfully.');
        } catch (\Exception $e) {
            Log::error('Vehicle creation failed: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to register vehicle. Please try again.'
                ], 500);
            }

            return redirect()->back()->withInput()->with('error', 'Failed to register vehicle. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle): View
    {
        $vehicle->load(['customers', 'jobCards.items', 'jobCards.materials']);
        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicle $vehicle): View
    {
        $customers = Customer::orderBy('name')->get();
        return view('vehicles.edit', compact('vehicle', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        // Log the incoming data for debugging
        Log::info('Vehicle update request data:', $request->all());

        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'registration_number' => ['required', 'string', 'max:20', 'unique:vehicles,license_plate,' . $vehicle->id, 'regex:/^[A-Z]{3}-[0-9]{4}$/'],
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'vin' => 'nullable|string|max:17|unique:vehicles,vin,' . $vehicle->id,
            'color' => 'nullable|string|max:50',
            'fuel_type' => 'required|in:petrol,diesel,hybrid,electric',
            'status' => 'nullable|in:active,inactive,maintenance',
            // Additional fields (will be stored in pivot table or ignored for now)
            'transmission' => 'nullable|string',
            'engine_capacity' => 'nullable|integer|min:1',
            'engine_number' => 'nullable|string|max:50',
            'chassis_number' => 'nullable|string|max:50',
            'current_mileage' => 'nullable|integer|min:0',
            'purchase_date' => 'nullable|date',
            'insurance_company' => 'nullable|string|max:255',
            'insurance_expiry' => 'nullable|date',
            'notes' => 'nullable|string',
            'default_materials' => 'nullable|array',
            'default_materials.*.product_id' => 'required|exists:products,id',
            'default_materials.*.quantity' => 'required|numeric|min:0.01'
        ], [
            'registration_number.regex' => 'License plate must be in the format XXX-XXXX (e.g., CAA-1234). Only uppercase letters and numbers are allowed.'
        ]);

        try {
            // Map registration_number to license_plate for database
            $vehicleData = [
                'make' => $validated['make'],
                'model' => $validated['model'],
                'year' => (string) $validated['year'],
                'license_plate' => $validated['registration_number'],
                'color' => $validated['color'],
                'fuel_type' => $validated['fuel_type'],
                'transmission' => $validated['transmission'],
                'engine_capacity' => $validated['engine_capacity'],
                'engine_number' => $validated['engine_number'],
                'chassis_number' => $validated['chassis_number'],
                'current_mileage' => $validated['current_mileage'],
                'purchase_date' => $validated['purchase_date'],
                'insurance_company' => $validated['insurance_company'],
                'insurance_expiry' => $validated['insurance_expiry'],
                'notes' => $validated['notes'],
            ];

            // Only add vin if it's provided (nullable field)
            if (!empty($validated['vin'])) {
                $vehicleData['vin'] = $validated['vin'];
            }

            // Only add status if it's provided and valid
            if (!empty($validated['status'])) {
                $vehicleData['status'] = $validated['status'];
            }

            Log::info('Vehicle data to update:', $vehicleData);

            // Update vehicle
            $vehicle->update($vehicleData);

            // Handle customer relationship - simplified
            if ($request->filled('customer_id')) {
                // Remove existing customer relationships
                $vehicle->customers()->detach();
                
                // Add new customer relationship
                $vehicle->customers()->attach($request->customer_id, [
                    'created_at' => now(), 
                    'updated_at' => now()
                ]);
            } else {
                // Remove all customer relationships if no customer selected
                $vehicle->customers()->detach();
            }

            // Update default materials
            $vehicle->defaultMaterials()->delete(); // Remove existing
            if ($request->has('default_materials') && is_array($request->default_materials)) {
                foreach ($request->default_materials as $material) {
                    if (!empty($material['product_id']) && !empty($material['quantity'])) {
                        $vehicle->defaultMaterials()->create([
                            'product_id' => $material['product_id'],
                            'default_quantity' => $material['quantity'],
                            'is_active' => true
                        ]);
                    }
                }
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Vehicle updated successfully.',
                    'vehicle' => $vehicle->fresh()
                ]);
            }

            return redirect()->route('vehicles.show', $vehicle->id)->with('success', 'Vehicle updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed:', $e->errors());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            Log::error('Vehicle update failed: ' . $e->getMessage(), [
                'vehicle_id' => $vehicle->id,
                'request_data' => $request->all(),
                'stack_trace' => $e->getTraceAsString()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update vehicle. Please try again.',
                    'errors' => ['general' => [$e->getMessage()]]
                ], 500);
            }

            return redirect()->back()->withInput()->with('error', 'Failed to update vehicle. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        // Check if vehicle has active job cards
        $activeJobCards = $vehicle->jobCards()->whereIn('status', ['pending', 'approved', 'in_progress'])->count();
        
        if ($activeJobCards > 0) {
            return redirect()->route('vehicles.index')->with('error', 'Cannot delete vehicle with active job cards.');
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted successfully.');
    }

    /**
     * Get service history for a vehicle (API endpoint)
     */
    public function getServiceHistory(Vehicle $vehicle)
    {
        try {
            $history = $vehicle->jobCards()
                ->with(['customer', 'items.serviceType', 'materials.product'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($jobCard) {
                    return [
                        'id' => $jobCard->id,
                        'job_number' => $jobCard->job_number,
                        'status' => $jobCard->status,
                        'customer_complaints' => $jobCard->customer_complaints,
                        'current_mileage' => $jobCard->current_mileage,
                        'total_amount' => $jobCard->total_amount,
                        'created_at' => $jobCard->created_at,
                        'completed_at' => $jobCard->completed_at,
                        'services' => $jobCard->items->map(function ($item) {
                            return [
                                'service_name' => $item->serviceType->name ?? 'Unknown Service',
                                'quantity' => $item->quantity,
                                'unit_price' => $item->unit_price,
                                'total_price' => $item->total_price,
                            ];
                        }),
                        'materials' => $jobCard->materials->map(function ($material) {
                            return [
                                'material_name' => $material->product->name ?? 'Unknown Material',
                                'quantity' => $material->quantity_used,
                                'unit_cost' => $material->unit_cost,
                                'total_cost' => $material->total_cost,
                            ];
                        })
                    ];
                });

            return response()->json([
                'success' => true,
                'history' => $history
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching service history: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch service history',
                'history' => []
            ]);
        }
    }

    /**
     * Get default materials for a vehicle.
     */
    public function getDefaultMaterials(Vehicle $vehicle): JsonResponse
    {
        $defaultMaterials = $vehicle->activeDefaultMaterials->map(function ($defaultMaterial) {
            return [
                'id' => $defaultMaterial->product->id,
                'name' => $defaultMaterial->product->name,
                'sku' => $defaultMaterial->product->code,
                'default_quantity' => $defaultMaterial->default_quantity,
                'unit_price' => $defaultMaterial->product->selling_price ?? 0,
                'stock_quantity' => $defaultMaterial->product->current_stock ?? 0,
            ];
        });

        return response()->json([
            'materials' => $defaultMaterials
        ]);
    }
}
