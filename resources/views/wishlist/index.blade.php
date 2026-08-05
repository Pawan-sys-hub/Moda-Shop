@extends('layouts.app')
@section('title', 'Wishlist — MODA')
@section('content')
<div class="container py-5">
    <h1 class="section-title mb-5">My Wishlist</h1>

    @if($wishlistItems->isEmpty())
    <div class="empty-state">
        <i class="bi bi-heart d-block mb-3"></i>
        <h3 class="section-title mb-2">Your wishlist is empty</h3>
        <p class="text-muted">Save pieces you love and find them here later.</p>
        <a href="{{ route('shop') }}" class="btn btn-dark mt-3">Explore Collection</a>
    </div>
    @else
    <div class="row g-4">
        @foreach($wishlistItems as $item)
        @php $product = $item->product; @endphp
        <div class="col-6 col-md-3">
            <div class="product-card">
                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                    <div class="img-wrap position-relative">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                        @if($product->stock === 0)
                        <span class="badge badge-out position-absolute top-0 start-0 m-2">Out of Stock</span>
                        @elseif($setting->site_discount_percent > 0)
                        <span class="badge badge-sale position-absolute top-0 start-0 m-2">{{ $setting->site_discount_percent }}% OFF</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <p class="card-title text-dark">{{ $product->name }}</p>
                        <p class="mb-1" style="font-size:0.72rem;color:#888;font-family:'Poppins',sans-serif">{{ $product->category->name }}</p>
                        <div class="d-flex align-items-center gap-2">
                            @if($setting->site_discount_percent > 0)
                            <span class="price">NPR {{ number_format($product->getDiscountedPrice($setting->site_discount_percent)) }}</span>
                            <span class="price-original">NPR {{ number_format($product->price) }}</span>
                            @else
                            <span class="price">NPR {{ number_format($product->price) }}</span>
                            @endif
                        </div>
                    </div>
                </a>

                <div class="d-flex gap-2 mt-2">
                    @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.add') }}" class="flex-grow-1">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="size" value="M">
                        <button type="submit" class="btn btn-dark w-100" style="font-size:0.75rem;padding:0.4rem 0.6rem;letter-spacing:.04em">
                            <i class="bi bi-bag-plus me-1"></i>Add
                        </button>
                    </form>
                    @endif
                    <form method="POST" action="{{ route('wishlist.toggle', $product->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-dark" style="font-size:0.75rem;padding:0.4rem 0.6rem" title="Remove from wishlist">
                            <i class="bi bi-heart-fill text-danger"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
