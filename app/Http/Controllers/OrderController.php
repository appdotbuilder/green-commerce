<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Display a listing of orders for store employees.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'branch', 'items.product'])
            ->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by branch for store employees
        if (auth()->user()->isStoreEmployee()) {
            // In a real app, you'd associate employees with specific branches
            // For now, show all orders
        }

        $orders = $query->paginate(15);

        return Inertia::render('orders/index', [
            'orders' => $orders,
            'filters' => $request->only(['status']),
        ]);
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load(['user', 'branch', 'items.product.category', 'picker']);

        return Inertia::render('orders/show', [
            'order' => $order,
        ]);
    }

    /**
     * Update the specified order.
     */
    public function update(Request $request, Order $order)
    {
        $action = $request->input('action');

        switch ($action) {
            case 'start_picking':
                if ($order->status !== 'confirmed') {
                    return back()->with('error', 'Order harus dalam status confirmed untuk memulai picking.');
                }

                $order->update([
                    'status' => 'picking',
                    'picking_started_at' => now(),
                    'picked_by' => auth()->id(),
                ]);

                return back()->with('success', 'Picking process dimulai.');

            case 'complete':
                if ($order->status !== 'ready') {
                    return back()->with('error', 'Order harus dalam status ready untuk diselesaikan.');
                }

                $order->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

                return back()->with('success', 'Order berhasil diselesaikan.');

            case 'pick_item':
                $validated = $request->validate([
                    'barcode' => 'required|string',
                    'order_item_id' => 'required|exists:order_items,id',
                ]);

                $orderItem = OrderItem::findOrFail($validated['order_item_id']);

                // Verify barcode matches product
                if ($orderItem->product->barcode !== $validated['barcode']) {
                    return back()->with('error', 'Barcode tidak cocok dengan produk yang dipilih.');
                }

                $orderItem->update([
                    'picked' => true,
                    'picked_at' => now(),
                ]);

                // Check if all items are picked
                $allItemsPicked = $order->items()->where('picked', false)->count() === 0;

                if ($allItemsPicked) {
                    $order->update([
                        'status' => 'ready',
                        'ready_at' => now(),
                    ]);
                }

                return back()->with('success', 'Item berhasil dipick.');

            default:
                return back()->with('error', 'Action tidak valid.');
        }
    }

    /**
     * Show order scanner form.
     */
    public function edit(Order $order)
    {
        if ($order->status !== 'picking') {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Order harus dalam status picking untuk menggunakan scanner.');
        }

        $order->load(['items.product']);

        return Inertia::render('orders/scanner', [
            'order' => $order,
        ]);
    }
}