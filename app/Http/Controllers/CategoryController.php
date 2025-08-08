<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    /**
     * Display products by category.
     */
    public function show(Request $request, $slug)
    {
        $category = ProductCategory::where('slug', $slug)->with('children')->firstOrFail();
        
        $query = Product::active()
            ->with(['category', 'branch'])
            ->where('category_id', $category->id);

        // Include products from subcategories
        if ($category->children->isNotEmpty()) {
            $childIds = $category->children->pluck('id')->toArray();
            $query->orWhereIn('category_id', $childIds);
        }

        $products = $query->paginate(12);

        return Inertia::render('e-commerce/category', [
            'category' => $category,
            'products' => $products,
        ]);
    }
}