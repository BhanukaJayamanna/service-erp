<?php

namespace App\Http\Controllers;

use App\Models\PosSale;
use App\Models\PosSaleItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\PosCashDrawer;
use App\Models\PosShift;
use App\Models\PosDiscount;
use App\Services\BarcodeService;
use App\Services\PosService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PosController extends Controller
{
    protected $posService;

    public function __construct(PosService $posService)
    {
        $this->posService = $posService;
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!in_array(Auth::user()->user_type, ['cashier', 'supervisor', 'manager', 'admin'])) {
                abort(403, 'Unauthorized');
            }
            return $next($request);
        });
    }

    /**
     * Display the POS interface.
     */
    public function index()
    {
        $cashier = Auth::user();
        
        // Check if cashier has an active shift
        $activeShift = PosShift::where('cashier_id', $cashier->id)
            ->where('status', 'active')
            ->with('cashDrawer')
            ->first();

        if (!$activeShift) {
            return redirect()->route('pos.shift.start');
        }

        // Get popular products
        $popularProducts = Product::select([
                'products.id',
                'products.name',
                'products.barcode',
                'products.selling_price',
                'products.current_stock'
            ])
            ->leftJoin('pos_sale_items', 'products.id', '=', 'pos_sale_items.product_id')
            ->selectRaw('COALESCE(SUM(pos_sale_items.quantity), 0) as total_sold')
            ->where('products.current_stock', '>', 0)
            ->groupBy([
                'products.id',
                'products.name',
                'products.barcode',
                'products.selling_price',
                'products.current_stock'
            ])
            ->orderBy('total_sold', 'desc')
            ->orderBy('products.name', 'asc')
            ->limit(20)
            ->get();

        // If no products found with sales, get all available products
        if ($popularProducts->isEmpty()) {
            $popularProducts = Product::select([
                    'products.id',
                    'products.name',
                    'products.barcode',
                    'products.selling_price',
                    'products.current_stock'
                ])
                ->where('products.current_stock', '>', 0)
                ->orderBy('products.name', 'asc')
                ->limit(20)
                ->get();
        }

        // Get recent sales
        $recentSales = PosSale::where('cashier_id', $cashier->id)
            ->today()
            ->with(['customer', 'items'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get active discounts
        $discounts = PosDiscount::valid()->get();

        return view('pos.index', compact('activeShift', 'popularProducts', 'recentSales', 'discounts'));
    }

    /**
     * Search for products.
     */
    public function searchProducts(Request $request)
    {
        $query = $request->get('q', '');
        $limit = $request->get('limit', 10);

        $products = Product::where(function ($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%")
              ->orWhere('code', 'LIKE', "%{$query}%")
              ->orWhere('barcode', 'LIKE', "%{$query}%");
        })
        ->where('current_stock', '>', 0)
        ->limit($limit)
        ->get(['id', 'name', 'code', 'barcode', 'selling_price', 'current_stock']);

        return response()->json($products);
    }

    /**
     * Get product by barcode.
     */
    public function getProductByBarcode(Request $request)
    {
        $barcode = $request->get('barcode');
        
        $product = Product::where('barcode', $barcode)
            ->where('current_stock', '>', 0)
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    /**
     * Create a new sale.
     */
    public function createSale(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => ['required', Rule::in(['cash', 'card', 'mobile_money', 'bank_transfer', 'mixed'])],
            'paid_amount' => 'required|numeric|min:0',
            'payment_details' => 'nullable|array',
            'discount_code' => 'nullable|string',
            'notes' => 'nullable|string|max:1000'
        ]);

        try {
            DB::beginTransaction();

            $sale = $this->posService->createSale(
                $request->all(),
                Auth::id()
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'sale' => $sale->load(['items', 'customer']),
                'message' => 'Sale completed successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Hold a sale for later.
     */
    public function holdSale(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'customer_id' => 'nullable|exists:customers,id',
            'notes' => 'nullable|string|max:1000'
        ]);

        try {
            DB::beginTransaction();

            $sale = $this->posService->holdSale(
                $request->all(),
                Auth::id()
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'sale' => $sale,
                'message' => 'Sale held successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get held sales.
     */
    public function getHeldSales()
    {
        $heldSales = PosSale::where('cashier_id', Auth::id())
            ->where('status', 'pending')
            ->with(['items.product', 'customer'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($heldSales);
    }

    /**
     * Resume a held sale.
     */
    public function resumeHeldSale(PosSale $sale)
    {
        if ($sale->cashier_id !== Auth::id() || $sale->status !== 'pending') {
            return response()->json(['error' => 'Invalid sale'], 404);
        }

        return response()->json([
            'sale' => $sale->load(['items.product', 'customer'])
        ]);
    }

    /**
     * Delete a held sale.
     */
    public function deleteHeldSale(PosSale $sale)
    {
        if ($sale->cashier_id !== Auth::id() || $sale->status !== 'pending') {
            return response()->json(['error' => 'Invalid sale'], 404);
        }

        $sale->delete();

        return response()->json([
            'success' => true,
            'message' => 'Held sale deleted successfully'
        ]);
    }

    /**
     * Process a refund.
     */
    public function refund(Request $request, PosSale $sale)
    {
        $request->validate([
            'items' => 'required|array',
            'reason' => 'required|string|max:500'
        ]);

        if (!$sale->canBeRefunded()) {
            return response()->json([
                'success' => false,
                'message' => 'This sale cannot be refunded'
            ], 400);
        }

        try {
            DB::beginTransaction();

            $refund = $this->posService->processRefund(
                $sale,
                $request->items,
                $request->reason,
                Auth::id()
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'refund' => $refund,
                'message' => 'Refund processed successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Apply discount to sale.
     */
    public function applyDiscount(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'total_amount' => 'required|numeric'
        ]);

        $discount = PosDiscount::where('code', $request->code)
            ->valid()
            ->first();

        if (!$discount) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired discount code'
            ], 404);
        }

        $discountAmount = $discount->calculateDiscount($request->total_amount);

        return response()->json([
            'success' => true,
            'discount' => [
                'id' => $discount->id,
                'name' => $discount->name,
                'code' => $discount->code,
                'type' => $discount->type,
                'value' => $discount->value,
                'amount' => $discountAmount,
                'requires_approval' => $discount->requires_manager_approval
            ]
        ]);
    }

    /**
     * Get sale receipt data.
     */
    public function getReceipt(PosSale $sale)
    {
        if ($sale->cashier_id !== Auth::id() && !in_array(Auth::user()->user_type, ['manager', 'admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $receiptData = $this->posService->generateReceiptData($sale);

        return response()->json($receiptData);
    }

    /**
     * Print receipt.
     */
    public function printReceipt(PosSale $sale)
    {
        if ($sale->cashier_id !== Auth::id() && !in_array(Auth::user()->user_type, ['manager', 'admin'])) {
            abort(403);
        }

        $receiptData = $this->posService->generateReceiptData($sale);

        return view('pos.receipt', compact('receiptData'));
    }

    /**
     * Get daily sales summary.
     */
    public function getDailySummary()
    {
        $summary = $this->posService->getDailySummary(Auth::id());

        return response()->json($summary);
    }

    /**
     * Get last sale for receipt printing.
     */
    public function getLastReceipt()
    {
        $lastSale = PosSale::where('cashier_id', Auth::id())
            ->where('status', 'completed')
            ->where('is_refund', false)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$lastSale) {
            return response()->json(['success' => false, 'message' => 'No sales found']);
        }

        return response()->json([
            'success' => true,
            'sale' => $lastSale->load(['items', 'customer', 'cashier'])
        ]);
    }
}