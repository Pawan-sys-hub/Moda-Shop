<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $filter   = $request->get('filter', 'all');
        $products = Product::with('category');

        if ($filter === 'low') {
            // Products where stock <= low_stock_threshold
            $products = $products->whereRaw('stock <= low_stock_threshold');
        } elseif ($filter === 'out') {
            $products = $products->where('stock', 0);
        }

        $products = $products->latest()->paginate(20);

        return view('admin.inventory.index', compact('products', 'filter'));
    }

    public function adjust(Request $request, Product $product)
    {
        $validated = $request->validate([
            'change_qty' => 'required|integer|not_in:0',
            'note'       => 'nullable|string|max:255',
        ]);

        $product->increment('stock', $validated['change_qty']);

        StockHistory::create([
            'product_id' => $product->id,
            'user_id'    => Auth::id(),
            'change_qty' => $validated['change_qty'],
            'reason'     => 'manual',
            'note'       => $validated['note'],
        ]);

        return back()->with('success', 'Stock adjusted for ' . $product->name);
    }

    public function history(Product $product)
    {
        $history = StockHistory::where('product_id', $product->id)
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('admin.inventory.history', compact('product', 'history'));
    }
}
