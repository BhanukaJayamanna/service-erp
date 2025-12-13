<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Supplier;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Product::query();

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Apply category filter
        if ($request->filled('category')) {
            $query->where('category', $request->get('category'));
        }

        // Apply low stock filter
        if ($request->boolean('low_stock')) {
            $query->whereRaw('current_stock <= minimum_stock');
        }

        $products = $query->latest()->paginate(15);

        // Get unique categories for filter dropdown
        $categories = Product::distinct('category')
                            ->whereNotNull('category')
                            ->pluck('category')
                            ->filter()
                            ->sort();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get(['id', 'name']);
        $categories = ProductCategory::active()->ordered()->get(['id', 'name', 'code']);
        return view('products.create', compact('suppliers', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:products|max:50',
            'barcode' => 'nullable|string|unique:products|max:50',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'category_id' => 'nullable|exists:product_categories,id',
            'unit' => 'required|string|max:20',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0|gte:cost_price',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'maximum_stock' => 'nullable|integer|gte:minimum_stock',
            'location' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
            'supplier_id' => 'nullable|exists:suppliers,id'
        ]);

        $product = Product::create($validated);

        // Record initial stock movement
        if ($validated['current_stock'] > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'stock_in',
                'quantity' => $validated['current_stock'],
                'quantity_before' => 0,
                'quantity_after' => $validated['current_stock'],
                'unit_cost' => $validated['cost_price'],
                'reference_type' => 'initial_stock',
                'reference_id' => null,
                'notes' => 'Initial stock entry',
                'created_by' => Auth::id()
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        $product->load(['supplier', 'stockMovements' => function($query) {
            $query->latest()->limit(20);
        }, 'purchaseOrderItems.purchaseOrder']);

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $product->load(['jobCardMaterials', 'purchaseOrderItems']);
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get(['id', 'name']);
        $categories = ProductCategory::active()->ordered()->get(['id', 'name', 'code']);
        return view('products.edit', compact('product', 'suppliers', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:products,code,' . $product->id,
            'barcode' => 'nullable|string|max:50|unique:products,barcode,' . $product->id,
            'description' => 'nullable|string',
            'category' => 'required|string',
            'category_id' => 'nullable|exists:product_categories,id',
            'unit' => 'required|string|max:20',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0|gte:cost_price',
            'minimum_stock' => 'required|integer|min:0',
            'maximum_stock' => 'nullable|integer|gte:minimum_stock',
            'location' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
            'supplier_id' => 'nullable|exists:suppliers,id'
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Check if product has recent stock movements or purchase orders
        $hasRecentActivity = $product->stockMovements()->where('created_at', '>=', now()->subMonths(3))->exists() ||
                            $product->purchaseOrderItems()->whereHas('purchaseOrder', function($query) {
                                $query->where('created_at', '>=', now()->subMonths(3));
                            })->exists();

        if ($hasRecentActivity) {
            return redirect()->route('products.index')
                           ->with('error', 'Cannot delete product with recent activity. Consider marking as discontinued instead.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * Show low stock products.
     */
    public function lowStock(): View
    {
        $products = Product::whereRaw('current_stock <= minimum_stock')
                          ->where('status', 'active')
                          ->orderBy('current_stock')
                          ->paginate(15);

        return view('products.low-stock', compact('products'));
    }

    /**
     * Show inventory reports.
     */
    public function reports(): View
    {
        $reports = [
            'stock_value' => Product::selectRaw('SUM(current_stock * cost_price) as value')->value('value') ?? 0,
            'total_items' => Product::sum('current_stock'),
            'categories' => Product::selectRaw('category, COUNT(*) as count, SUM(current_stock * cost_price) as value')
                                  ->groupBy('category')
                                  ->get(),
            'low_stock_count' => Product::whereRaw('current_stock <= minimum_stock')->count()
        ];

        return view('products.reports', compact('reports'));
    }

    /**
     * Get material suggestions based on vehicle and service type (API endpoint)
     */
    public function getMaterialSuggestions(Request $request)
    {
        try {
            $vehicleId = $request->get('vehicle_id');
            $make = $request->get('make', '');
            $model = $request->get('model', '');
            $year = $request->get('year', '');
            $serviceType = $request->get('service_type', '');
            
            $query = Product::where('status', 'active');
            
            // Enhanced material suggestions based on service type
            switch ($serviceType) {
                case 'oil_change':
                    // Engine oil, oil filter, drain plug, gaskets
                    $query->where(function($q) {
                        $q->where('category', 'LIKE', '%lubricant%')
                          ->orWhere('category', 'LIKE', '%filter%')
                          ->orWhere('name', 'LIKE', '%engine oil%')
                          ->orWhere('name', 'LIKE', '%motor oil%')
                          ->orWhere('name', 'LIKE', '%oil filter%')
                          ->orWhere('name', 'LIKE', '%drain plug%')
                          ->orWhere('name', 'LIKE', '%gasket%');
                    });
                    break;
                    
                case 'brake_service':
                    // Brake pads, brake fluid, brake discs, brake lines
                    $query->where(function($q) {
                        $q->where('category', 'LIKE', '%brake%')
                          ->orWhere('name', 'LIKE', '%brake pad%')
                          ->orWhere('name', 'LIKE', '%brake fluid%')
                          ->orWhere('name', 'LIKE', '%brake disc%')
                          ->orWhere('name', 'LIKE', '%brake rotor%')
                          ->orWhere('name', 'LIKE', '%brake line%')
                          ->orWhere('name', 'LIKE', '%brake hose%');
                    });
                    break;
                    
                case 'transmission':
                    // Transmission oil, filters, gaskets
                    $query->where(function($q) {
                        $q->where('category', 'LIKE', '%transmission%')
                          ->orWhere('name', 'LIKE', '%transmission%')
                          ->orWhere('name', 'LIKE', '%ATF%')
                          ->orWhere('name', 'LIKE', '%gear oil%');
                    });
                    break;
                    
                case 'tire_service':
                    // Tires, valve stems, wheel weights, balancing
                    $query->where(function($q) {
                        $q->where('category', 'LIKE', '%tire%')
                          ->orWhere('name', 'LIKE', '%tire%')
                          ->orWhere('name', 'LIKE', '%valve%')
                          ->orWhere('name', 'LIKE', '%wheel weight%')
                          ->orWhere('name', 'LIKE', '%balance%');
                    });
                    break;
                    
                case 'electrical':
                    // Batteries, bulbs, fuses, wiring
                    $query->where(function($q) {
                        $q->where('category', 'LIKE', '%electrical%')
                          ->orWhere('category', 'LIKE', '%batteries%')
                          ->orWhere('name', 'LIKE', '%battery%')
                          ->orWhere('name', 'LIKE', '%bulb%')
                          ->orWhere('name', 'LIKE', '%fuse%')
                          ->orWhere('name', 'LIKE', '%spark plug%');
                    });
                    break;
                    
                case 'engine':
                    // Engine parts, filters, belts, hoses
                    $query->where(function($q) {
                        $q->where('category', 'LIKE', '%engine%')
                          ->orWhere('name', 'LIKE', '%engine%')
                          ->orWhere('name', 'LIKE', '%timing belt%')
                          ->orWhere('name', 'LIKE', '%serpentine belt%')
                          ->orWhere('name', 'LIKE', '%radiator%')
                          ->orWhere('name', 'LIKE', '%coolant%')
                          ->orWhere('name', 'LIKE', '%thermostat%');
                    });
                    break;
                    
                case 'regular_service':
                case 'major_service':
                    // Comprehensive service materials
                    $query->where(function($q) {
                        $q->whereIn('category', ['lubricants', 'filters', 'brake_parts', 'engine_parts', 'electrical'])
                          ->orWhere('name', 'LIKE', '%oil%')
                          ->orWhere('name', 'LIKE', '%filter%')
                          ->orWhere('name', 'LIKE', '%fluid%')
                          ->orWhere('name', 'LIKE', '%coolant%');
                    });
                    break;
                    
                case 'repair':
                    // General repair materials
                    $query->whereIn('category', ['engine_parts', 'brake_parts', 'electrical', 'suspension', 'tools']);
                    break;
                    
                default:
                    // Default suggestions for common service items
                    $query->where(function($q) {
                        $q->whereIn('category', ['lubricants', 'filters', 'brake_parts'])
                          ->orWhere('name', 'LIKE', '%oil%')
                          ->orWhere('name', 'LIKE', '%filter%');
                    });
                    break;
            }
            
            // Additional filtering by vehicle characteristics
            if ($make && $year) {
                // Add vehicle-specific logic if needed
                $currentYear = date('Y');
                $vehicleAge = $currentYear - intval($year);
                
                // For older vehicles, suggest more maintenance items
                if ($vehicleAge > 10) {
                    $query->orWhere(function($q) {
                        $q->where('name', 'LIKE', '%gasket%')
                          ->orWhere('name', 'LIKE', '%seal%')
                          ->orWhere('name', 'LIKE', '%belt%')
                          ->orWhere('name', 'LIKE', '%hose%');
                    });
                }
                
                // Brand-specific suggestions
                $japaneseCarMakes = ['toyota', 'honda', 'nissan', 'mazda', 'mitsubishi', 'suzuki'];
                if (in_array(strtolower($make), $japaneseCarMakes)) {
                    // Japanese cars often use specific oil viscosities
                    $query->orWhere('name', 'LIKE', '%0W-20%')
                          ->orWhere('name', 'LIKE', '%5W-30%');
                }
            }
            
            $materials = $query->orderByRaw('CASE 
                                    WHEN current_stock <= minimum_stock THEN 3
                                    WHEN current_stock <= minimum_stock * 2 THEN 2
                                    ELSE 1
                                END, current_stock DESC')
                              ->limit(15)
                              ->get()
                              ->map(function ($product) {
                                  return [
                                      'id' => $product->id,
                                      'name' => $product->name,
                                      'category' => $product->category,
                                      'current_stock' => $product->current_stock,
                                      'minimum_stock' => $product->minimum_stock,
                                      'unit' => $product->unit,
                                      'cost_price' => $product->cost_price,
                                      'selling_price' => $product->selling_price,
                                      'barcode' => $product->barcode,
                                      'location' => $product->location,
                                      'description' => $product->description,
                                      'is_low_stock' => $product->current_stock <= $product->minimum_stock,
                                      'stock_status' => $product->current_stock <= $product->minimum_stock ? 'low' : 
                                                       ($product->current_stock <= $product->minimum_stock * 2 ? 'medium' : 'good')
                                  ];
                              });

            // Add suggested quantities based on service type
            $materialSuggestions = $materials->map(function($material) use ($serviceType) {
                $suggestedQty = 1;
                
                // Suggest quantities based on material type and service
                if (stripos($material['name'], 'oil') !== false) {
                    if (stripos($material['unit'], 'liter') !== false || stripos($material['unit'], 'quart') !== false) {
                        $suggestedQty = in_array($serviceType, ['major_service', 'regular_service']) ? 5 : 4;
                    }
                } elseif (stripos($material['name'], 'filter') !== false) {
                    $suggestedQty = 1;
                } elseif (stripos($material['name'], 'brake pad') !== false) {
                    $suggestedQty = 2; // Usually sold in pairs
                } elseif (stripos($material['name'], 'spark plug') !== false) {
                    $suggestedQty = 4; // Most cars have 4 cylinders
                }
                
                $material['suggested_quantity'] = $suggestedQty;
                return $material;
            });

            return response()->json([
                'success' => true,
                'materials' => $materialSuggestions,
                'service_type' => $serviceType,
                'vehicle_info' => [
                    'make' => $make,
                    'model' => $model,
                    'year' => $year,
                    'age' => $year ? (date('Y') - intval($year)) : 0
                ],
                'suggestions_count' => $materialSuggestions->count(),
                'filter_applied' => $serviceType ?: 'general'
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching material suggestions: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch material suggestions',
                'materials' => []
            ]);
        }
    }

    /**
     * Scan material barcode and return product info (API endpoint)
     */
    public function scanMaterial(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
            'job_card_id' => 'nullable|integer'
        ]);

        try {
            $product = Product::where('barcode', $request->barcode)
                             ->where('status', 'active')
                             ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found with barcode: ' . $request->barcode
                ]);
            }

            if ($product->current_stock <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product is out of stock',
                    'product' => [
                        'id' => $product->id,
                        'name' => $product->name,
                        'current_stock' => $product->current_stock
                    ]
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product found',
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code,
                    'barcode' => $product->barcode,
                    'category' => $product->category,
                    'unit' => $product->unit,
                    'current_stock' => $product->current_stock,
                    'minimum_stock' => $product->minimum_stock,
                    'cost_price' => $product->cost_price,
                    'selling_price' => $product->selling_price,
                    'location' => $product->location,
                    'is_low_stock' => $product->current_stock <= $product->minimum_stock
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error scanning barcode: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error processing barcode scan'
            ]);
        }
    }
}
