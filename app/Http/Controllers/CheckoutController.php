<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $setting         = Setting::getSetting();
        $cartItems       = Cart::with('product')->where('user_id', auth()->id())->get();
        $shippingMethods = ShippingMethod::where('is_active', true)->orderBy('cost')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(fn($i) => $i->product->getDiscountedPrice($setting->site_discount_percent) * $i->quantity);

        return view('checkout.index', compact('cartItems', 'total', 'setting', 'shippingMethods'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shipping_name'      => 'required|string|max:100',
            'shipping_email'     => 'required|email',
            'shipping_phone'     => 'required|string|max:20',
            'shipping_address'   => 'required|string|max:255',
            'payment_method'     => 'required|in:esewa,cod',
            'shipping_method_id' => 'nullable|exists:shipping_methods,id',
            'coupon_code'        => 'nullable|string',
        ]);

        $setting   = Setting::getSetting();
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(fn($i) => $i->product->getDiscountedPrice($setting->site_discount_percent) * $i->quantity);

        // Shipping cost
        $shippingCost = 0;
        $shippingMethodId = null;
        if (!empty($data['shipping_method_id'])) {
            $sm = ShippingMethod::find($data['shipping_method_id']);
            if ($sm) {
                $shippingCost = (float) $sm->cost;
                $shippingMethodId = $sm->id;
            }
        }

        // Coupon discount
        $discountAmount = 0;
        $couponId       = null;
        if (!empty($data['coupon_code'])) {
            $coupon = Coupon::where('code', strtoupper($data['coupon_code']))->first();
            if ($coupon && $coupon->isValid($subtotal, auth()->id())) {
                $discountAmount = $coupon->calculateDiscount($subtotal);
                $couponId       = $coupon->id;
                $coupon->increment('used_count');
            }
        }

        $total = max(0, $subtotal + $shippingCost - $discountAmount);

        $order = Order::create([
            'user_id'            => auth()->id(),
            'total_amount'       => $total,
            'shipping_name'      => $data['shipping_name'],
            'shipping_email'     => $data['shipping_email'],
            'shipping_phone'     => $data['shipping_phone'],
            'shipping_address'   => $data['shipping_address'],
            'payment_method'     => $data['payment_method'],
            'payment_status'     => 'pending',
            'order_status'       => 'pending',
            'shipping_method_id' => $shippingMethodId,
            'coupon_id'          => $couponId,
            'discount_amount'    => $discountAmount,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item->product_id,
                'product_name' => $item->product->name,
                'size'         => $item->size,
                'quantity'     => $item->quantity,
                'price'        => $item->product->getDiscountedPrice($setting->site_discount_percent),
            ]);

            // Decrement stock
            $item->product->decrement('stock', $item->quantity);
        }

        // Clear cart
        Cart::where('user_id', auth()->id())->delete();

        if ($data['payment_method'] === 'esewa') {
            return redirect()->route('esewa.pay', $order);
        }

        // COD
        $order->update(['order_status' => 'processing']);
        return redirect()->route('order.confirmation', $order->id)->with('success', 'Order placed successfully!');
    }
}
