<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Setting;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $setting = Setting::getSetting();
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = $cartItems->sum(function ($item) use ($setting) {
            $price = $item->product->getDiscountedPrice($setting->site_discount_percent);
            return $price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total', 'setting'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'size'       => 'nullable|string|max:5',
            'quantity'   => 'required|integer|min:1|max:20',
        ]);

        $existing = Cart::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->where('size', $request->size ?? 'M')
            ->first();

        if ($existing) {
            $existing->increment('quantity', $request->quantity);
        } else {
            Cart::create([
                'user_id'    => auth()->id(),
                'product_id' => $request->product_id,
                'size'       => $request->size ?? 'M',
                'quantity'   => $request->quantity,
            ]);
        }

        return back()->with('success', 'Item added to cart!');
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:20']);
        Cart::where('id', $id)->where('user_id', auth()->id())->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Cart updated.');
    }

    public function remove(int $id)
    {
        Cart::where('id', $id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Item removed from cart.');
    }
}
