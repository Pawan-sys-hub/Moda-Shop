<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Show public tracking form.
     */
    public function index()
    {
        return view('tracking.index');
    }

    /**
     * Track an order by order number + email (no login needed).
     */
    public function track(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|string',
            'email'        => 'required|email',
        ]);

        // Parse "MOD0001" → id 1
        $orderId = ltrim(str_replace('MOD', '', strtoupper($validated['order_number'])), '0') ?: 0;

        $order = Order::with(['statusUpdates', 'items.product', 'shippingMethod'])
            ->where('id', $orderId)
            ->where('shipping_email', $validated['email'])
            ->first();

        if (!$order) {
            return back()->with('error', 'No order found. Please check the order number and email.');
        }

        $steps    = Order::trackingSteps();
        $statuses = $order->statusUpdates;

        return view('tracking.result', compact('order', 'steps', 'statuses'));
    }
}
