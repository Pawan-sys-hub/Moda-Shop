<?php

namespace App\Http\Controllers;

use App\Models\ReturnRequest;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    /**
     * Show return request form.
     */
    public function create(Order $order)
    {
        // Ensure user owns this order and it's delivered
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $items = $order->items()->with('product')->get();

        return view('returns.create', compact('order', 'items'));
    }

    /**
     * Store a new return request.
     */
    public function store(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'required|string|max:100',
            'description'=> 'nullable|string|max:1000',
        ]);

        // Check 30-day window
        if ($order->created_at->diffInDays(now()) > 30) {
            return back()->with('error', 'Return window (30 days) has expired for this order.');
        }

        ReturnRequest::create([
            'order_id'    => $order->id,
            'user_id'     => Auth::id(),
            'product_id'  => $validated['product_id'],
            'quantity'    => $validated['quantity'],
            'reason'      => $validated['reason'],
            'description' => $validated['description'],
            'status'      => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Return request submitted. We will review it shortly.');
    }
}
