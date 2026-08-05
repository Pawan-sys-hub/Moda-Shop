@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-num">{{ $totalProducts }}</div>
                <div class="stat-label">Products</div>
            </div>
            <i class="bi bi-box-seam stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-num">{{ $totalOrders }}</div>
                <div class="stat-label">Orders</div>
            </div>
            <i class="bi bi-receipt stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-num">NPR {{ number_format($totalRevenue) }}</div>
                <div class="stat-label">Revenue (Paid)</div>
            </div>
            <i class="bi bi-currency-dollar stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-num">{{ $totalUsers }}</div>
                <div class="stat-label">Customers</div>
            </div>
            <i class="bi bi-people stat-icon"></i>
        </div>
    </div>
</div>

@if($lowStockItems > 0)
<div class="alert alert-warning rounded-0 mb-4" style="font-size:0.88rem">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>{{ $lowStockItems }}</strong> product{{ $lowStockItems > 1 ? 's are' : ' is' }} running low on stock (< 5 units).
    <a href="{{ route('admin.products.index') }}" class="fw-bold text-dark ms-1">Review inventory</a>
</div>
@endif

<div class="stat-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 style="font-size:1rem;font-weight:700;margin:0">Recent Orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn-sm-outline">View All</a>
    </div>
    @if($recentOrders->isEmpty())
    <p class="text-muted mb-0" style="font-size:0.88rem">No orders yet.</p>
    @else
    <table class="table admin-table mb-0">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentOrders as $order)
            @php $statusColors = ['pending'=>'bg-warning text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary text-white','delivered'=>'bg-success text-white','cancelled'=>'bg-danger text-white']; @endphp
            <tr>
                <td class="fw-medium">{{ $order->formatted_id }}</td>
                <td>{{ $order->user->name ?? 'Guest' }}</td>
                <td class="fw-bold">NPR {{ number_format($order->total_amount) }}</td>
                <td>
                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-secondary' }}" style="font-size:0.65rem;font-family:'Poppins',sans-serif;font-weight:600">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ $statusColors[$order->order_status] ?? 'bg-secondary text-white' }}" style="font-size:0.65rem;font-family:'Poppins',sans-serif;font-weight:600">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn-sm-outline">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
