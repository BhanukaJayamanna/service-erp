<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleMaterialCompatibility;
use App\Models\Product;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class VehicleMaterialCompatibilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = VehicleMaterialCompatibility::with(['product', 'createdBy']);

        // Search and filter functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('vehicle_make', 'like', "%{$search}%")
                  ->orWhere('vehicle_model', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($productQuery) use ($search) {
                      $productQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('make')) {
            $query->where('vehicle_make', $request->make);
        }

        if ($request->filled('compatibility_type')) {
            $query->where('compatibility_type', $request->compatibility_type);
        }

        if ($request->filled('status')) {
            $status = $request->status === 'active' ? true : false;
            $query->where('is_active', $status);
        }

        $compatibilities = $query->orderBy('vehicle_make')
                                ->orderBy('vehicle_model')
                                ->orderBy('vehicle_year_from')
                                ->paginate(20);

        // Get unique vehicle makes for filter dropdown
        $vehicleMakes = VehicleMaterialCompatibility::distinct()
                                                   ->pluck('vehicle_make')
                                                   ->sort()
                                                   ->values();

        return view('admin.vehicle-material-compatibility.index', compact(
            'compatibilities', 
            'vehicleMakes'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::select('id', 'name', 'code')
            ->orderBy('name')
            ->get();

        $vehicleMakes = Vehicle::select('make')
            ->distinct()
            ->whereNotNull('make')
            ->orderBy('make')
            ->pluck('make')
            ->toArray();

        return view('admin.vehicle-material-compatibility.create', compact('products', 'vehicleMakes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_make' => 'required|string|max:255',
            'vehicle_model' => 'nullable|string|max:255',
            'vehicle_year_from' => 'nullable|string|max:4',
            'vehicle_year_to' => 'nullable|string|max:4',
            'engine_type' => 'nullable|string|max:255',
            'engine_capacity' => 'nullable|string|max:255',
            'transmission' => 'nullable|string|max:255',
            'product_id' => 'required|exists:products,id',
            'compatibility_type' => 'required|in:required,recommended,alternative,incompatible',
            'quantity_min' => 'nullable|numeric|min:0',
            'quantity_max' => 'nullable|numeric|min:0|gte:quantity_min',
            'specification' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $validated['created_by'] = Auth::id();
        $validated['is_active'] = $request->has('is_active');

        VehicleMaterialCompatibility::create($validated);

        return redirect()->route('admin.vehicle-material-compatibility.index')
                        ->with('success', 'Vehicle-material compatibility rule created successfully.');
    }

    /**
     * Get compatible materials for a specific vehicle via AJAX.
     */
    public function getCompatibleMaterials(Request $request)
    {
        $vehicleId = $request->input('vehicle_id');
        $vehicle = Vehicle::find($vehicleId);

        if (!$vehicle) {
            return response()->json(['error' => 'Vehicle not found'], 404);
        }

        $compatibilities = VehicleMaterialCompatibility::active()
            ->forVehicle($vehicle)
            ->with(['product'])
            ->get()
            ->groupBy('compatibility_type');

        $result = [];
        foreach ($compatibilities as $type => $items) {
            $result[$type] = $items->map(function ($item) {
                return [
                    'product_id' => $item->product->id,
                    'product_name' => $item->product->name,
                    'product_code' => $item->product->code,
                    'compatibility_type' => $item->compatibility_type,
                    'quantity_min' => $item->quantity_min,
                    'quantity_max' => $item->quantity_max,
                    'specification' => $item->specification,
                    'notes' => $item->notes,
                    'current_stock' => $item->product->current_stock,
                    'selling_price' => $item->product->selling_price,
                ];
            });
        }

        return response()->json($result);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VehicleMaterialCompatibility $compatibility)
    {
        $products = Product::select('id', 'name', 'code')
            ->orderBy('name')
            ->get();

        $vehicleMakes = Vehicle::select('make')
            ->distinct()
            ->whereNotNull('make')
            ->orderBy('make')
            ->pluck('make')
            ->toArray();

        return view('admin.vehicle-material-compatibility.edit', compact('compatibility', 'products', 'vehicleMakes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VehicleMaterialCompatibility $compatibility)
    {
        $validated = $request->validate([
            'vehicle_make' => 'required|string|max:255',
            'vehicle_model' => 'nullable|string|max:255',
            'vehicle_year_from' => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'vehicle_year_to' => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'engine_type' => 'nullable|in:petrol,diesel,hybrid,electric',
            'engine_capacity' => 'nullable|string|max:100',
            'transmission' => 'nullable|in:manual,automatic,cvt',
            'product_id' => 'required|exists:products,id',
            'compatibility_type' => 'required|in:required,recommended,alternative,incompatible',
            'quantity_min' => 'nullable|numeric|min:0',
            'quantity_max' => 'nullable|numeric|min:0',
            'specification' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Handle custom vehicle make if provided
        if ($request->input('custom_vehicle_make')) {
            $validated['vehicle_make'] = $request->input('custom_vehicle_make');
        }

        $validated['is_active'] = $request->has('is_active');

        $compatibility->update($validated);

        return redirect()->route('admin.vehicle-material-compatibility.index')
                        ->with('success', 'Vehicle-material compatibility rule updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleMaterialCompatibility $compatibility)
    {
        $compatibility->delete();

        return redirect()->route('admin.vehicle-material-compatibility.index')
                        ->with('success', 'Vehicle-material compatibility rule deleted successfully.');
    }
}
