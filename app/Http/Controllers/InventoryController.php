<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InventoryController extends Controller
{
    /**
     * Display inventory dashboard.
     */
    public function dashboard(): View
    {
        $totalValue = Product::selectRaw('SUM(current_stock * cost_price) as total')->value('total') ?? 0;
        $totalSellingValue = Product::selectRaw('SUM(current_stock * selling_price) as total')->value('total') ?? 0;

        $stats = [
            'total_products' => Product::count(),
            'low_stock' => Product::whereRaw('current_stock <= minimum_stock')->count(),
            'out_of_stock' => Product::where('current_stock', 0)->count(),
            'total_value' => $totalValue,
            'total_selling_value' => $totalSellingValue,
            'total_value_formatted' => $this->formatCurrency($totalValue),
            'total_selling_value_formatted' => $this->formatCurrency($totalSellingValue),
        ];

        // Recent stock movements
        $recentMovements = StockMovement::with(['product', 'creator'])
                                      ->latest()
                                      ->limit(10)
                                      ->get();

        // Low stock alerts
        $lowStockProducts = Product::whereRaw('current_stock <= minimum_stock')
                                  ->where('current_stock', '>', 0)
                                  ->orderBy('current_stock', 'asc')
                                  ->limit(10)
                                  ->get();

        // Out of stock products
        $outOfStockProducts = Product::where('current_stock', 0)
                                    ->orderBy('name')
                                    ->limit(10)
                                    ->get();

        // Top products by value
        $topValueProducts = Product::selectRaw('*, (current_stock * selling_price) as stock_value')
                                  ->orderByDesc('stock_value')
                                  ->limit(10)
                                  ->get();

        // Stock movements by month (last 6 months)
        $monthlyMovements = StockMovement::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('SUM(CASE WHEN type IN ("purchase", "adjustment") AND quantity > 0 THEN quantity ELSE 0 END) as inbound'),
            DB::raw('SUM(CASE WHEN type IN ("sale", "adjustment") AND quantity < 0 THEN ABS(quantity) ELSE 0 END) as outbound')
        )
        ->where('created_at', '>=', Carbon::now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        return view('inventory.dashboard', compact(
            'stats', 
            'recentMovements', 
            'lowStockProducts', 
            'outOfStockProducts', 
            'topValueProducts',
            'monthlyMovements'
        ));
    }

    /**
     * Display stock movements.
     */
    public function movements(Request $request): View
    {
        $query = StockMovement::with(['product', 'creator']);

        // Filters
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements = $query->latest()->paginate(20);

        $products = Product::orderBy('name')->get(['id', 'name', 'code']);
        $types = ['purchase', 'sale', 'adjustment', 'transfer', 'damage', 'return'];

        return view('inventory.movements', compact('movements', 'products', 'types'));
    }

    /**
     * Show stock adjustment form.
     */
    public function adjustments(Request $request): View
    {
        $products = Product::orderBy('name')->get(['id', 'name', 'code', 'current_stock', 'minimum_stock']);
        
        // Check if a specific product is pre-selected
        $selectedProduct = null;
        if ($request->has('product_id')) {
            $selectedProduct = Product::find($request->product_id);
        }
        
        return view('inventory.adjustments', compact('products', 'selectedProduct'));
    }

    /**
     * Process stock adjustment.
     */
    public function processAdjustment(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'adjustment_type' => 'required|in:add,subtract,set',
            'quantity' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string'
        ]);

        try {
            DB::transaction(function () use ($request) {
                $product = Product::findOrFail($request->product_id);
                $oldStock = $product->current_stock;
                
                switch ($request->adjustment_type) {
                    case 'add':
                        $newStock = $oldStock + $request->quantity;
                        $adjustmentQty = $request->quantity;
                        break;
                    case 'subtract':
                        $newStock = max(0, $oldStock - $request->quantity);
                        $adjustmentQty = -$request->quantity;
                        break;
                    case 'set':
                        $newStock = $request->quantity;
                        $adjustmentQty = $newStock - $oldStock;
                        break;
                }

                $product->update(['current_stock' => $newStock]);

                // Log stock movement
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'adjustment',
                    'quantity' => $adjustmentQty,
                    'quantity_before' => $oldStock,
                    'quantity_after' => $newStock,
                    'unit_cost' => $product->cost_price,
                    'reference_type' => 'manual_adjustment',
                    'reference_id' => null,
                    'notes' => $request->reason . ($request->notes ? ' - ' . $request->notes : ''),
                    'created_by' => Auth::id(),
                ]);
            });

            return redirect()->back()->with('success', 'Stock adjustment processed successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to process stock adjustment: ' . $e->getMessage());
        }
    }

    /**
     * Display low stock report.
     */
    public function lowStock(): View
    {
        $products = Product::whereRaw('current_stock <= minimum_stock')
                          ->orderBy('current_stock', 'asc')
                          ->get();

        return view('inventory.low-stock', compact('products'));
    }

    /**
     * Display reorder suggestions.
     */
    public function reorderSuggestions(): View
    {
        $products = Product::whereRaw('current_stock <= minimum_stock')
                          ->where('minimum_stock', '>', 0)
                          ->orderBy('current_stock', 'asc')
                          ->get()
                          ->map(function ($product) {
                              $product->suggested_quantity = max(
                                  $product->maximum_stock - $product->current_stock,
                                  $product->minimum_stock * 2
                              );
                              return $product;
                          });

        return view('inventory.reorder', compact('products'));
    }

    /**
     * Generate barcode for product.
     */
    public function generateBarcode($productId): View
    {
        $product = Product::findOrFail($productId);
        
        if (!$product->barcode) {
            $product->barcode = 'PRD' . str_pad($product->id, 6, '0', STR_PAD_LEFT);
            $product->save();
        }

        return view('inventory.barcode', compact('product'));
    }

    /**
     * Search product by barcode.
     */
    public function searchByBarcode(Request $request): JsonResponse
    {
        $barcode = $request->input('barcode');
        
        $product = Product::where('barcode', $barcode)
                         ->orWhere('code', $barcode)
                         ->first();

        if ($product) {
            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code,
                    'barcode' => $product->barcode,
                    'current_stock' => $product->current_stock,
                    'selling_price' => $product->selling_price,
                    'cost_price' => $product->cost_price
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ]);
    }

    /**
     * Search products by query (for adjustments page).
     */
    public function searchProduct(Request $request): JsonResponse
    {
        $query = $request->input('query');
        
        if (!$query || strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Search query too short',
                'products' => []
            ]);
        }

        $products = Product::where(function($q) use ($query) {
            $q->where('name', 'LIKE', '%' . $query . '%')
              ->orWhere('code', 'LIKE', '%' . $query . '%')
              ->orWhere('barcode', 'LIKE', '%' . $query . '%');
        })
        ->where('status', 'active')
        ->orderBy('name')
        ->limit(10)
        ->get(['id', 'name', 'code', 'barcode', 'current_stock', 'minimum_stock', 'selling_price', 'cost_price']);

        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }

    /**
     * Bulk update stock levels.
     */
    public function bulkUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.stock' => 'required|numeric|min:0'
        ]);

        try {
            DB::transaction(function () use ($request) {
                foreach ($request->products as $productData) {
                    $product = Product::findOrFail($productData['id']);
                    $oldStock = $product->current_stock;
                    $newStock = $productData['stock'];
                    $adjustmentQty = $newStock - $oldStock;

                    if ($adjustmentQty != 0) {
                        $product->update(['current_stock' => $newStock]);

                        // Log stock movement
                        StockMovement::create([
                            'product_id' => $product->id,
                            'type' => 'adjustment',
                            'quantity' => $adjustmentQty,
                            'quantity_before' => $oldStock,
                            'quantity_after' => $newStock,
                            'unit_cost' => $product->cost_price,
                            'reference_type' => 'bulk_update',
                            'reference_id' => null,
                            'notes' => 'Bulk stock update',
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            });

            return redirect()->back()->with('success', 'Bulk stock update completed successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update stocks: ' . $e->getMessage());
        }
    }

    /**
     * Export inventory data.
     */
    public function export(Request $request)
    {
        $type = $request->input('type', 'current_stock');
        
        switch ($type) {
            case 'current_stock':
                return $this->exportCurrentStock();
            case 'movements':
                return $this->exportMovements($request);
            case 'low_stock':
                return $this->exportLowStock();
            default:
                return redirect()->back()->with('error', 'Invalid export type');
        }
    }

    private function exportCurrentStock()
    {
        $products = Product::all();
        
        $csvContent = "Product Code,Product Name,Category,Current Stock,Minimum Stock,Maximum Stock,Cost Price,Selling Price,Stock Value\n";
        
        foreach ($products as $product) {
            $stockValue = $product->current_stock * $product->selling_price;
            $csvContent .= sprintf(
                "%s,%s,%s,%d,%d,%d,%.2f,%.2f,%.2f\n",
                $product->code,
                $product->name,
                $product->category,
                $product->current_stock,
                $product->minimum_stock,
                $product->maximum_stock,
                $product->cost_price,
                $product->selling_price,
                $stockValue
            );
        }

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="inventory_' . date('Y-m-d') . '.csv"');
    }

    private function exportMovements(Request $request)
    {
        $query = StockMovement::with(['product']);
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements = $query->latest()->get();
        
        $csvContent = "Date,Product Code,Product Name,Type,Quantity,Quantity Before,Quantity After,Unit Cost,Notes\n";
        
        foreach ($movements as $movement) {
            $csvContent .= sprintf(
                "%s,%s,%s,%s,%d,%d,%d,%.2f,%s\n",
                $movement->created_at->format('Y-m-d H:i:s'),
                $movement->product->code,
                $movement->product->name,
                $movement->type,
                $movement->quantity,
                $movement->quantity_before,
                $movement->quantity_after,
                $movement->unit_cost,
                $movement->notes ?? ''
            );
        }

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="stock_movements_' . date('Y-m-d') . '.csv"');
    }

    private function exportLowStock()
    {
        $products = Product::whereRaw('current_stock <= minimum_stock')->get();
        
        $csvContent = "Product Code,Product Name,Category,Current Stock,Minimum Stock,Shortage\n";
        
        foreach ($products as $product) {
            $shortage = $product->minimum_stock - $product->current_stock;
            $csvContent .= sprintf(
                "%s,%s,%s,%d,%d,%d\n",
                $product->code,
                $product->name,
                $product->category,
                $product->current_stock,
                $product->minimum_stock,
                max(0, $shortage)
            );
        }

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="low_stock_' . date('Y-m-d') . '.csv"');
    }

    /**
     * Format currency values for display
     */
    private function formatCurrency($value)
    {
        if ($value >= 1000000000) {
            return number_format($value / 1000000000, 1) . 'B';
        } elseif ($value >= 1000000) {
            return number_format($value / 1000000, 1) . 'M';
        } elseif ($value >= 1000) {
            return number_format($value / 1000, 0) . 'K';
        } else {
            return number_format($value, 0);
        }
    }
}