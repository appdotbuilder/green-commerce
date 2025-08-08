<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use Inertia\Inertia;

class FlashSaleController extends Controller
{
    /**
     * Display flash sales.
     */
    public function index()
    {
        $activeFlashSales = FlashSale::current()
            ->with(['products.product.category'])
            ->get();

        return Inertia::render('e-commerce/flash-sales', [
            'flashSales' => $activeFlashSales,
        ]);
    }
}