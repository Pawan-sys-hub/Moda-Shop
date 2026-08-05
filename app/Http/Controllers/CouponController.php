<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    /**
     * Validate and apply a coupon code — called via AJAX from checkout.
     */
    public function apply(Request $request)
    {
        $request->validate([
            'code'         => 'required|string',
            'order_amount' => 'required|numeric|min:0',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon) {
            return response()->json(['valid' => false, 'message' => 'Invalid coupon code.'], 422);
        }

        $user = Auth::user();

        if (!$coupon->isValid((float) $request->order_amount, $user->id)) {
            $reason = match(true) {
                !$coupon->is_active                                    => 'This coupon is no longer active.',
                ($coupon->ends_at && now()->gt($coupon->ends_at))      => 'This coupon has expired.',
                ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) => 'This coupon has reached its usage limit.',
                ($coupon->min_order_amount && $request->order_amount < $coupon->min_order_amount) => 'Minimum order amount of Rs. ' . number_format($coupon->min_order_amount, 2) . ' required.',
                default => 'You have already used this coupon.',
            };
            return response()->json(['valid' => false, 'message' => $reason], 422);
        }

        $discount = $coupon->calculateDiscount((float) $request->order_amount);

        return response()->json([
            'valid'         => true,
            'coupon_id'     => $coupon->id,
            'code'          => $coupon->code,
            'discount'      => round($discount, 2),
            'message'       => 'Coupon applied! You save Rs. ' . number_format($discount, 2),
        ]);
    }
}
