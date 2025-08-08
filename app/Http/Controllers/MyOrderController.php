<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Inertia\Inertia;

class MyOrderController extends Controller
{
    /**
     * Display user orders.
     */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $orders = Order::where('user_id', auth()->id())
            ->with(['items.product', 'branch'])
            ->latest()
            ->paginate(10);

        return Inertia::render('e-commerce/orders', [
            'orders' => $orders,
        ]);
    }
}