@extends('layouts.admin')
@section('title', $user->name)
@section('content')

<div class="mb-4">
    <a href="{{ route('admin.users.index') }}" class="btn-sm-outline">
        <i class="bi bi-arrow-left me-1"></i>Back to Customers
    </a>
</div>

<div class="row g-4">
    {{-- Customer Details --}}
    <div class="col-lg-4">
        <div class="stat-card text-center mb-4">
            <div style="width:64px;height:64px;background:#000;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                <i class="bi bi-person-fill" style="font-size:1.8rem;color:#fff"></i>
            </div>
            <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:0.25rem">{{ $user->name }}</h2>
            <p class="text-muted mb-0" style="font-size:0.82rem">{{ $user->email }}</p>
            @if($user->phone)
            <p class="text-muted mb-0" style="font-size:0.82rem">{{ $user->phone }}</p>
            @endif
            @if($user->address)
            <p class="text-muted mt-2 mb-0" style="font-size:0.82rem"><i class="bi bi-geo-alt me-1"></i>{{ $user->address }}</p>
            @endif
            <hr>
            <div class="d-flex justify-content-around text-center">
                <div>
                    <div style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1.4rem">{{ $orders->total() }}</div>
                    <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:.06em;color:#888">Orders</div>
                </div>
                <div>
                    <div style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1rem">{{ $user->created_at->format('M Y') }}</div>
                    <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:.06em;color:#888">Joined</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Order History --}}
    <div class="col-lg-8">
        <div class="stat-card">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">Order History</h2>
            @if($orders->isEmpty())
            <p class="text-muted" style="font-size:0.88rem">No orders yet.</p>
            @else
            <table class="table admin-table mb-0">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    @php $statusColors = ['pending'=>'bg-warning text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary text-white','delivered'=>'bg-success text-white','cancelled'=>'bg-danger text-white']; @endphp
                    <tr>
                        <td class="fw-medium">{{ $order->formatted_id }}</td>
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
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn-sm-outline" style="font-size:0.72rem">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
