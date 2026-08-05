@extends('layouts.app')
@section('title', $category->name . ' — MODA')

@section('content')
<div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-5">
        <h1 class="section-title mb-0">{{ $category->name }}</h1>
        <span style="font-size:0.78rem;color:#888">{{ $products->total() }} pieces</span>
    </div>
    @if($products->isEmpty())
    <div class="empty-state">
        <i class="bi bi-bag-x d-block mb-3"></i>
        <p class="text-muted">No products in this category yet.</p>
    </div>
    @else
    <div class="row g-3">
        @foreach($products as $product)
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
        @endforeach
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
    @endif
</div>
@endsection
