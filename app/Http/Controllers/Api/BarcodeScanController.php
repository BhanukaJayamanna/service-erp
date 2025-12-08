<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BarcodeScan;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BarcodeScanController extends Controller
{
    /**
     * Process a barcode scan.
     */
    public function processBarcode(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'barcode' => 'required|string|max:255',
            'context' => 'nullable|string|in:job_card,inventory,purchase_order',
            'context_id' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid scan data',
                'errors' => $validator->errors()
            ], 422);
        }

        $barcode = trim($request->barcode);
        $context = $request->context;
        $contextId = $request->context_id;

        // Validate barcode format
        if (!BarcodeScan::validateBarcodeFormat($barcode)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid barcode format'
            ], 400);
        }

        // Process the scan
        $result = BarcodeScan::processScan($barcode, Auth::user(), $context);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => [
                    'item' => $result['item'],
                    'type' => $result['type'],
                    'scan_id' => $result['scan']->id,
                    'timestamp' => $result['scan']->created_at
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message']
        ], 404);
    }

    /**
     * Get scan history for current user.
     */
    public function getHistory(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 20);
        $days = $request->get('days', 30);

        $scans = BarcodeScan::with(['user', 'scannedItem'])
            ->where('user_id', Auth::id())
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json($scans);
    }

    /**
     * Get scan statistics.
     */
    public function getScanStats(Request $request): JsonResponse
    {
        $days = $request->get('days', 30);
        $stats = BarcodeScan::getScanStats(Auth::user(), $days);

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Search products for barcode scanning.
     */
    public function searchProducts(Request $request): JsonResponse
    {
        $search = $request->get('search', '');
        
        $products = Product::query()
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('barcode', 'like', "%{$search}%");
            })
            ->where('status', 'active')
            ->select(['id', 'name', 'code', 'barcode', 'selling_price', 'current_stock'])
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Generate barcode for product.
     */
    public function generateBarcode(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $product = Product::findOrFail($request->product_id);
        $barcode = $product->generateBarcode();

        return response()->json([
            'success' => true,
            'message' => 'Barcode generated successfully',
            'data' => [
                'product_id' => $product->id,
                'barcode' => $barcode,
                'qr_code' => $product->generateQRCode()
            ]
        ]);
    }

    /**
     * Bulk scan processing for inventory operations.
     */
    public function processBulk(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'scans' => 'required|array|max:50',
            'scans.*.barcode' => 'required|string',
            'scans.*.quantity' => 'nullable|integer|min:1',
            'context' => 'nullable|string',
            'context_id' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $results = [];
        $successCount = 0;
        $failureCount = 0;

        foreach ($request->scans as $scanData) {
            $result = BarcodeScan::processScan(
                $scanData['barcode'],
                Auth::user(),
                $request->context
            );

            $results[] = [
                'barcode' => $scanData['barcode'],
                'quantity' => $scanData['quantity'] ?? 1,
                'success' => $result['success'],
                'item' => $result['item'],
                'message' => $result['message']
            ];

            if ($result['success']) {
                $successCount++;
            } else {
                $failureCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Processed {$successCount} successful scans, {$failureCount} failures",
            'data' => [
                'results' => $results,
                'summary' => [
                    'total' => count($request->scans),
                    'successful' => $successCount,
                    'failed' => $failureCount
                ]
            ]
        ]);
    }
}