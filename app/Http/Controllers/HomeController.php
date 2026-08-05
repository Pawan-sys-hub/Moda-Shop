<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $setting = Setting::getSetting();
        $newArrivals = Product::with('category')
            ->latest()
            ->take(8)
            ->get();
        $featured = Product::with('category')
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('setting', 'newArrivals', 'featured'));
    }
}
