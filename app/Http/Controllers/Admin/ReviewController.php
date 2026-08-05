<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::withTrashed()
            ->with(['user', 'product'])
            ->latest()
            ->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);
        return back()->with('success', 'Review approved.');
    }

    public function hide(Review $review)
    {
        $review->update(['is_approved' => false]);
        return back()->with('success', 'Review hidden.');
    }

    public function destroy(Review $review)
    {
        $review->forceDelete();
        return back()->with('success', 'Review permanently deleted.');
    }
}
