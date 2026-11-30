<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * List products
     * For public site: filters by active categories only.
     * When ?all=1 is passed (e.g. in Admin panel): returns all products.
     */
    public function index(Request $request)
    {
        $showAll = $request->boolean('all');
        $search = trim($request->get('search', ''));
        $categoryId = $request->get('category');

        $query = Product::query();

        if (!$showAll) {
            $activeCategorySlugs = Category::where('is_active', true)->pluck('slug')->toArray();
            $query->whereIn('category_id', $activeCategorySlugs);
        }

        if ($categoryId && $categoryId !== 'all') {
            $query->where('category_id', $categoryId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('category_id')->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }

    /**
     * Store a newly created product (Admin only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|string',
            'category_name' => 'nullable|string',
            'unit' => 'required|string',
            'price' => 'required|numeric|min:1',
            'original_price' => 'nullable|numeric',
            'discount' => 'nullable|integer',
            'icon' => 'nullable|string',
            'image' => 'nullable|string',
            'in_stock' => 'boolean',
            'is_fresh_today' => 'boolean',
            'unit_options' => 'nullable|array',
            'unit_options.*.unit' => 'nullable|string',
            'unit_options.*.price' => 'nullable|numeric',
            'unit_options.*.original_price' => 'nullable|numeric',
        ]);

        // Auto-fill category_name if missing
        if (empty($validated['category_name'])) {
            $cat = Category::where('slug', $validated['category_id'])->first();
            $validated['category_name'] = $cat ? $cat->name : ucfirst($validated['category_id']);
        }

        // If unit_options is empty, provide default from unit & price
        if (empty($validated['unit_options'])) {
            $validated['unit_options'] = [
                ['unit' => $validated['unit'], 'price' => (float)$validated['price'], 'original_price' => !empty($validated['original_price']) ? (float)$validated['original_price'] : null]
            ];
        }

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product added to catalog successfully!',
            'product' => $product
        ]);
    }

    /**
     * Update a product (Admin only)
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:150',
            'category_id' => 'sometimes|string',
            'category_name' => 'nullable|string',
            'unit' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:1',
            'original_price' => 'nullable|numeric',
            'discount' => 'nullable|integer',
            'icon' => 'nullable|string',
            'image' => 'nullable|string',
            'in_stock' => 'sometimes|boolean',
            'is_fresh_today' => 'sometimes|boolean',
            'unit_options' => 'nullable|array',
            'unit_options.*.unit' => 'nullable|string',
            'unit_options.*.price' => 'nullable|numeric',
            'unit_options.*.original_price' => 'nullable|numeric',
        ]);

        if (isset($validated['category_id']) && empty($validated['category_name'])) {
            $cat = Category::where('slug', $validated['category_id'])->first();
            $validated['category_name'] = $cat ? $cat->name : ucfirst($validated['category_id']);
        }

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!',
            'product' => $product
        ]);
    }

    /**
     * Delete a product (Admin only)
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.'
        ]);
    }
}
