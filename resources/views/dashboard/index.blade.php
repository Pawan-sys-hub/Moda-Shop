@extends('layouts.app')

@section('title', 'My Dashboard — MODA')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="border p-4" style="position:sticky;top:90px;">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div style="width:50px;height:50px;background:#000;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill text-white fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-bold" style="font-family:'Poppins',sans-serif;">{{ $user->name }}</div>
                        <div class="text-muted small">{{ $user->email }}</div>
                    </div>
                </div>
                <nav class="nav flex-column gap-1">
                    @foreach([
                        ['tab'=>'orders',    'icon'=>'bi-bag-check',   'label'=>'My Orders'],
                        ['tab'=>'addresses', 'icon'=>'bi-geo-alt',     'label'=>'Addresses'],
                        ['tab'=>'wishlist',  'icon'=>'bi-heart',       'label'=>'Wishlist'],
                        ['tab'=>'reviews',   'icon'=>'bi-star',        'label'=>'My Reviews'],
                        ['tab'=>'returns',   'icon'=>'bi-arrow-return-left','label'=>'Returns'],
                        ['tab'=>'profile',   'icon'=>'bi-person-gear', 'label'=>'Profile & Password'],
                    ] as $item)
                    <a href="?tab={{ $item['tab'] }}"
                       class="nav-link px-3 py-2 rounded-1 {{ $tab === $item['tab'] ? 'bg-dark text-white' : 'text-dark' }}"
                       style="font-family:'Poppins',sans-serif;font-size:0.85rem;font-weight:500;">
                        <i class="bi {{ $item['icon'] }} me-2"></i>{{ $item['label'] }}
                    </a>
                    @endforeach
                </nav>
            </div>
        </div>

        <!-- Main -->
        <div class="col-lg-9">

            {{-- ORDERS TAB --}}
            @if($tab === 'orders')
            <h4 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">My Orders</h4>
            @forelse($orders as $order)
            <div class="border p-4 mb-3">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="fw-bold" style="font-family:'Poppins',sans-serif;">{{ $order->formatted_id }}</div>
                        <div class="text-muted small">{{ $order->created_at->format('M d, Y') }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-dark rounded-0 text-uppercase" style="font-size:0.65rem;letter-spacing:.05em;">{{ $order->order_status }}</span>
                        <div class="fw-bold mt-1">Rs. {{ number_format($order->total_amount, 2) }}</div>
                    </div>
                </div>
                @foreach($order->items->take(2) as $item)
                <div class="d-flex align-items-center gap-2 mb-2">
                    <img src="{{ $item->product->image_url ?? asset('images/placeholder.jpg') }}" style="width:50px;height:60px;object-fit:cover;" alt="">
                    <div>
                        <div style="font-size:0.85rem;font-weight:500;">{{ $item->product->name ?? 'Product' }}</div>
                        <div class="text-muted" style="font-size:0.75rem;">Qty: {{ $item->quantity }}</div>
                    </div>
                </div>
                @endforeach
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-dark btn-sm">View Details</a>
                    @if($order->order_status === 'delivered')
                    <a href="{{ route('returns.create', $order) }}" class="btn btn-sm btn-outline-secondary">Request Return</a>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state"><i class="bi bi-bag-x"></i><p class="mt-3">No orders yet.</p></div>
            @endforelse
            {{ $orders->links() }}

            {{-- ADDRESSES TAB --}}
            @elseif($tab === 'addresses')
            <h4 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">Saved Addresses</h4>
            <div class="row g-3 mb-4">
                @forelse($addresses as $addr)
                <div class="col-md-6">
                    <div class="border p-3 position-relative">
                        @if($addr->is_default) <span class="badge bg-dark rounded-0 position-absolute top-0 end-0 m-2" style="font-size:0.6rem;">Default</span> @endif
                        <div class="text-uppercase small text-muted mb-1" style="letter-spacing:.05em;">{{ $addr->label }}</div>
                        <div class="fw-bold">{{ $addr->name }}</div>
                        <div class="small">{{ $addr->phone }}</div>
                        <div class="small">{{ $addr->address }}{{ $addr->city ? ', '.$addr->city : '' }}</div>
                        <form method="POST" action="{{ route('dashboard.addresses.destroy', $addr) }}" class="mt-2">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-0">Remove</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-muted">No saved addresses.</p>
                @endforelse
            </div>
            <!-- Add Address -->
            <div class="border p-4">
                <h6 class="fw-bold mb-3" style="font-family:'Poppins',sans-serif;">Add New Address</h6>
                <form method="POST" action="{{ route('dashboard.addresses.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6"><select name="label" class="form-select rounded-0"><option value="home">Home</option><option value="work">Work</option><option value="other">Other</option></select></div>
                        <div class="col-md-6"><input type="text" name="name" class="form-control rounded-0" placeholder="Full Name" required></div>
                        <div class="col-md-6"><input type="text" name="phone" class="form-control rounded-0" placeholder="Phone" required></div>
                        <div class="col-md-6"><input type="text" name="city" class="form-control rounded-0" placeholder="City"></div>
                        <div class="col-12"><input type="text" name="address" class="form-control rounded-0" placeholder="Street Address" required></div>
                        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_default" value="1" id="defAddr"><label class="form-check-label small" for="defAddr">Set as default</label></div></div>
                        <div class="col-12"><button class="btn btn-dark rounded-0">Save Address</button></div>
                    </div>
                </form>
            </div>

            {{-- WISHLIST TAB --}}
            @elseif($tab === 'wishlist')
            <h4 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">My Wishlist</h4>
            <div class="row g-3">
                @forelse($wishlistItems as $item)
                <div class="col-md-4">
                    <a href="{{ route('product.show', $item->product->slug) }}" class="text-decoration-none text-dark">
                        <img src="{{ $item->product->image_url }}" class="w-100 mb-2" style="aspect-ratio:3/4;object-fit:cover;" alt="">
                        <div class="fw-bold" style="font-size:0.9rem;">{{ $item->product->name }}</div>
                        <div class="text-muted small">Rs. {{ number_format($item->product->price, 2) }}</div>
                    </a>
                    <form method="POST" action="{{ route('cart.add') }}" class="mt-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn-dark btn-sm rounded-0 w-100">Add to Cart</button>
                    </form>
                </div>
                @empty
                <div class="empty-state col-12"><i class="bi bi-heart"></i><p class="mt-3">Your wishlist is empty.</p></div>
                @endforelse
            </div>

            {{-- REVIEWS TAB --}}
            @elseif($tab === 'reviews')
            <h4 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">My Reviews</h4>
            @forelse($reviews as $review)
            <div class="border p-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-bold">{{ $review->product->name ?? 'Product' }}</div>
                        <div class="text-warning">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5-$review->rating) }}</div>
                        <p class="small mt-2 mb-0">{{ $review->comment }}</p>
                        @if(!$review->is_approved)<span class="badge bg-warning text-dark rounded-0" style="font-size:0.65rem;">Pending approval</span>@endif
                    </div>
                    <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-0">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state"><i class="bi bi-star"></i><p class="mt-3">No reviews yet.</p></div>
            @endforelse

            {{-- RETURNS TAB --}}
            @elseif($tab === 'returns')
            <h4 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">My Returns</h4>
            @forelse($returnRequests as $ret)
            <div class="border p-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-bold">{{ $ret->product->name ?? 'Product' }}</div>
                        <div class="text-muted small">Order: {{ $ret->order->formatted_id }}</div>
                        <div class="small mt-1">Reason: {{ $ret->reason }}</div>
                    </div>
                    <span class="badge rounded-0 text-uppercase {{ match($ret->status) { 'approved'=>'bg-success', 'rejected'=>'bg-danger', 'completed'=>'bg-info', default=>'bg-warning text-dark' } }}" style="font-size:0.65rem;">{{ $ret->status }}</span>
                </div>
            </div>
            @empty
            <div class="empty-state"><i class="bi bi-arrow-return-left"></i><p class="mt-3">No return requests.</p></div>
            @endforelse

            {{-- PROFILE TAB --}}
            @elseif($tab === 'profile')
            <h4 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">Profile & Password</h4>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="border p-4">
                        <h6 class="fw-bold mb-3">Personal Details</h6>
                        <form method="POST" action="{{ route('dashboard.profile') }}">
                            @csrf
                            <div class="mb-3"><label class="form-label small fw-bold">Name</label><input name="name" type="text" class="form-control rounded-0" value="{{ $user->name }}" required></div>
                            <div class="mb-3"><label class="form-label small fw-bold">Phone</label><input name="phone" type="text" class="form-control rounded-0" value="{{ $user->phone }}"></div>
                            <div class="mb-3"><label class="form-label small fw-bold">Address</label><input name="address" type="text" class="form-control rounded-0" value="{{ $user->address }}"></div>
                            <button class="btn btn-dark rounded-0">Update Profile</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border p-4">
                        <h6 class="fw-bold mb-3">Change Password</h6>
                        <form method="POST" action="{{ route('dashboard.password') }}">
                            @csrf
                            <div class="mb-3"><label class="form-label small fw-bold">Current Password</label><input name="current_password" type="password" class="form-control rounded-0" required></div>
                            <div class="mb-3"><label class="form-label small fw-bold">New Password</label><input name="password" type="password" class="form-control rounded-0" required></div>
                            <div class="mb-3"><label class="form-label small fw-bold">Confirm Password</label><input name="password_confirmation" type="password" class="form-control rounded-0" required></div>
                            <button class="btn btn-dark rounded-0">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
