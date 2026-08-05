@extends('layouts.admin')
@section('title', 'Edit Post')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Edit Post</h4>
    <a href="{{ route('admin.posts.index') }}" class="btn-sm-outline">← Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        @if($errors->any())
        <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Title *</label>
                    <input type="text" name="title" class="form-control rounded-0" value="{{ old('title', $post->title) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="is_published" class="form-select rounded-0">
                        <option value="0" {{ !$post->is_published ? 'selected' : '' }}>Draft</option>
                        <option value="1" {{ $post->is_published ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Excerpt</label>
                    <textarea name="excerpt" class="form-control rounded-0" rows="2">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Content *</label>
                    <div id="quillEditor" style="height:350px;border:1px solid #dee2e6;background:#fff">{!! old('content', $post->content) !!}</div>
                    <input type="hidden" name="content" id="contentInput">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Featured Image URL</label>
                    <input type="text" name="featured_image" class="form-control rounded-0" value="{{ old('featured_image', $post->featured_image) }}" placeholder="https://...">
                    @if($post->featured_image)
                    <img src="{{ $post->featured_image }}" class="mt-2" style="max-height:80px;border-radius:4px" alt="Featured image">
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Publish Date</label>
                    <input type="datetime-local" name="published_at" class="form-control rounded-0"
                        value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-dark rounded-0">Update Post</button>
                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger rounded-0" onclick="return confirm('Delete this post?')">Delete</button>
                    </form>
                </div>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
@endpush
@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
const quill = new Quill('#quillEditor', { theme: 'snow', modules: { toolbar: [
    ['bold','italic','underline','strike'],
    [{ 'header': [1,2,3,false] }],
    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
    ['link','image','blockquote'],
    ['clean']
]}});
quill.root.innerHTML = document.getElementById('quillEditor').innerHTML;
document.querySelector('form').addEventListener('submit', () => {
    document.getElementById('contentInput').value = quill.root.innerHTML;
});
</script>
@endpush
@endsection
