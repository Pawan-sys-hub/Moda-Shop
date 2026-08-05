<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function confirmation(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        $setting = Setting::getSetting();
        $order->load('items');
        return view('orders.confirmation', compact('order', 'setting'));
    }

    public function index()
    {
        $setting = Setting::getSetting();
        $orders = Order::where('user_id', auth()->id())
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders', 'setting'));
    }
}
