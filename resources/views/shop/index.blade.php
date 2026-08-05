@extends('layouts.app')
@section('title', 'Shop All — MODA')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Filters Sidebar --}}
        <div class="col-lg-3 mb-4">
            <h2 class="section-title mb-4">Filter</h2>
            <form method="GET" action="{{ route('shop') }}">
                <div class="mb-4">
                    <p style="font-family:'Poppins',sans-serif;font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.75rem">Category</p>
                    <div class="d-flex flex-column gap-1">
                        <a href="{{ route('shop') }}" class="text-decoration-none text-dark" style="font-size:0.88rem">All Products</a>
                        @foreach($categories as $cat)
                        <a href="{{ route('shop') }}?category={{ $cat->slug }}{{ request('sort') ? '&sort='.request('sort') : '' }}"
                           class="text-decoration-none {{ request('category') == $cat->slug ? 'fw-bold' : 'text-muted' }}"
                           style="font-size:0.88rem">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                </div>
                <div class="mb-4">
                    <p style="font-family:'Poppins',sans-serif;font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.75rem">Sort By</p>
                    <select name="sort" class="form-select form-select-sm border-dark rounded-0" onchange="this.form.submit()">
                        <option value="">Newest</option>
                        <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Price: High to Low</option>
                    </select>
                    <input type="hidden" name="category" value="{{ request('category') }}">
                </div>
            </form>
        </div>

        {{-- Products Grid --}}
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title">Shop All</h2>
                <p class="text-muted mb-0" style="font-size:0.85rem">{{ $products->total() }} products</p>
            </div>

            @if($products->isEmpty())
            <div class="empty-state">
                <i class="bi bi-bag-x d-block mb-3"></i>
                <h3 class="section-title mb-2">No products found</h3>
                <p class="text-muted">Try a different category or filter.</p>
                <a href="{{ route('shop') }}" class="btn btn-dark mt-2">Clear Filters</a>
            </div>
            @else
            <div class="row g-3">
                @foreach($products as $product)
                <div class="col-6 col-md-4">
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
                                <p class="mb-0 mt-1" style="font-size:0.73rem;color:#888">{{ $product->category->name }}</p>
                            </div>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
