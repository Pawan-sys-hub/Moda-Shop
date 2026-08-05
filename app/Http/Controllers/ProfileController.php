<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $setting = Setting::getSetting();
        $orders = Order::where('user_id', auth()->id())
            ->with('items')
            ->latest()
            ->paginate(5);

        return view('profile.index', compact('orders', 'setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        auth()->user()->update($data);
        return back()->with('success', 'Profile updated successfully.');
    }
}
