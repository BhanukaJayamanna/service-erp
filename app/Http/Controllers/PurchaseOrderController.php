<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PurchaseOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = PurchaseOrder::with(['supplier', 'items.product']);

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('po_number', 'like', "%{$search}%")
                  ->orWhereHas('supplier', function($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('items.product', function($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Apply supplier filter
        if ($request->filled('supplier')) {
            $query->where('supplier_id', $request->supplier);
        }

        // Apply date filter
        if ($request->filled('date_from')) {
            $query->whereDate('order_date', '>=', $request->date_from);
        }

        $purchaseOrders = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get suppliers for filter dropdown
        $suppliers = Supplier::active()->get();

        // Calculate statistics
        $monthStart = Carbon::now()->startOfMonth();
        $monthlyTotal = PurchaseOrder::where('created_at', '>=', $monthStart)
                                   ->sum('total_amount');
        
        $pendingCount = PurchaseOrder::where('status', 'pending')->count();
        $monthlyOrdersCount = PurchaseOrder::where('created_at', '>=', $monthStart)->count();
        $overdueCount = PurchaseOrder::where('expected_date', '<', now())
                                   ->whereNotIn('status', ['completed', 'cancelled'])
                                   ->count();
        $totalValue = PurchaseOrder::whereIn('status', ['pending', 'approved', 'ordered'])
                                 ->sum('total_amount');

        return view('purchase-orders.index', compact(
            'purchaseOrders',
            'suppliers',
            'monthlyTotal',
            'pendingCount',
            'monthlyOrdersCount',
            'overdueCount',
            'totalValue'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $suppliers = Supplier::active()->get();
        $products = Product::where('status', 'active')->get();
        
        return view('purchase-orders.create', compact('suppliers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            Log::info('Purchase Order Creation Request Data: ' . json_encode($request->all()));
            
            $request->validate([
                'supplier_id' => 'required|exists:suppliers,id',
                'order_date' => 'required|date',
                'expected_date' => 'nullable|date|after_or_equal:order_date',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
            ]);

            $purchaseOrder = PurchaseOrder::create([
                'po_number' => PurchaseOrder::generatePoNumber(),
                'supplier_id' => $request->supplier_id,
                'order_date' => $request->order_date,
                'expected_date' => $request->expected_date,
                'status' => 'pending',
                'notes' => $request->notes,
                'created_by' => Auth::id(),
                'subtotal' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
            ]);

            // Add items and calculate totals
            $subtotal = 0;
            foreach ($request->items as $item) {
                $total = $item['quantity'] * $item['unit_price'];
                $subtotal += $total;
                
                $purchaseOrder->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity_ordered' => $item['quantity'],
                    'quantity_received' => 0,
                    'unit_cost' => $item['unit_price'],
                    'total_cost' => $total,
                ]);
            }

            // Calculate taxes and update totals
            $taxAmount = $subtotal * 0.15; // Assuming 15% tax
            $discountAmount = $request->discount_amount ?? 0;
            $totalAmount = $subtotal + $taxAmount - $discountAmount;

            $purchaseOrder->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
            ]);

            // Handle JSON responses for AJAX requests
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Purchase order created successfully.',
                    'data' => $purchaseOrder->load(['supplier', 'items.product'])
                ]);
            }

            return redirect()->route('purchase-orders.show', $purchaseOrder)
                            ->with('success', 'Purchase order created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Purchase Order Validation Error: ' . json_encode($e->errors()));
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Purchase Order Creation Error: ' . $e->getMessage());
            Log::error('Request Data: ' . json_encode($request->all()));
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create purchase order: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Failed to create purchase order: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseOrder $purchaseOrder): View
    {
        $purchaseOrder->load(['supplier', 'items.product', 'creator']);
        return view('purchase-orders.show', compact('purchaseOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        if (!in_array($purchaseOrder->status, ['pending'])) {
            return redirect()->route('purchase-orders.show', $purchaseOrder)
                           ->with('error', 'Purchase order cannot be edited in current status.');
        }

        $suppliers = Supplier::active()->get();
        $products = Product::where('status', 'active')->get();
        $purchaseOrder->load(['items.product']);
        
        return view('purchase-orders.edit', compact('purchaseOrder', 'suppliers', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        if (!in_array($purchaseOrder->status, ['pending'])) {
            return redirect()->route('purchase-orders.show', $purchaseOrder)
                           ->with('error', 'Purchase order cannot be updated in current status.');
        }

        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'order_date' => 'required|date',
            'expected_date' => 'nullable|date|after_or_equal:order_date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Update purchase order
        $purchaseOrder->update([
            'supplier_id' => $request->supplier_id,
            'order_date' => $request->order_date,
            'expected_date' => $request->expected_date,
            'notes' => $request->notes,
        ]);

        // Remove existing items and add new ones
        $purchaseOrder->items()->delete();
        
        $subtotal = 0;
        foreach ($request->items as $item) {
            $total = $item['quantity'] * $item['unit_price'];
            $subtotal += $total;
            
            $purchaseOrder->items()->create([
                'product_id' => $item['product_id'],
                'quantity_ordered' => $item['quantity'],
                'quantity_received' => 0,
                'unit_cost' => $item['unit_price'],
                'total_cost' => $total,
            ]);
        }

        // Recalculate totals
        $taxAmount = $subtotal * 0.15;
        $discountAmount = $request->discount_amount ?? 0;
        $totalAmount = $subtotal + $taxAmount - $discountAmount;

        $purchaseOrder->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
        ]);

        return redirect()->route('purchase-orders.show', $purchaseOrder)
                        ->with('success', 'Purchase order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        if (!in_array($purchaseOrder->status, ['pending', 'cancelled'])) {
            return redirect()->route('purchase-orders.index')
                           ->with('error', 'Purchase order cannot be deleted in current status.');
        }

        $purchaseOrder->items()->delete();
        $purchaseOrder->delete();

        return redirect()->route('purchase-orders.index')
                        ->with('success', 'Purchase order deleted successfully.');
    }

    /**
     * Receive items for a purchase order.
     */
    public function receive(Request $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:purchase_order_items,id',
            'items.*.quantity_received' => 'required|numeric|min:0',
        ]);

        foreach ($request->items as $itemData) {
            $item = $purchaseOrder->items()->findOrFail($itemData['id']);
            $quantityReceived = $itemData['quantity_received'];

            // Update item received quantity
            $newTotalReceived = $item->quantity_received + $quantityReceived;
            $item->update(['quantity_received' => $newTotalReceived]);

            // Update product stock
            if ($quantityReceived > 0) {
                $product = $item->product;
                $product->updateStock(
                    $quantityReceived,
                    'purchase',
                    'purchase_order',
                    $purchaseOrder->id
                );
            }
        }

        // Update purchase order status based on received quantities
        $allItemsReceived = $purchaseOrder->items()->get()->every(function ($item) {
            return $item->quantity_received >= $item->quantity_ordered;
        });

        if ($allItemsReceived) {
            $purchaseOrder->update([
                'status' => 'completed',
                'received_date' => now()
            ]);
        } else {
            $purchaseOrder->update(['status' => 'partial_received']);
        }

        return redirect()->route('purchase-orders.show', $purchaseOrder)
                        ->with('success', 'Items received successfully.');
    }

    /**
     * Download purchase order as PDF.
     */
    public function downloadPdf(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'items.product', 'creator']);
        
        // For now, return a simple response since PDF generation requires additional setup
        // In a production environment, you would use a library like DomPDF or wkhtmltopdf
        return response()->json([
            'message' => 'PDF download functionality needs to be implemented with a PDF library like DomPDF',
            'purchase_order' => $purchaseOrder
        ]);
    }

    /**
     * Duplicate a purchase order.
     */
    public function duplicate(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        try {
            // Create new purchase order based on existing one
            $newPurchaseOrder = PurchaseOrder::create([
                'po_number' => PurchaseOrder::generatePoNumber(),
                'supplier_id' => $purchaseOrder->supplier_id,
                'order_date' => now()->toDateString(),
                'expected_date' => now()->addDays(7)->toDateString(),
                'status' => 'pending',
                'notes' => 'Duplicate of PO: ' . $purchaseOrder->po_number . ($purchaseOrder->notes ? ' | ' . $purchaseOrder->notes : ''),
                'created_by' => Auth::id(),
                'subtotal' => $purchaseOrder->subtotal,
                'tax_amount' => $purchaseOrder->tax_amount,
                'discount_amount' => $purchaseOrder->discount_amount,
                'total_amount' => $purchaseOrder->total_amount,
            ]);

            // Duplicate all items
            foreach ($purchaseOrder->items as $item) {
                $newPurchaseOrder->items()->create([
                    'product_id' => $item->product_id,
                    'quantity_ordered' => $item->quantity_ordered,
                    'quantity_received' => 0,
                    'unit_cost' => $item->unit_cost,
                    'total_cost' => $item->total_cost,
                ]);
            }

            return redirect()->route('purchase-orders.edit', $newPurchaseOrder)
                            ->with('success', 'Purchase order duplicated successfully.');
        } catch (\Exception $e) {
            Log::error('Purchase Order Duplication Error: ' . $e->getMessage());
            return redirect()->back()
                            ->with('error', 'Failed to duplicate purchase order: ' . $e->getMessage());
        }
    }
}
