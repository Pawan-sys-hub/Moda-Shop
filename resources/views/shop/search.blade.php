@extends('layouts.app')
@section('title', 'Search Results — MODA')

@section('content')
<div class="container py-5">

    {{-- Search Bar --}}
    <div class="row justify-content-center mb-5">
        <div class="col-lg-6">
            <form method="GET" action="{{ route('search') }}" class="d-flex gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Search products…"
                    class="form-control border-dark rounded-0"
                    style="font-size:0.9rem"
                    autofocus
                >
                <button type="submit" class="btn btn-dark rounded-0 px-4">Search</button>
            </form>
        </div>
    </div>

    {{-- Results header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title" style="font-size:1.2rem">
            @if($q)
                Search results for "<strong>{{ $q }}</strong>"
            @else
                All Products
            @endif
        </h1>
        @if($products->total() > 0)
        <p class="text-muted mb-0" style="font-size:0.85rem">{{ $products->total() }} product{{ $products->total() !== 1 ? 's' : '' }} found</p>
        @endif
    </div>

    @if($products->isEmpty())
    {{-- ===== NO RESULTS STATE ===== --}}
    <div class="text-center py-5">
        <div style="font-size:4rem;margin-bottom:1rem;opacity:.25">🔍</div>
        <h2 class="section-title mb-2" style="font-size:1.4rem">No products found</h2>
        <p class="text-muted mb-4" style="font-size:0.92rem">
            We couldn't find anything matching
            @if($q)
                "<strong>{{ $q }}</strong>".
            @else
                your search.
            @endif
            <br>Try a different keyword or browse our collections below.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('shop') }}" class="btn btn-dark rounded-0 px-4">Browse All Products</a>
            @if($q)
            <a href="{{ route('search') }}" class="btn btn-outline-dark rounded-0 px-4">Clear Search</a>
            @endif
        </div>

        {{-- Popular categories suggestion --}}
        <div class="mt-5">
            <p class="text-muted mb-3" style="font-size:0.82rem;text-transform:uppercase;letter-spacing:.1em">Or try browsing by category</p>
            <div class="d-flex gap-2 flex-wrap justify-content-center">
                @foreach(\App\Models\Category::take(6)->get() as $cat)
                <a href="{{ route('shop.category', $cat->slug) }}" class="btn btn-outline-dark btn-sm rounded-0">{{ $cat->name }}</a>
                @endforeach
            </div>
        </div>
    </div>
    {{-- ============================= --}}

    @else
    {{-- Products Grid --}}
    <div class="row g-3">
        @foreach($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                    <div class="img-wrap position-relative">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                        @if($product->stock === 0)
                        <span class="badge badge-out position-absolute top-0 start-0 m-2">Out of Stock</span>
                        @elseif(isset($setting) && $setting->site_discount_percent > 0)
                        <span class="badge badge-sale position-absolute top-0 start-0 m-2">{{ $setting->site_discount_percent }}% OFF</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <p class="card-title text-dark">{{ $product->name }}</p>
                        <div class="d-flex align-items-center gap-2">
                            @if(isset($setting) && $setting->site_discount_percent > 0)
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
@endsection
