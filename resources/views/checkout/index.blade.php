@extends('layouts.app')
@section('title', 'Checkout — MODA')

@section('content')
<div class="container py-5">
    <h1 class="section-title mb-5">Checkout</h1>
    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <div class="row g-5">
            {{-- Shipping Form --}}
            <div class="col-lg-7">
                <h2 class="section-title mb-4" style="font-size:1.1rem">Shipping Information</h2>
                @if($errors->any())
                <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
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

            {{-- Order Summary --}}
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
                    <hr style="border-color:#000">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:0.88rem">Shipping</span>
                        <span style="font-size:0.88rem">Free</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold" style="font-family:'Poppins',sans-serif">Total</span>
                        <span class="fw-bold" style="font-family:'Poppins',sans-serif">NPR {{ number_format($total) }}</span>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-3" id="placeOrderBtn" style="font-size:0.85rem;letter-spacing:.08em">
                        Place Order — NPR {{ number_format($total) }}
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
function togglePayment() {
    const isEsewa = document.getElementById('esewaRadio').checked;
    document.getElementById('esewa-label').style.borderColor = isEsewa ? '#000' : '#ccc';
    document.getElementById('cod-label').style.borderColor = isEsewa ? '#ccc' : '#000';
}
</script>
@endpush
@endsection
