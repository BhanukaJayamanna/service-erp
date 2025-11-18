<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $suppliers = Supplier::with(['purchaseOrders' => function($query) {
            $query->latest()->limit(3);
        }])->paginate(15);

        // Calculate statistics
        $stats = [
            'total_suppliers' => Supplier::count(),
            'active_suppliers' => Supplier::where('status', 'active')->count(),
            'pending_orders' => PurchaseOrder::whereIn('status', ['pending', 'ordered'])->count(),
            'total_outstanding' => PurchaseOrder::whereIn('status', ['pending', 'ordered', 'partial_received'])
                                              ->sum('total_amount')
        ];

        return view('suppliers.index', compact('suppliers', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:suppliers',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'tax_number' => 'nullable|string|max:50|unique:suppliers',
            'credit_limit' => 'nullable|numeric|min:0',
            'payment_terms' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive,blacklisted'
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier): View
    {
        $supplier->load([
            'purchaseOrders' => function($query) {
                $query->latest()->limit(20);
            },
            'products'
        ]);

        // Calculate supplier performance metrics
        $metrics = [
            'total_orders' => $supplier->purchaseOrders()->count(),
            'completed_orders' => $supplier->purchaseOrders()->where('status', 'received')->count(),
            'total_spent' => $supplier->purchaseOrders()->where('status', 'received')->sum('total_amount'),
            'average_order_value' => $supplier->purchaseOrders()->avg('total_amount'),
            'on_time_delivery' => 85, // This would be calculated based on delivery dates
            'quality_rating' => 4.2 // This would be based on quality assessments
        ];

        return view('suppliers.show', compact('supplier', 'metrics'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:suppliers,email,' . $supplier->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'tax_number' => 'nullable|string|max:50|unique:suppliers,tax_number,' . $supplier->id,
            'credit_limit' => 'nullable|numeric|min:0',
            'payment_terms' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive,blacklisted'
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        // Check if supplier has any purchase orders
        if ($supplier->purchaseOrders()->exists()) {
            return redirect()->route('suppliers.index')
                           ->with('error', 'Cannot delete supplier with existing purchase orders. Consider marking as inactive instead.');
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
