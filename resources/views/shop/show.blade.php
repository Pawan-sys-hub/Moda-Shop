@extends('layouts.app')
@section('title', $product->name . ' — MODA')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="font-size:0.78rem">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.category', $product->category->slug) }}" class="text-decoration-none text-dark">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        {{-- Image --}}
        <div class="col-md-6">
            <div style="background:#f5f5f5;aspect-ratio:4/5;overflow:hidden">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit:cover">
            </div>
        </div>

        {{-- Details --}}
        <div class="col-md-6">
            <p style="font-size:0.75rem;text-transform:uppercase;letter-spacing:.12em;color:#888;font-family:'Poppins',sans-serif;font-weight:600">{{ $product->category->name }}</p>
            <h1 class="section-title mb-3" style="font-size:1.6rem">{{ $product->name }}</h1>

            @if($setting->site_discount_percent > 0)
            <div class="d-flex align-items-center gap-3 mb-4">
                <span style="font-size:1.5rem;font-weight:700;font-family:'Poppins',sans-serif">NPR {{ number_format($product->getDiscountedPrice($setting->site_discount_percent)) }}</span>
                <span style="text-decoration:line-through;color:#888;font-size:1rem">NPR {{ number_format($product->price) }}</span>
                <span class="badge badge-sale">{{$setting->site_discount_percent}}% OFF</span>
            </div>
            @else
            <p style="font-size:1.5rem;font-weight:700;font-family:'Poppins',sans-serif;margin-bottom:1.5rem">NPR {{ number_format($product->price) }}</p>
            @endif

            @if($product->stock > 0)
            <p class="mb-4" style="font-size:0.82rem;color:#555">{{ $product->stock > 10 ? 'In Stock' : 'Only '.$product->stock.' left' }}</p>
            @else
            <p class="mb-4"><span class="badge badge-out">Out of Stock</span></p>
            @endif

            {{-- Size Selector --}}
            <div class="mb-4">
                <p style="font-family:'Poppins',sans-serif;font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.75rem">Select Size</p>
                <div class="d-flex gap-2" id="sizeGroup">
                    @foreach(['S','M','L','XL'] as $size)
                    <button type="button" class="size-btn {{ $size === 'M' ? 'active' : '' }}" onclick="selectSize(this, '{{ $size }}')">{{ $size }}</button>
                    @endforeach
                </div>
            </div>

            {{-- Add to Cart --}}
            @if($product->stock > 0)
            @auth
            <form method="POST" action="{{ route('cart.add') }}" class="mb-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="size" id="selectedSize" value="M">
                <div class="d-flex gap-2 mb-3">
                    <div style="display:flex;align-items:center;border:2px solid #000;width:120px">
                        <button type="button" onclick="changeQty(-1)" class="btn border-0 px-3" style="border-right:1px solid #000!important">−</button>
                        <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="{{ $product->stock }}" class="form-control border-0 text-center p-0 fw-bold" style="width:40px">
                        <button type="button" onclick="changeQty(1)" class="btn border-0 px-3" style="border-left:1px solid #000!important">+</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-3" style="font-size:0.85rem;letter-spacing:.08em">
                    <i class="bi bi-bag-plus me-2"></i>Add to Cart
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" class="btn btn-dark w-100 py-3" style="font-size:0.85rem;letter-spacing:.08em">Login to Purchase</a>
            @endauth
            @endif

            {{-- Wishlist --}}
            @auth
            <form method="POST" action="{{ route('wishlist.toggle', $product->id) }}" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-outline-dark w-100 py-2" style="font-size:0.82rem">
                    <i class="bi bi-heart me-2"></i>Add to Wishlist
                </button>
            </form>
            @endauth

            {{-- Description --}}
            @if($product->description)
            <div class="mt-4 pt-4 border-top">
                <p style="font-family:'Poppins',sans-serif;font-size:0.75rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;margin-bottom:.5rem">Description</p>
                <p style="font-size:0.9rem;color:#444;line-height:1.7">{{ $product->description }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Reviews Section --}}
    <div class="mt-5 pt-4 border-top">
        <div class="row">
            <div class="col-md-8">
                <h2 class="section-title mb-1" style="font-size:1.2rem">Customer Reviews</h2>
                @if($product->reviews()->approved()->count() > 0)
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span style="font-size:2.5rem;font-weight:700;font-family:'Poppins',sans-serif">{{ number_format($product->averageRating(), 1) }}</span>
                    <div>
                        <div class="text-warning" style="font-size:1.2rem">
                            @for($i=1;$i<=5;$i++)
                                @if($i <= round($product->averageRating())) ★ @else ☆ @endif
                            @endfor
                        </div>
                        <div class="text-muted small">{{ $product->reviewCount() }} {{ Str::plural('review', $product->reviewCount()) }}</div>
                    </div>
                </div>
                @endif

                {{-- Approved Reviews List --}}
                @forelse($reviews as $review)
                <div class="border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-warning mb-1">{{ str_repeat('★',$review->rating) }}{{ str_repeat('☆',5-$review->rating) }}</div>
                            <p class="mb-1" style="font-size:0.88rem">{{ $review->comment }}</p>
                            <small class="text-muted">{{ $review->user->name ?? 'Anonymous' }} · {{ $review->created_at->format('M d, Y') }}</small>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted" style="font-size:0.88rem">No reviews yet. Be the first!</p>
                @endforelse
                <div class="mt-3">{{ $reviews->links() }}</div>

                {{-- Review Form --}}
                @auth
                    @if($hasPurchased)
                    <div class="mt-4 border p-4">
                        <h5 class="fw-bold mb-3" style="font-family:'Poppins',sans-serif;font-size:0.95rem">Write a Review</h5>
                        @if(session('review_success'))<div class="alert alert-success rounded-0 py-2 mb-3" style="font-size:0.82rem">{{ session('review_success') }}</div>@endif
                        @if($errors->any())<div class="alert alert-danger rounded-0 py-2 mb-3" style="font-size:0.82rem">{{ $errors->first() }}</div>@endif
                        <form method="POST" action="{{ route('reviews.store') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Rating</label>
                                <div class="d-flex gap-2">
                                    @for($i=1;$i<=5;$i++)
                                    <label class="d-flex align-items-center gap-1" style="cursor:pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" {{ old('rating')==$i?'checked':'' }}> {{ $i }}★
                                    </label>
                                    @endfor
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Comment (optional)</label>
                                <textarea name="comment" class="form-control rounded-0" rows="3" placeholder="Share your experience...">{{ old('comment') }}</textarea>
                            </div>
                            <button class="btn btn-dark rounded-0" style="font-size:0.82rem;letter-spacing:.05em">Submit Review</button>
                        </form>
                    </div>
                    @else
                    <div class="mt-4 p-3 border" style="font-size:0.85rem;color:#666">
                        <i class="bi bi-info-circle me-1"></i> Only verified purchasers can leave a review.
                    </div>
                    @endif
                @else
                <div class="mt-4 p-3 border" style="font-size:0.85rem;color:#666">
                    <a href="{{ route('login') }}" class="text-dark fw-bold">Login</a> to leave a review.
                </div>
                @endauth
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($related->isNotEmpty())
    <div class="mt-5 pt-4 border-top">
        <h2 class="section-title mb-4">You May Also Like</h2>
        <div class="row g-3">
            @foreach($related as $rel)
            <div class="col-6 col-md-3">
                <div class="product-card">
                    <a href="{{ route('product.show', $rel->slug) }}" class="text-decoration-none">
                        <div class="img-wrap">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" loading="lazy">
                        </div>
                        <div class="card-body">
                            <p class="card-title text-dark">{{ $rel->name }}</p>
                            <span class="price">NPR {{ number_format($rel->price) }}</span>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function selectSize(btn, size) {
    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('selectedSize').value = size;
}
function changeQty(delta) {
    const input = document.getElementById('qtyInput');
    const newVal = Math.max(1, Math.min({{ $product->stock }}, parseInt(input.value) + delta));
    input.value = newVal;
}
</script>
@endpush
@endsection
