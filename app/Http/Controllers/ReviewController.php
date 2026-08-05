<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Submit a new review (verified purchase required).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'order_id'   => 'nullable|exists:orders,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:2000',
        ]);

        $user = Auth::user();

        // Ensure order belongs to this user if provided
        if (!empty($validated['order_id'])) {
            $order = Order::where('id', $validated['order_id'])
                ->where('user_id', $user->id)
                ->firstOrFail();
        }

        // One review per product per user
        $existing = Review::where('user_id', $user->id)
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        Review::create([
            'user_id'    => $user->id,
            'product_id' => $validated['product_id'],
            'order_id'   => $validated['order_id'] ?? null,
            'rating'     => $validated['rating'],
            'comment'    => $validated['comment'],
            'is_approved' => false, // awaits admin approval
        ]);

        return back()->with('success', 'Your review has been submitted and is awaiting approval.');
    }

    /**
     * Update own review.
     */
    public function update(Request $request, Review $review)
    {
        $this->authorize('update', $review);

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        $review->update([
            ...$validated,
            'is_approved' => false, // back to pending after edit
        ]);

        return back()->with('success', 'Review updated. It will appear after re-approval.');
    }

    /**
     * Delete own review (soft delete).
     */
    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);
        $review->delete();
        return back()->with('success', 'Review deleted.');
    }
}
