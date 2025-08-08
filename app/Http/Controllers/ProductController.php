<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * Display product details.
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'branch'])
            ->active()
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return Inertia::render('e-commerce/product', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}