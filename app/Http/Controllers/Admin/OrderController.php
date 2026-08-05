<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusUpdate;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'shippingMethod']);
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }
        $orders = $query->latest()->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'statusUpdates', 'shippingMethod', 'returnRequests.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|string',
            'note'         => 'nullable|string|max:500',
        ]);

        $order->update([
            'order_status'     => $request->order_status,
            'order_status_ext' => $request->order_status,
        ]);

        // Log status change
        OrderStatusUpdate::create([
            'order_id'   => $order->id,
            'status'     => $request->order_status,
            'note'       => $request->note,
            'created_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Status updated.', 'order_status' => $order->order_status]);
        }
        return back()->with('success', 'Order status updated.');
    }

    public function updateTracking(Request $request, Order $order)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:100',
            'delivery_status' => 'required|in:pending,processing,shipped,delivered',
        ]);

        $order->update($request->only('tracking_number', 'delivery_status'));

        return back()->with('success', 'Tracking info updated.');
    }

    /**
     * Manually mark an order as paid (admin override for edge cases).
     */
    public function markAsPaid(Order $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'order_status'   => $order->order_status === 'pending' ? 'processing' : $order->order_status,
        ]);

        OrderStatusUpdate::create([
            'order_id'   => $order->id,
            'status'     => 'confirmed',
            'note'       => 'Payment confirmed and marked as paid by admin.',
            'created_at' => now(),
        ]);

        return back()->with('success', 'Order #' . $order->formatted_id . ' has been marked as Paid.');
    }
}

