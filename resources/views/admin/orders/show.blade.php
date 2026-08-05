@extends('layouts.admin')
@section('title', 'Order ' . $order->formatted_id)
@section('content')

<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="btn-sm-outline">
        <i class="bi bi-arrow-left me-1"></i>Back to Orders
    </a>
</div>

<div class="row g-4">
    {{-- Left: Items + Timeline --}}
    <div class="col-lg-7">
        <div class="stat-card mb-4">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">
                Order Items
                <span class="text-muted fw-normal" style="font-size:0.82rem;margin-left:.5rem">{{ $order->formatted_id }}</span>
            </h2>
            @foreach($order->items as $item)
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $item->product ? $item->product->image_url : asset('images/placeholder.jpg') }}"
                         alt="{{ $item->product_name }}" style="width:48px;height:60px;object-fit:cover;background:#f5f5f5">
                    <div>
                        <p class="mb-0 fw-medium" style="font-size:0.9rem">{{ $item->product_name }}</p>
                        <p class="mb-0 text-muted" style="font-size:0.75rem">Size: {{ $item->size }} &times; {{ $item->quantity }}</p>
                        <p class="mb-0 text-muted" style="font-size:0.75rem">NPR {{ number_format($item->price) }} each</p>
                    </div>
                </div>
                <span class="fw-bold" style="font-size:0.9rem">NPR {{ number_format($item->price * $item->quantity) }}</span>
            </div>
            @endforeach
            <div class="d-flex justify-content-between mt-2">
                @if($order->discount_amount > 0)
                <div>
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:0.88rem">Coupon Discount</span>
                        <span style="font-size:0.88rem;color:#d00">- NPR {{ number_format($order->discount_amount) }}</span>
                    </div>
                </div>
                @endif
            </div>
            <div class="d-flex justify-content-between mt-1">
                <span class="fw-bold" style="font-family:'Poppins',sans-serif">Total</span>
                <span class="fw-bold" style="font-family:'Poppins',sans-serif;font-size:1.1rem">NPR {{ number_format($order->total_amount) }}</span>
            </div>
        </div>

        {{-- Status Timeline --}}
        @if($order->statusUpdates && $order->statusUpdates->count() > 0)
        <div class="stat-card">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">Order Timeline</h2>
            <div style="position:relative;padding-left:1.5rem">
                <div style="position:absolute;left:0.45rem;top:0;bottom:0;width:2px;background:#e0e0e0"></div>
                @foreach($order->statusUpdates()->latest()->get() as $update)
                <div style="position:relative;margin-bottom:1.25rem">
                    <div style="position:absolute;left:-1.35rem;top:0.25rem;width:10px;height:10px;background:#000;border-radius:50%"></div>
                    <div style="font-size:0.82rem;font-weight:600">{{ ucfirst(str_replace('_',' ',$update->status)) }}</div>
                    @if($update->note)<p style="font-size:0.78rem;color:#666;margin:0.15rem 0 0">{{ $update->note }}</p>@endif
                    <small class="text-muted">{{ $update->created_at->format('d M Y, h:i A') }}</small>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Right: Info + Actions --}}
    <div class="col-lg-5">
        {{-- Customer Info --}}
        <div class="stat-card mb-4">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">Customer & Shipping</h2>
            <table style="font-size:0.88rem;width:100%">
                <tr><td class="text-muted pb-2" style="width:110px">Customer</td>
                    <td class="fw-medium pb-2"><a href="{{ route('admin.users.show', $order->user) }}" class="text-dark">{{ $order->user->name ?? '—' }}</a></td></tr>
                <tr><td class="text-muted pb-2">Ship To</td><td class="pb-2">{{ $order->shipping_name }}</td></tr>
                <tr><td class="text-muted pb-2">Email</td><td class="pb-2">{{ $order->shipping_email }}</td></tr>
                <tr><td class="text-muted pb-2">Phone</td><td class="pb-2">{{ $order->shipping_phone ?? '—' }}</td></tr>
                <tr><td class="text-muted pb-2">Address</td><td class="pb-2">{{ $order->shipping_address }}</td></tr>
                @if($order->shippingMethod)
                <tr><td class="text-muted pb-2">Shipping</td><td class="pb-2">{{ $order->shippingMethod->name }} (NPR {{ number_format($order->shippingMethod->cost) }})</td></tr>
                @endif
                <tr><td class="text-muted pb-2">Payment</td>
                    <td class="pb-2">
                        {{ strtoupper($order->payment_method) }}
                        <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-secondary' }}" style="font-size:0.65rem;margin-left:4px">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td></tr>
                <tr><td class="text-muted">Date</td><td>{{ $order->created_at->format('d M Y, h:i A') }}</td></tr>
            </table>
        </div>

        {{-- Mark Paid --}}
        @if($order->payment_status !== 'paid')
        <div class="stat-card mb-4">
            <form method="POST" action="{{ route('admin.orders.markPaid', $order) }}">
                @csrf
                <button type="submit" class="btn btn-success rounded-0 w-100" style="font-size:0.82rem"
                    onclick="return confirm('Mark as paid?')">
                    <i class="bi bi-check-circle me-1"></i> Mark as Paid
                </button>
            </form>
        </div>
        @endif

        {{-- Order Status Update --}}
        <div class="stat-card mb-4">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1rem">Update Order Status</h2>
            @php $statusColors = ['pending'=>'bg-warning text-dark','confirmed'=>'bg-info text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary','out_for_delivery'=>'bg-primary','delivered'=>'bg-success','cancelled'=>'bg-danger','returned'=>'bg-secondary']; @endphp
            <span class="badge {{ $statusColors[$order->order_status] ?? 'bg-secondary' }} mb-3" style="font-size:0.75rem">
                {{ ucfirst(str_replace('_',' ',$order->order_status)) }}
            </span>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf
                <div class="mb-2">
                    <select name="order_status" class="form-select border-dark rounded-0 mb-2">
                        @foreach(['pending','confirmed','processing','shipped','out_for_delivery','delivered','cancelled','returned'] as $s)
                        <option value="{{ $s }}" {{ $order->order_status === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="note" class="form-control rounded-0" placeholder="Optional note...">
                </div>
                <button type="submit" class="btn-sm-dark w-100">Update Status</button>
            </form>
        </div>

        {{-- Tracking Number & Delivery Status --}}
        <div class="stat-card">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1rem">Tracking & Delivery</h2>
            <form method="POST" action="{{ route('admin.orders.tracking', $order) }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-bold">Tracking Number</label>
                    <input type="text" name="tracking_number" class="form-control rounded-0" value="{{ $order->tracking_number }}" placeholder="e.g. TRK123456789">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Delivery Status</label>
                    <select name="delivery_status" class="form-select rounded-0">
                        @foreach(['pending','processing','shipped','delivered'] as $ds)
                        <option value="{{ $ds }}" {{ $order->delivery_status === $ds ? 'selected' : '' }}>{{ ucfirst($ds) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-sm-dark w-100">Save Tracking</button>
            </form>
        </div>
    </div>
</div>
@endsection
