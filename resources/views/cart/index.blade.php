@extends('layouts.app')
@section('title', 'Shopping Bag — MODA')

@section('content')
<div class="container py-5">
    <h1 class="section-title mb-5">Shopping Bag</h1>

    @if($cartItems->isEmpty())
    <div class="empty-state">
        <i class="bi bi-bag d-block mb-3"></i>
        <h3 class="section-title mb-2">Your bag is empty</h3>
        <p class="text-muted">Discover our latest arrivals and add your favourites.</p>
        <a href="{{ route('shop') }}" class="btn btn-dark mt-3">Start Shopping</a>
    </div>
    @else
    <div class="row g-5">
        <div class="col-lg-8">
            <table class="table" style="border-collapse:separate;border-spacing:0 1rem">
                <thead>
                    <tr>
                        <th style="font-family:'Poppins',sans-serif;font-size:0.72rem;text-transform:uppercase;letter-spacing:.08em;font-weight:600;color:#888;border-bottom:2px solid #000;padding-bottom:.75rem">Product</th>
                        <th class="text-center" style="font-family:'Poppins',sans-serif;font-size:0.72rem;text-transform:uppercase;letter-spacing:.08em;font-weight:600;color:#888;border-bottom:2px solid #000">Qty</th>
                        <th class="text-end" style="font-family:'Poppins',sans-serif;font-size:0.72rem;text-transform:uppercase;letter-spacing:.08em;font-weight:600;color:#888;border-bottom:2px solid #000">Total</th>
                        <th class="border-bottom" style="border-bottom:2px solid #000"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                    @php $linePrice = $item->product->getDiscountedPrice($setting->site_discount_percent) * $item->quantity; @endphp
                    <tr id="row-{{ $item->id }}">
                        <td style="padding:1rem 0;vertical-align:middle">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" style="width:70px;height:90px;object-fit:cover;background:#f5f5f5">
                                <div>
                                    <p class="mb-1 fw-medium" style="font-size:0.9rem">{{ $item->product->name }}</p>
                                    <p class="mb-0 text-muted" style="font-size:0.78rem">Size: {{ $item->size ?? 'M' }}</p>
                                    <p class="mb-0 fw-semibold" style="font-size:0.85rem">NPR {{ number_format($item->product->getDiscountedPrice($setting->site_discount_percent)) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-center" style="vertical-align:middle">
                            <form method="POST" action="{{ route('cart.update', $item->id) }}" class="d-inline">
                                @csrf
                                <div style="display:flex;align-items:center;border:1.5px solid #000;width:100px;margin:auto">
                                    <button type="button" onclick="changeCartQty(this, -1)" class="btn border-0 px-2">−</button>
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="20"
                                           class="form-control border-0 text-center p-0 fw-bold qty-input" style="width:36px"
                                           data-price="{{ $item->product->getDiscountedPrice($setting->site_discount_percent) }}"
                                           data-row="{{ $item->id }}" onchange="this.form.submit()">
                                    <button type="button" onclick="changeCartQty(this, 1)" class="btn border-0 px-2">+</button>
                                </div>
                            </form>
                        </td>
                        <td class="text-end fw-bold" style="vertical-align:middle" id="line-{{ $item->id }}">
                            NPR {{ number_format($linePrice) }}
                        </td>
                        <td class="text-end" style="vertical-align:middle">
                            <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm p-0 border-0" style="color:#888" onclick="return confirm('Remove this item?')">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="col-lg-4">
            <div style="background:#f5f5f5;padding:2rem">
                <h3 class="section-title mb-4" style="font-size:1.1rem">Order Summary</h3>
                <div class="d-flex justify-content-between mb-2">
                    <span style="font-size:0.88rem">Subtotal</span>
                    <span class="fw-bold" id="cartTotal">NPR {{ number_format($total) }}</span>
                </div>
                @if($setting->site_discount_percent > 0)
                <div class="d-flex justify-content-between mb-2 text-danger">
                    <span style="font-size:0.88rem">Discount ({{ $setting->site_discount_percent }}%)</span>
                    <span style="font-size:0.88rem">Applied</span>
                </div>
                @endif
                <div class="d-flex justify-content-between mb-2">
                    <span style="font-size:0.88rem">Shipping</span>
                    <span style="font-size:0.88rem">Free</span>
                </div>
                <hr style="border-color:#000">
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold" style="font-family:'Poppins',sans-serif">Total</span>
                    <span class="fw-bold" style="font-family:'Poppins',sans-serif" id="cartTotalFinal">NPR {{ number_format($total) }}</span>
                </div>
                <a href="{{ route('checkout') }}" class="btn btn-dark w-100 py-3" style="font-size:0.85rem;letter-spacing:.08em">
                    Proceed to Checkout
                </a>
                <a href="{{ route('shop') }}" class="btn btn-outline-dark w-100 mt-2 py-2" style="font-size:0.82rem">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function changeCartQty(btn, delta) {
    const input = btn.parentElement.querySelector('.qty-input');
    const newVal = Math.max(1, parseInt(input.value) + delta);
    input.value = newVal;
    input.form.submit();
}
</script>
@endpush
@endsection
