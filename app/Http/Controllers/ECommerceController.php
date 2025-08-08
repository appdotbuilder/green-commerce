<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\FlashSale;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ECommerceController extends Controller
{
    /**
     * Display the main e-commerce dashboard.
     */
    public function index()
    {
        $branches = Branch::open()->get();
        $categories = ProductCategory::active()->whereNull('parent_id')->with('children')->get();
        $featuredProducts = Product::active()
            ->with(['category', 'branch'])
            ->limit(8)
            ->get();
        
        $currentFlashSales = FlashSale::current()
            ->with(['products.product'])
            ->limit(3)
            ->get();

        // Check for closed branches warning
        $closedBranches = Branch::where('status', 'closed')->get();
        $branchWarning = $closedBranches->isNotEmpty() 
            ? 'Beberapa cabang sedang tutup: ' . $closedBranches->pluck('name')->join(', ')
            : null;

        return Inertia::render('e-commerce/dashboard', [
            'branches' => $branches,
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'currentFlashSales' => $currentFlashSales,
            'branchWarning' => $branchWarning,
            'stats' => [
                'totalProducts' => Product::active()->count(),
                'totalCategories' => ProductCategory::active()->count(),
                'totalBranches' => Branch::count(),
                'totalOrders' => auth()->check() ? Order::where('user_id', auth()->id())->count() : 0,
            ]
        ]);
    }




}