<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $setting = Setting::getSetting();
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(fn($i) => $i->product->getDiscountedPrice($setting->site_discount_percent) * $i->quantity);

        return view('checkout.index', compact('cartItems', 'total', 'setting'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shipping_name'    => 'required|string|max:100',
            'shipping_email'   => 'required|email',
            'shipping_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string|max:255',
            'payment_method'   => 'required|in:esewa,cod',
        ]);

        $setting = Setting::getSetting();
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(fn($i) => $i->product->getDiscountedPrice($setting->site_discount_percent) * $i->quantity);

        $order = Order::create([
            'user_id'          => auth()->id(),
            'total_amount'     => $total,
            'shipping_name'    => $data['shipping_name'],
            'shipping_email'   => $data['shipping_email'],
            'shipping_phone'   => $data['shipping_phone'],
            'shipping_address' => $data['shipping_address'],
            'payment_method'   => $data['payment_method'],
            'payment_status'   => 'pending',
            'order_status'     => 'pending',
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

        // COD — mark as confirmed
        $order->update(['payment_status' => 'pending', 'order_status' => 'processing']);
        return redirect()->route('order.confirmation', $order->id)->with('success', 'Order placed successfully!');
    }
}
