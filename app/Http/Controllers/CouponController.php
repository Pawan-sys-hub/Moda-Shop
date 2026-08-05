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
            'code'     => 'required|string',
            'subtotal' => 'sometimes|numeric|min:0',
        ]);

        $code   = strtoupper($request->code);
        $amount = (float) ($request->subtotal ?? $request->order_amount ?? 0);
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid coupon code.']);
        }

        $user = Auth::user();

        if (!$coupon->isValid($amount, $user?->id)) {
            $reason = match(true) {
                !$coupon->is_active                                            => 'This coupon is no longer active.',
                ($coupon->ends_at && now()->gt($coupon->ends_at))             => 'This coupon has expired.',
                ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) => 'Coupon usage limit reached.',
                ($coupon->min_order_amount && $amount < $coupon->min_order_amount) => 'Min. order NPR ' . number_format($coupon->min_order_amount) . ' required.',
                default => 'You have already used this coupon.',
            };
            return response()->json(['success' => false, 'message' => $reason]);
        }

        $discount = $coupon->calculateDiscount($amount);

        return response()->json([
            'success'   => true,
            'coupon_id' => $coupon->id,
            'code'      => $coupon->code,
            'discount'  => round($discount, 2),
            'message'   => 'Coupon applied! You save NPR ' . number_format($discount, 2),
        ]);
    }
}
