@extends('layouts.app')
@section('title', 'Checkout — MODA')

@section('content')
<div class="container py-5">
    <h1 class="section-title mb-5">Checkout</h1>
    <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
        @csrf
        <input type="hidden" name="coupon_code" id="couponCodeHidden">
        <div class="row g-5">
            {{-- Left: Shipping + Shipping Method + Payment --}}
            <div class="col-lg-7">
                <h2 class="section-title mb-4" style="font-size:1.1rem">Shipping Information</h2>
                @if($errors->any())
                <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger rounded-0">{{ session('error') }}</div>
                @endif
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="shipping_name" class="form-control border-dark rounded-0" value="{{ old('shipping_name', auth()->user()->name) }}" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="shipping_email" class="form-control border-dark rounded-0" value="{{ old('shipping_email', auth()->user()->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="shipping_phone" class="form-control border-dark rounded-0" value="{{ old('shipping_phone', auth()->user()->phone) }}" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Delivery Address</label>
                    <input type="text" name="shipping_address" class="form-control border-dark rounded-0" value="{{ old('shipping_address', auth()->user()->address) }}" placeholder="Street, City, District" required>
                </div>

                {{-- Shipping Method --}}
                @if($shippingMethods->count() > 0)
                <h2 class="section-title mb-3" style="font-size:1.1rem">Delivery Method</h2>
                <div class="d-flex flex-column gap-2 mb-4">
                    @foreach($shippingMethods as $method)
                    <label class="d-flex align-items-center justify-content-between gap-3 p-3 border" style="cursor:pointer">
                        <div class="d-flex align-items-center gap-3">
                            <input type="radio" name="shipping_method_id" value="{{ $method->id }}"
                                {{ old('shipping_method_id') == $method->id || ($loop->first && !old('shipping_method_id')) ? 'checked' : '' }}
                                onchange="updateShippingCost({{ $method->cost }})">
                            <div>
                                <span style="font-family:'Poppins',sans-serif;font-weight:600;font-size:0.9rem">{{ $method->name }}</span>
                                @if($method->estimated_days)<p class="mb-0 text-muted" style="font-size:0.75rem">Est. {{ $method->estimated_days }} day(s)</p>@endif
                            </div>
                        </div>
                        <span class="fw-bold" style="font-size:0.88rem">NPR {{ number_format($method->cost) }}</span>
                    </label>
                    @endforeach
                </div>
                @endif

                <h2 class="section-title mb-3" style="font-size:1.1rem">Payment Method</h2>
                <div class="d-flex flex-column gap-2 mb-4">
                    <label class="d-flex align-items-center gap-3 p-3 border border-dark" style="cursor:pointer" id="esewa-label">
                        <input type="radio" name="payment_method" value="esewa" checked id="esewaRadio" onchange="togglePayment()">
                        <div>
                            <span style="font-family:'Poppins',sans-serif;font-weight:600;font-size:0.9rem">eSewa Digital Wallet</span>
                            <p class="mb-0 text-muted" style="font-size:0.78rem">Pay securely with eSewa — Nepal's trusted digital payment</p>
                        </div>
                    </label>
                    <label class="d-flex align-items-center gap-3 p-3 border" id="cod-label" style="cursor:pointer;border-color:#ccc!important">
                        <input type="radio" name="payment_method" value="cod" id="codRadio" onchange="togglePayment()">
                        <div>
                            <span style="font-family:'Poppins',sans-serif;font-weight:600;font-size:0.9rem">Cash on Delivery</span>
                            <p class="mb-0 text-muted" style="font-size:0.78rem">Pay when your order arrives at your door</p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Right: Order Summary + Coupon --}}
            <div class="col-lg-5">
                <div style="background:#f5f5f5;padding:2rem;position:sticky;top:80px">
                    <h2 class="section-title mb-4" style="font-size:1.1rem">Order Summary</h2>
                    @foreach($cartItems as $item)
                    @php $linePrice = $item->product->getDiscountedPrice($setting->site_discount_percent) * $item->quantity; @endphp
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" style="width:48px;height:60px;object-fit:cover">
                            <div>
                                <p class="mb-0 fw-medium" style="font-size:0.82rem">{{ $item->product->name }}</p>
                                <p class="mb-0 text-muted" style="font-size:0.72rem">{{ $item->size }} × {{ $item->quantity }}</p>
                            </div>
                        </div>
                        <span class="fw-bold" style="font-size:0.88rem">NPR {{ number_format($linePrice) }}</span>
                    </div>
                    @endforeach
                    <hr style="border-color:#ccc">

                    {{-- Coupon Field --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Promo Code</label>
                        <div class="d-flex gap-2">
                            <input type="text" id="couponInput" class="form-control rounded-0 border-dark" placeholder="Enter coupon code">
                            <button type="button" class="btn btn-dark rounded-0" style="font-size:0.8rem;white-space:nowrap" onclick="applyCoupon()">Apply</button>
                        </div>
                        <div id="couponMsg" class="mt-1" style="font-size:0.78rem"></div>
                    </div>
                    <hr style="border-color:#ccc">

                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:0.88rem">Subtotal</span>
                        <span style="font-size:0.88rem">NPR <span id="subtotalDisplay">{{ number_format($total) }}</span></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" id="shippingRow">
                        <span style="font-size:0.88rem">Shipping</span>
                        <span style="font-size:0.88rem">NPR <span id="shippingDisplay">{{ $shippingMethods->count() > 0 ? number_format($shippingMethods->first()->cost) : '0' }}</span></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" id="discountRow" style="display:none!important">
                        <span style="font-size:0.88rem;color:#d00">Discount</span>
                        <span style="font-size:0.88rem;color:#d00">- NPR <span id="discountDisplay">0</span></span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 pt-2 border-top">
                        <span class="fw-bold" style="font-family:'Poppins',sans-serif">Total</span>
                        <span class="fw-bold" style="font-family:'Poppins',sans-serif" id="grandTotal">NPR {{ number_format($total + ($shippingMethods->count() > 0 ? $shippingMethods->first()->cost : 0)) }}</span>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-3" id="placeOrderBtn" style="font-size:0.85rem;letter-spacing:.08em">
                        Place Order
                    </button>
                    <p class="text-center mt-3" style="font-size:0.72rem;color:#888">
                        <i class="bi bi-shield-check me-1"></i>Secured with CSRF protection and HMAC-SHA256 signature
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@push('scripts')
<script>
let baseSubtotal = {{ $total }};
let shippingCost = {{ $shippingMethods->count() > 0 ? $shippingMethods->first()->cost : 0 }};
let discountAmount = 0;

function updateShippingCost(cost) {
    shippingCost = parseFloat(cost);
    document.getElementById('shippingDisplay').textContent = shippingCost.toLocaleString();
    updateGrandTotal();
}

function updateGrandTotal() {
    const grand = baseSubtotal + shippingCost - discountAmount;
    document.getElementById('grandTotal').textContent = 'NPR ' + grand.toLocaleString('en-IN', {minimumFractionDigits: 0});
}

function applyCoupon() {
    const code = document.getElementById('couponInput').value.trim();
    const msg  = document.getElementById('couponMsg');
    if (!code) { msg.textContent = 'Please enter a coupon code.'; msg.style.color='#d00'; return; }

    fetch('{{ route("coupon.apply") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ code: code, subtotal: baseSubtotal })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            discountAmount = parseFloat(data.discount);
            document.getElementById('discountDisplay').textContent = discountAmount.toLocaleString();
            document.getElementById('discountRow').style.display = 'flex';
            document.getElementById('couponCodeHidden').value = code;
            msg.textContent = '✓ Coupon applied! -NPR ' + discountAmount.toLocaleString();
            msg.style.color = '#1a7a4a';
            updateGrandTotal();
        } else {
            msg.textContent = data.message || 'Invalid coupon.';
            msg.style.color = '#d00';
            discountAmount = 0;
        }
    })
    .catch(() => { msg.textContent = 'Error applying coupon.'; msg.style.color='#d00'; });
}

function togglePayment() {
    const isEsewa = document.getElementById('esewaRadio').checked;
    document.getElementById('esewa-label').style.borderColor = isEsewa ? '#000' : '#ccc';
    document.getElementById('cod-label').style.borderColor = isEsewa ? '#ccc' : '#000';
}
</script>
@endpush
@endsection
