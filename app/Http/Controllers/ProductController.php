<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $setting = Setting::getSetting();
        $categories = Category::all();
        $query = Product::with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc'  => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                default      => $query->latest(),
            };
        } else {
            $query->latest();
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(12)->withQueryString();

        return view('shop.index', compact('products', 'categories', 'setting'));
    }

    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $setting = Setting::getSetting();
        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);

        return view('shop.category', compact('products', 'category', 'setting'));
    }

    public function show(string $slug)
    {
        $setting = Setting::getSetting();
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'related', 'setting'));
    }

    public function search(Request $request)
    {
        $setting = Setting::getSetting();
        $q = $request->input('q', '');
        $products = Product::with('category')
            ->where('name', 'like', "%{$q}%")
            ->paginate(12)
            ->withQueryString();

        return view('shop.search', compact('products', 'q', 'setting'));
    }

    public function suggestions(Request $request)
    {
        $q = $request->input('q', '');
        $products = Product::select('name', 'slug', 'price')
            ->where('name', 'like', "%{$q}%")
            ->take(6)
            ->get();

        return response()->json($products);
    }
}
