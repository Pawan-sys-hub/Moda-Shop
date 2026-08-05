@extends('layouts.app')

@section('title', $post->title . ' — MODA Blog')
@section('meta_description', $post->excerpt_or_auto)

@section('content')
<article class="container py-5" style="max-width:800px;">
    <div class="mb-4">
        <a href="{{ route('blog.index') }}" class="text-muted small text-decoration-none">← Back to Blog</a>
    </div>

    @if($post->featured_image)
    <img src="{{ asset('storage/' . $post->featured_image) }}" class="w-100 mb-4 rounded-0" style="aspect-ratio:16/9;object-fit:cover;" alt="{{ $post->title }}">
    @endif

    <div class="text-muted small mb-2">{{ $post->published_at?->format('M d, Y') }} · By {{ $post->author->name }}</div>
    <h1 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">{{ $post->title }}</h1>

    <div class="post-content" style="line-height:1.9;font-size:1.05rem;">
        {!! nl2br(e($post->content)) !!}
    </div>

    @if($related->count())
    <hr class="my-5">
    <h5 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">More from the Journal</h5>
    <div class="row g-3">
        @foreach($related as $r)
        <div class="col-md-4">
            <a href="{{ route('blog.show', $r->slug) }}" class="text-decoration-none text-dark">
                <div class="fw-bold" style="font-size:0.9rem;">{{ $r->title }}</div>
                <div class="text-muted small">{{ $r->published_at?->format('M d, Y') }}</div>
            </a>
        </div>
        @endforeach
    </div>
    @endif
</article>
@endsection
