@extends('layouts.app')

@section('title', 'Blog — MODA')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="font-family:'Poppins',sans-serif;">MODA Journal</h1>
        <p class="text-muted">Style guides, trend reports, and fashion inspiration.</p>
    </div>

    <div class="row g-4">
        @forelse($posts as $post)
        <div class="col-md-4">
            <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark">
                @if($post->featured_image)
                <img src="{{ asset('storage/' . $post->featured_image) }}" class="w-100 mb-3" style="aspect-ratio:16/9;object-fit:cover;" alt="{{ $post->title }}">
                @else
                <div class="w-100 mb-3 bg-light d-flex align-items-center justify-content-center" style="aspect-ratio:16/9;">
                    <i class="bi bi-image text-muted fs-1"></i>
                </div>
                @endif
                <div class="text-muted small mb-1">{{ $post->published_at?->format('M d, Y') }}</div>
                <h5 class="fw-bold" style="font-family:'Poppins',sans-serif;">{{ $post->title }}</h5>
                <p class="text-muted small">{{ $post->excerpt_or_auto }}</p>
                <span style="font-size:0.8rem;font-weight:600;text-decoration:underline;">Read More →</span>
            </a>
        </div>
        @empty
        <div class="col-12 empty-state">
            <i class="bi bi-journal-text"></i>
            <p class="mt-3">No blog posts yet. Check back soon!</p>
        </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">{{ $posts->links() }}</div>
</div>
@endsection
