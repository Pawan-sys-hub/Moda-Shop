<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\ReturnRequest;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders   = Order::count();
        $totalRevenue  = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalUsers    = User::where('role', 'customer')->count();

        // Low stock: products where stock <= threshold
        $lowStockItems = Product::whereRaw('stock <= low_stock_threshold')->count();

        $recentOrders  = Order::with('user')->latest()->take(5)->get();

        // Time-period revenue
        $todayRevenue  = Order::where('payment_status','paid')->whereDate('created_at', today())->sum('total_amount');
        $weekRevenue   = Order::where('payment_status','paid')->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_amount');
        $monthRevenue  = Order::where('payment_status','paid')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total_amount');

        // Top selling products
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Pending returns count
        $pendingReturns  = ReturnRequest::where('status', 'pending')->count();
        $pendingReviews  = Review::where('is_approved', false)->whereNull('deleted_at')->count();

        // Last 7 days daily revenue for chart
        $chartData = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'date'    => $date->format('M d'),
                'revenue' => Order::where('payment_status', 'paid')
                    ->whereDate('created_at', $date)
                    ->sum('total_amount'),
            ];
        });

        return view('admin.dashboard', compact(
            'totalProducts', 'totalOrders', 'totalRevenue', 'totalUsers',
            'lowStockItems', 'recentOrders', 'todayRevenue', 'weekRevenue',
            'monthRevenue', 'topProducts', 'pendingReturns', 'pendingReviews',
            'chartData'
        ));
    }
}

