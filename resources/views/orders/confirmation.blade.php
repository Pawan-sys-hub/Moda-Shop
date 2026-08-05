@extends('layouts.app')
@section('title', 'Order Confirmed — MODA')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            {{-- Success Banner --}}
            <div class="text-center mb-5">
                <div style="
                    width:80px;height:80px;border-radius:50%;
                    background:#000;color:#fff;font-size:2.2rem;
                    display:inline-flex;align-items:center;justify-content:center;
                    margin-bottom:1.25rem;
                ">✓</div>
                <h1 class="section-title mb-1" style="font-size:1.8rem">Order Confirmed!</h1>
                <p class="text-muted" style="font-size:0.9rem">
                    Thank you, <strong>{{ $order->shipping_name }}</strong>. Your order has been placed successfully.
                </p>
            </div>

            {{-- Order Meta --}}
            <div style="background:#f7f7f7;padding:1.5rem;margin-bottom:1.5rem">
                <div class="d-flex justify-content-between mb-2">
                    <span style="font-size:0.82rem;color:#888;text-transform:uppercase;letter-spacing:.06em">Order ID</span>
                    <span style="font-size:0.9rem;font-weight:600">{{ $order->formatted_id ?? '#' . str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span style="font-size:0.82rem;color:#888;text-transform:uppercase;letter-spacing:.06em">Date</span>
                    <span style="font-size:0.9rem">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span style="font-size:0.82rem;color:#888;text-transform:uppercase;letter-spacing:.06em">Payment Method</span>
                    <span style="font-size:0.9rem;font-weight:500">
                        @if($order->payment_method === 'esewa')
                            🟢 eSewa
                        @else
                            💵 Cash on Delivery
                        @endif
                    </span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="font-size:0.82rem;color:#888;text-transform:uppercase;letter-spacing:.06em">Payment Status</span>
                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size:0.78rem">
                        {{ $order->payment_status === 'paid' ? 'Paid' : 'Pay on Delivery' }}
                    </span>
                </div>
            </div>

            {{-- Shipping Info --}}
            <div style="border:1px solid #e0e0e0;padding:1.25rem;margin-bottom:1.5rem">
                <h2 class="section-title mb-3" style="font-size:0.85rem;text-transform:uppercase;letter-spacing:.1em">Shipping Details</h2>
                <p class="mb-1" style="font-size:0.9rem"><strong>{{ $order->shipping_name }}</strong></p>
                <p class="mb-1 text-muted" style="font-size:0.85rem">{{ $order->shipping_address }}</p>
                <p class="mb-1 text-muted" style="font-size:0.85rem">📞 {{ $order->shipping_phone }}</p>
                <p class="mb-0 text-muted" style="font-size:0.85rem">✉️ {{ $order->shipping_email }}</p>
            </div>

            {{-- Order Items --}}
            <div style="border:1px solid #e0e0e0;padding:1.25rem;margin-bottom:1.5rem">
                <h2 class="section-title mb-3" style="font-size:0.85rem;text-transform:uppercase;letter-spacing:.1em">Order Items</h2>

                @foreach($order->items as $item)
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="mb-0" style="font-size:0.9rem;font-weight:500">{{ $item->product_name }}</p>
                        <p class="mb-0 text-muted" style="font-size:0.78rem">
                            Size: {{ $item->size }} &nbsp;·&nbsp; Qty: {{ $item->quantity }}
                        </p>
                    </div>
                    <span style="font-size:0.9rem;font-weight:600;white-space:nowrap">
                        NPR {{ number_format($item->price * $item->quantity) }}
                    </span>
                </div>
                @endforeach

                <hr style="border-color:#000;margin:0.75rem 0">
                <div class="d-flex justify-content-between">
                    <span style="font-family:'Poppins',sans-serif;font-weight:600">Total</span>
                    <span style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1.05rem">
                        NPR {{ number_format($order->total_amount) }}
                    </span>
                </div>
            </div>

            {{-- COD Notice --}}
            @if($order->payment_method === 'cod')
            <div style="background:#fff8e1;border-left:4px solid #f59e0b;padding:1rem 1.25rem;margin-bottom:1.5rem">
                <p class="mb-0" style="font-size:0.88rem">
                    <strong>💡 Cash on Delivery:</strong>
                    Please have <strong>NPR {{ number_format($order->total_amount) }}</strong> ready when your order arrives.
                    Our team will contact you at <strong>{{ $order->shipping_phone }}</strong> before delivery.
                </p>
            </div>
            @endif

            {{-- eSewa Notice --}}
            @if($order->payment_method === 'esewa' && $order->payment_status === 'paid')
            <div style="background:#e8f5e9;border-left:4px solid #4caf50;padding:1rem 1.25rem;margin-bottom:1.5rem">
                <p class="mb-0" style="font-size:0.88rem">
                    <strong>✅ Payment Received:</strong>
                    Your eSewa payment has been confirmed. We'll process your order shortly.
                </p>
            </div>
            @endif

            {{-- Actions --}}
            <div class="d-flex gap-3 flex-wrap">
                <a href="{{ route('orders.index') }}" class="btn btn-dark rounded-0 px-4">View My Orders</a>
                <a href="{{ route('shop') }}" class="btn btn-outline-dark rounded-0 px-4">Continue Shopping</a>
            </div>

        </div>
    </div>
</div>
@endsection
