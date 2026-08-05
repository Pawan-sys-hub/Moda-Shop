@extends('layouts.admin')
@section('title', 'Order ' . $order->formatted_id)
@section('content')

<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="btn-sm-outline">
        <i class="bi bi-arrow-left me-1"></i>Back to Orders
    </a>
</div>

<div class="row g-4">
    {{-- Order Items --}}
    <div class="col-lg-7">
        <div class="stat-card">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">
                Order Items
                <span class="text-muted fw-normal" style="font-size:0.82rem;margin-left:.5rem">{{ $order->formatted_id }}</span>
            </h2>
            @foreach($order->items as $item)
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $item->product ? $item->product->image_url : asset('storage/products/placeholder.jpg') }}"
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
                <span class="fw-bold" style="font-family:'Poppins',sans-serif">Total</span>
                <span class="fw-bold" style="font-family:'Poppins',sans-serif;font-size:1.1rem">NPR {{ number_format($order->total_amount) }}</span>
            </div>
        </div>
    </div>

    {{-- Order Info & Actions --}}
    <div class="col-lg-5">
        {{-- Customer Info --}}
        <div class="stat-card mb-4">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">Customer & Shipping</h2>
            <table style="font-size:0.88rem;width:100%">
                <tr class="mb-2">
                    <td class="text-muted pb-2" style="width:110px">Customer</td>
                    <td class="fw-medium pb-2">
                        <a href="{{ route('admin.users.show', $order->user) }}" class="text-dark">{{ $order->user->name ?? '—' }}</a>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted pb-2">Ship To</td>
                    <td class="pb-2">{{ $order->shipping_name }}</td>
                </tr>
                <tr>
                    <td class="text-muted pb-2">Email</td>
                    <td class="pb-2">{{ $order->shipping_email }}</td>
                </tr>
                <tr>
                    <td class="text-muted pb-2">Phone</td>
                    <td class="pb-2">{{ $order->shipping_phone ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="text-muted pb-2">Address</td>
                    <td class="pb-2">{{ $order->shipping_address }}</td>
                </tr>
                <tr>
                    <td class="text-muted pb-2">Payment</td>
                    <td class="pb-2">
                        {{ strtoupper($order->payment_method) }}
                        <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-secondary' }}" style="font-size:0.65rem;font-family:'Poppins',sans-serif;font-weight:600;margin-left:4px">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Date</td>
                    <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                </tr>
            </table>
        </div>

        {{-- Status Update --}}
        <div class="stat-card">
            <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">Update Status</h2>
            @php $statusColors = ['pending'=>'bg-warning text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary text-white','delivered'=>'bg-success text-white','cancelled'=>'bg-danger text-white']; @endphp
            <div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
                <span class="badge {{ $statusColors[$order->order_status] ?? 'bg-secondary' }}" style="font-size:0.78rem;font-family:'Poppins',sans-serif;font-weight:600;padding:0.4rem 0.8rem">
                    Order: {{ ucfirst($order->order_status) }}
                </span>
                <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-secondary' }}" style="font-size:0.78rem;font-family:'Poppins',sans-serif;font-weight:600;padding:0.4rem 0.8rem">
                    Payment: {{ ucfirst($order->payment_status) }}
                </span>
            </div>

            {{-- Mark as Paid (admin override) --}}
            @if($order->payment_status !== 'paid')
            <form method="POST" action="{{ route('admin.orders.markPaid', $order) }}" class="mb-3">
                @csrf
                <button type="submit" class="btn-sm-dark w-100" style="background:#1a7a4a;border-color:#1a7a4a;padding:0.5rem 1rem;font-size:0.82rem" onclick="return confirm('Mark order {{ $order->formatted_id }} as Paid? This will also set status to Processing if currently Pending.')">
                    <i class="bi bi-check-circle me-1"></i> Mark as Paid
                </button>
            </form>
            @endif

            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf
                <div class="d-flex gap-2">
                    <select name="order_status" class="form-select border-dark">
                        @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $order->order_status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-sm-dark" style="white-space:nowrap">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
