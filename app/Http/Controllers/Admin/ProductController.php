<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['category', 'branch'])
            ->latest()
            ->paginate(15);

        return Inertia::render('admin/products/index', [
            'products' => $products,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ProductCategory::active()->get();
        $branches = Branch::all();

        return Inertia::render('admin/products/create', [
            'categories' => $categories,
            'branches' => $branches,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'category_id' => 'required|exists:product_categories,id',
            'branch_id' => 'required|exists:branches,id',
            'barcode' => 'required|string|unique:products,barcode',
            'internal_code' => 'required|string|unique:products,internal_code',
            'sku' => 'required|string|unique:products,sku',
            'size_code' => 'nullable|string|max:50',
            'uom_code' => 'required|string|max:50',
            'quantity_code' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'status' => 'required|in:Y,N',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'track_stock' => 'boolean',
        ]);

        // Generate slug
        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(6);

        // Calculate discount percentage
        if ($validated['discount_price']) {
            $validated['discount_percentage'] = round((($validated['price'] - $validated['discount_price']) / $validated['price']) * 100, 2);
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'branch', 'orderItems.order']);

        return Inertia::render('admin/products/show', [
            'product' => $product,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = ProductCategory::active()->get();
        $branches = Branch::all();

        return Inertia::render('admin/products/edit', [
            'product' => $product->load(['category', 'branch']),
            'categories' => $categories,
            'branches' => $branches,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'category_id' => 'required|exists:product_categories,id',
            'branch_id' => 'required|exists:branches,id',
            'barcode' => 'required|string|unique:products,barcode,' . $product->id,
            'internal_code' => 'required|string|unique:products,internal_code,' . $product->id,
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'size_code' => 'nullable|string|max:50',
            'uom_code' => 'required|string|max:50',
            'quantity_code' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'status' => 'required|in:Y,N',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'track_stock' => 'boolean',
        ]);

        // Update slug if name changed
        if ($validated['name'] !== $product->name) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(6);
        }

        // Calculate discount percentage
        if ($validated['discount_price']) {
            $validated['discount_percentage'] = round((($validated['price'] - $validated['discount_price']) / $validated['price']) * 100, 2);
        } else {
            $validated['discount_percentage'] = 0;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}