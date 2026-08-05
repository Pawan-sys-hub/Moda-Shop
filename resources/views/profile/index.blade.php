@extends('layouts.app')
@section('title', 'My Profile — MODA')
@section('content')
<div class="container py-5">
    <h1 class="section-title mb-5">My Profile</h1>

    <div class="row g-5">
        {{-- Profile Edit --}}
        <div class="col-lg-5">
            <div style="border:1.5px solid #000;padding:2rem">
                <h2 class="section-title mb-4" style="font-size:1.1rem">Account Details</h2>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @if($errors->any())
                    <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label" style="font-family:'Poppins',sans-serif;font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Full Name</label>
                        <input type="text" name="name" class="form-control border-dark rounded-0" value="{{ old('name', auth()->user()->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-family:'Poppins',sans-serif;font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Email Address</label>
                        <input type="email" class="form-control rounded-0 bg-light" value="{{ auth()->user()->email }}" disabled>
                        <small class="text-muted">Email cannot be changed.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-family:'Poppins',sans-serif;font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Phone</label>
                        <input type="text" name="phone" class="form-control border-dark rounded-0" value="{{ old('phone', auth()->user()->phone) }}" placeholder="+977 98xxxxxxxx">
                    </div>
                    <div class="mb-4">
                        <label class="form-label" style="font-family:'Poppins',sans-serif;font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Delivery Address</label>
                        <input type="text" name="address" class="form-control border-dark rounded-0" value="{{ old('address', auth()->user()->address) }}" placeholder="Street, City, District">
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-3" style="font-size:0.85rem;letter-spacing:.08em">Save Changes</button>
                </form>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="col-lg-7">
            <h2 class="section-title mb-4" style="font-size:1.1rem">Recent Orders</h2>

            @if($orders->isEmpty())
            <div class="empty-state py-5">
                <i class="bi bi-receipt d-block mb-3" style="font-size:2.5rem;color:#e0e0e0"></i>
                <p class="text-muted" style="font-size:0.9rem">No orders placed yet.</p>
                <a href="{{ route('shop') }}" class="btn btn-dark mt-2" style="font-size:0.8rem">Start Shopping</a>
            </div>
            @else
            @foreach($orders as $order)
            <div class="mb-3 p-3" style="border:1px solid #e0e0e0">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span style="font-family:'Poppins',sans-serif;font-size:0.8rem;font-weight:700">{{ $order->formatted_id }}</span>
                        <span class="text-muted" style="font-size:0.75rem;margin-left:0.5rem">{{ $order->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        @php $statusColors = ['pending'=>'bg-warning text-dark','processing'=>'bg-info text-dark','shipped'=>'bg-primary text-white','delivered'=>'bg-success text-white','cancelled'=>'bg-danger text-white']; @endphp
                        <span class="status-badge {{ $statusColors[$order->order_status] ?? 'bg-secondary text-white' }}">{{ ucfirst($order->order_status) }}</span>
                        <a href="{{ route('order.confirmation', $order) }}" class="btn btn-outline-dark" style="font-size:0.72rem;padding:0.25rem 0.7rem">View</a>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="font-size:0.82rem;color:#666">{{ $order->items->count() }} item{{ $order->items->count() > 1 ? 's' : '' }}</span>
                    <span style="font-size:0.88rem;font-weight:700;font-family:'Poppins',sans-serif">NPR {{ number_format($order->total_amount) }}</span>
                </div>
            </div>
            @endforeach
            <a href="{{ route('orders.index') }}" class="btn btn-outline-dark w-100 mt-2" style="font-size:0.8rem">View All Orders</a>
            @endif
        </div>
    </div>
</div>
@endsection
