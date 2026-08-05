<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }
        $orders = $query->latest()->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);
        $order->update(['order_status' => $request->order_status]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Status updated.', 'order_status' => $order->order_status]);
        }
        return back()->with('success', 'Order status updated.');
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

        return back()->with('success', 'Order #' . $order->formatted_id . ' has been marked as Paid.');
    }
}
