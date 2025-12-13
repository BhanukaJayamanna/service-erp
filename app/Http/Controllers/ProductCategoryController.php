<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categories = ProductCategory::withCount('products')
                                   ->ordered()
                                   ->paginate(15);

        // Category statistics
        $stats = [
            'total_categories' => ProductCategory::count(),
            'active_categories' => ProductCategory::active()->count(),
            'total_products' => Product::count(),
            'uncategorized_products' => Product::whereNull('category_id')->count(),
        ];

        return view('product-categories.index', compact('categories', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('product-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name',
            'code' => 'nullable|string|max:10|unique:product_categories,code',
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[a-fA-F0-9]{6}$/',
            'icon' => 'nullable|string|max:50',
            'default_markup_percentage' => 'nullable|numeric|min:0|max:999.99',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Generate code if not provided
        if (empty($validated['code'])) {
            $validated['code'] = $this->generateCategoryCode($validated['name']);
        }

        $category = ProductCategory::create($validated);

        return redirect()->route('product-categories.index')
                        ->with('success', "Product category '{$category->name}' created successfully!");
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductCategory $productCategory): View
    {
        $productCategory->loadCount('products');
        
        $products = $productCategory->products()
                                  ->with('supplier')
                                  ->paginate(20);

        $categoryStats = [
            'total_products' => $productCategory->products_count,
            'total_value' => $productCategory->total_value,
            'avg_markup' => $productCategory->products()
                                          ->selectRaw('AVG(((selling_price - cost_price) / cost_price) * 100)')
                                          ->value('AVG(((selling_price - cost_price) / cost_price) * 100)') ?? 0,
            'low_stock_count' => $productCategory->products()
                                               ->whereRaw('current_stock <= minimum_stock')
                                               ->count(),
        ];

        return view('product-categories.show', compact('productCategory', 'products', 'categoryStats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductCategory $productCategory): View
    {
        return view('product-categories.edit', compact('productCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductCategory $productCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name,' . $productCategory->id,
            'code' => 'required|string|max:10|unique:product_categories,code,' . $productCategory->id,
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[a-fA-F0-9]{6}$/',
            'icon' => 'nullable|string|max:50',
            'default_markup_percentage' => 'nullable|numeric|min:0|max:999.99',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $productCategory->update($validated);

        return redirect()->route('product-categories.index')
                        ->with('success', "Product category '{$productCategory->name}' updated successfully!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        $productsCount = $productCategory->products()->count();
        
        if ($productsCount > 0) {
            return redirect()->route('product-categories.index')
                           ->with('error', "Cannot delete category '{$productCategory->name}' as it has {$productsCount} products assigned.");
        }

        $categoryName = $productCategory->name;
        $productCategory->delete();

        return redirect()->route('product-categories.index')
                        ->with('success', "Product category '{$categoryName}' deleted successfully!");
    }

    /**
     * Generate unique category code
     */
    private function generateCategoryCode(string $name): string
    {
        $baseCode = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 3));
        $counter = 1;
        
        do {
            $code = $baseCode . str_pad($counter, 3, '0', STR_PAD_LEFT);
            $exists = ProductCategory::where('code', $code)->exists();
            $counter++;
        } while ($exists);
        
        return $code;
    }

    /**
     * Migrate existing products to categories
     */
    public function migrateCategories(): RedirectResponse
    {
        $existingCategories = Product::distinct()->pluck('category')->filter();
        $migratedCount = 0;

        foreach ($existingCategories as $categoryName) {
            // Create or get category
            $category = ProductCategory::firstOrCreate(
                ['name' => $categoryName],
                [
                    'code' => $this->generateCategoryCode($categoryName),
                    'description' => "Auto-migrated category: {$categoryName}",
                    'color' => $this->getRandomColor(),
                    'is_active' => true,
                ]
            );

            // Update products
            $updated = Product::where('category', $categoryName)
                            ->whereNull('category_id')
                            ->update(['category_id' => $category->id]);
            
            $migratedCount += $updated;
        }

        return redirect()->route('product-categories.index')
                        ->with('success', "Successfully migrated {$migratedCount} products to categories!");
    }

    /**
     * Get random color for category
     */
    private function getRandomColor(): string
    {
        $colors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#06B6D4', '#F97316', '#84CC16'];
        return $colors[array_rand($colors)];
    }
}
