@extends('layouts.app')
@section('title', 'MODA — New Season, New You')

@section('content')
{{-- HERO --}}
<section class="hero">
    @if($setting->banner_image)
    <img class="hero-bg" src="{{ asset('storage/' . $setting->banner_image) }}" alt="Banner">
    @else
    <div class="hero-bg" style="background:linear-gradient(135deg,#111 60%,#333);position:absolute;inset:0;opacity:1;"></div>
    @endif
    <div class="container hero-content py-5">
        <span style="font-family:'Poppins',sans-serif;font-size:0.72rem;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,255,255,0.6)">{{ date('Y') }} Collection</span>
        <h1 class="display-4 fw-black text-white mt-2 mb-3" style="font-weight:900;letter-spacing:-0.01em;max-width:600px;line-height:1.1">{{ $setting->banner_title }}</h1>
        <p class="text-white mb-4" style="opacity:0.8;max-width:440px;font-size:1rem">{{ $setting->banner_subtitle }}</p>
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('shop') }}" class="btn btn-light px-4 py-2" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.82rem;letter-spacing:.06em;text-transform:uppercase;border-radius:0;color:#000">Shop Now</a>
            <a href="{{ route('shop.category', 'women') }}" class="btn px-4 py-2" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.82rem;letter-spacing:.06em;text-transform:uppercase;border-radius:0;border:2px solid rgba(255,255,255,0.6);color:#fff">Women's Edit</a>
        </div>
    </div>
</section>

{{-- CATEGORY SHORTCUTS --}}
<section class="py-5 border-bottom">
    <div class="container">
        <div class="row g-3">
            @foreach([['men','Men','bi-person-standing'],['women','Women','bi-person'],['accessories','Accessories','bi-gem']] as [$slug,$label,$icon])
            <div class="col-md-4">
                <a href="{{ route('shop.category', $slug) }}" class="cat-box text-decoration-none">
                    <i class="bi {{ $icon }} cat-box-icon"></i>
                    <span class="cat-box-label">{{ $label }}</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- NEW ARRIVALS --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title">New Arrivals</h2>
                <p class="section-subtitle mb-0">Fresh styles just landed</p>
            </div>
            <a href="{{ route('shop') }}" class="btn btn-outline-dark" style="font-size:0.75rem;padding:0.4rem 1.2rem">View All</a>
        </div>
        <div class="row g-3">
            @forelse($newArrivals as $product)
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
                </div>
            </div>
            @empty
            <p class="text-muted">No products yet.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- FEATURED / BEST SELLERS --}}
@if($featured->isNotEmpty())
<section class="py-5 section-gray">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title">Best Sellers</h2>
                <p class="section-subtitle mb-0">Our most-loved pieces</p>
            </div>
            <a href="{{ route('shop') }}" class="btn btn-dark" style="font-size:0.75rem;padding:0.4rem 1.2rem">Shop All</a>
        </div>
        <div class="row g-3">
            @foreach($featured as $product)
            <div class="col-6 col-md-3">
                <div class="product-card">
                    <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                        <div class="img-wrap position-relative">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                            @if($product->stock === 0)
                            <span class="badge badge-out position-absolute top-0 start-0 m-2">Out of Stock</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <p class="card-title text-dark">{{ $product->name }}</p>
                            <span class="price">NPR {{ number_format($product->price) }}</span>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- BRAND STRIP --}}
<section class="py-4 border-top border-bottom">
    <div class="container">
        <div class="row g-3 text-center">
            @foreach(['Free Returns','Authentic Products','Secure Checkout','Fast Delivery'] as $item)
            <div class="col-6 col-md-3">
                <p class="mb-0" style="font-family:'Poppins',sans-serif;font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em">{{ $item }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
