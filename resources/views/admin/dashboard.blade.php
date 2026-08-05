@extends('layouts.admin')
@section('title', 'Dashboard — MODA Admin')

@section('content')
{{-- Revenue Time Period Cards --}}
<div class="row g-3 mb-4">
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
                <div class="stat-label">Total Orders</div>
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

{{-- Period Revenue --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:.1em;color:#999;font-weight:600;margin-bottom:.25rem">Today</div>
            <div style="font-size:1.4rem;font-weight:700;font-family:'Poppins',sans-serif">NPR {{ number_format($todayRevenue) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:.1em;color:#999;font-weight:600;margin-bottom:.25rem">This Week</div>
            <div style="font-size:1.4rem;font-weight:700;font-family:'Poppins',sans-serif">NPR {{ number_format($weekRevenue) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:.1em;color:#999;font-weight:600;margin-bottom:.25rem">This Month</div>
            <div style="font-size:1.4rem;font-weight:700;font-family:'Poppins',sans-serif">NPR {{ number_format($monthRevenue) }}</div>
        </div>
    </div>
</div>

{{-- Alerts --}}
@if($lowStockItems > 0)
<div class="alert alert-warning rounded-0 mb-4" style="font-size:0.88rem">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>{{ $lowStockItems }}</strong> product{{ $lowStockItems > 1 ? 's are' : ' is' }} running low on stock.
    <a href="{{ route('admin.inventory.index') }}" class="fw-bold text-dark ms-1">Review inventory →</a>
</div>
@endif
@if($pendingReturns > 0)
<div class="alert alert-info rounded-0 mb-4" style="font-size:0.88rem">
    <i class="bi bi-arrow-return-left me-2"></i>
    <strong>{{ $pendingReturns }}</strong> pending return request{{ $pendingReturns > 1 ? 's' : '' }}.
    <a href="{{ route('admin.returns.index') }}" class="fw-bold text-dark ms-1">Review →</a>
</div>
@endif
@if($pendingReviews > 0)
<div class="alert alert-secondary rounded-0 mb-4" style="font-size:0.88rem">
    <i class="bi bi-star me-2"></i>
    <strong>{{ $pendingReviews }}</strong> review{{ $pendingReviews > 1 ? 's' : '' }} awaiting approval.
    <a href="{{ route('admin.reviews.index') }}" class="fw-bold text-dark ms-1">Moderate →</a>
</div>
@endif

<div class="row g-4 mb-4">
    {{-- Revenue Chart --}}
    <div class="col-lg-8">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 style="font-size:1rem;font-weight:700;margin:0">Revenue — Last 7 Days</h2>
            </div>
            <canvas id="revenueChart" height="100"></canvas>
        </div>
    </div>

    {{-- Top Products --}}
    <div class="col-lg-4">
        <div class="stat-card h-100">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1rem">Top Products</h2>
            @forelse($topProducts as $p)
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                <div style="font-size:0.82rem;font-weight:500">{{ $p->name }}</div>
                <div class="text-end">
                    <div style="font-size:0.78rem;font-weight:700">{{ $p->total_sold }} sold</div>
                    <div style="font-size:0.7rem;color:#888">NPR {{ number_format($p->total_revenue) }}</div>
                </div>
            </div>
            @empty
            <p class="text-muted mb-0" style="font-size:0.88rem">No sales yet.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Orders --}}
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
            @php $statusColors = ['pending'=>'bg-warning text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary','delivered'=>'bg-success','cancelled'=>'bg-danger']; @endphp
            <tr>
                <td class="fw-medium">{{ $order->formatted_id }}</td>
                <td>{{ $order->user->name ?? 'Guest' }}</td>
                <td class="fw-bold">NPR {{ number_format($order->total_amount) }}</td>
                <td>
                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-secondary' }}" style="font-size:0.65rem">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ $statusColors[$order->order_status] ?? 'bg-secondary' }}" style="font-size:0.65rem">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </td>
                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn-sm-outline">View</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartData->pluck('date')) !!},
        datasets: [{
            label: 'Revenue (NPR)',
            data: {!! json_encode($chartData->pluck('revenue')) !!},
            borderColor: '#000',
            backgroundColor: 'rgba(0,0,0,0.06)',
            borderWidth: 2,
            pointBackgroundColor: '#000',
            pointRadius: 4,
            tension: 0.3,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => 'NPR ' + v.toLocaleString() } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
@endsection
