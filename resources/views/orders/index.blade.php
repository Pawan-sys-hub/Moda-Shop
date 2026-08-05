@extends('layouts.app')
@section('title', 'My Orders — MODA')
@section('content')
<div class="container py-5">
    <h1 class="section-title mb-5">My Orders</h1>

    @if($orders->isEmpty())
    <div class="empty-state">
        <i class="bi bi-receipt d-block mb-3"></i>
        <h3 class="section-title mb-2">No orders yet</h3>
        <p class="text-muted">Looks like you haven't placed any orders. Start shopping!</p>
        <a href="{{ route('shop') }}" class="btn btn-dark mt-3">Shop Now</a>
    </div>
    @else
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="font-family:'Poppins',sans-serif;font-size:0.72rem;text-transform:uppercase;letter-spacing:.08em;font-weight:600;color:#888;border-bottom:2px solid #000">Order ID</th>
                    <th style="font-family:'Poppins',sans-serif;font-size:0.72rem;text-transform:uppercase;letter-spacing:.08em;font-weight:600;color:#888;border-bottom:2px solid #000">Date</th>
                    <th style="font-family:'Poppins',sans-serif;font-size:0.72rem;text-transform:uppercase;letter-spacing:.08em;font-weight:600;color:#888;border-bottom:2px solid #000">Items</th>
                    <th style="font-family:'Poppins',sans-serif;font-size:0.72rem;text-transform:uppercase;letter-spacing:.08em;font-weight:600;color:#888;border-bottom:2px solid #000">Total</th>
                    <th style="font-family:'Poppins',sans-serif;font-size:0.72rem;text-transform:uppercase;letter-spacing:.08em;font-weight:600;color:#888;border-bottom:2px solid #000">Payment</th>
                    <th style="font-family:'Poppins',sans-serif;font-size:0.72rem;text-transform:uppercase;letter-spacing:.08em;font-weight:600;color:#888;border-bottom:2px solid #000">Status</th>
                    <th style="border-bottom:2px solid #000"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td style="vertical-align:middle;font-size:0.88rem;font-weight:500">{{ $order->formatted_id }}</td>
                    <td style="vertical-align:middle;font-size:0.85rem;color:#666">{{ $order->created_at->format('d M Y') }}</td>
                    <td style="vertical-align:middle;font-size:0.85rem">{{ $order->items->count() }} item{{ $order->items->count() > 1 ? 's' : '' }}</td>
                    <td style="vertical-align:middle;font-size:0.88rem;font-weight:600">NPR {{ number_format($order->total_amount) }}</td>
                    <td style="vertical-align:middle">
                        <span class="status-badge {{ $order->payment_status === 'paid' ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td style="vertical-align:middle">
                        @php
                            $statusColors = ['pending'=>'bg-warning text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary text-white','delivered'=>'bg-success text-white','cancelled'=>'bg-danger text-white'];
                        @endphp
                        <span class="status-badge {{ $statusColors[$order->order_status] ?? 'bg-secondary text-white' }}">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </td>
                    <td style="vertical-align:middle">
                        <a href="{{ route('order.confirmation', $order) }}" class="btn btn-outline-dark" style="font-size:0.75rem;padding:0.3rem 0.8rem">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
