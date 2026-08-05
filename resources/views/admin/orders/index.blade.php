@extends('layouts.admin')
@section('title', 'Orders')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex gap-2">
        <select name="status" class="form-select border-dark" style="width:180px" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @if(request('status'))
        <a href="{{ route('admin.orders.index') }}" class="btn-sm-outline">Clear</a>
        @endif
    </form>
    <span class="text-muted" style="font-size:0.82rem">{{ $orders->total() }} orders</span>
</div>

<div class="stat-card p-0" style="overflow:hidden">
    @if($orders->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-receipt" style="font-size:2.5rem;opacity:.2;display:block;margin-bottom:1rem"></i>
        <p style="font-size:0.9rem">No orders found.</p>
    </div>
    @else
    <table class="table admin-table mb-0">
        <thead>
            <tr>
                <th class="ps-3">Order ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th class="pe-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            @php $statusColors = ['pending'=>'bg-warning text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary text-white','delivered'=>'bg-success text-white','cancelled'=>'bg-danger text-white']; @endphp
            <tr>
                <td class="ps-3 fw-medium">{{ $order->formatted_id }}</td>
                <td>{{ $order->user->name ?? 'Guest' }}</td>
                <td style="color:#666">{{ $order->created_at->format('d M Y') }}</td>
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
                <td class="pe-3">
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn-sm-outline">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
