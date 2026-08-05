@extends('layouts.admin')

@section('title', 'Create Post — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">New Blog Post</h4>
    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-dark btn-sm rounded-0">← Back</a>
</div>

<div class="card border-0 shadow-sm p-4">
    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-bold small">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control rounded-0 form-control-lg" value="{{ old('title') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">Featured Image</label>
                <input type="file" name="featured_image" class="form-control rounded-0" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">Publish Date</label>
                <input type="datetime-local" name="published_at" class="form-control rounded-0" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-bold small">Excerpt</label>
                <textarea name="excerpt" class="form-control rounded-0" rows="2" placeholder="Short summary (auto-generated if empty)">{{ old('excerpt') }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold small">Content <span class="text-danger">*</span></label>
                <!-- Quill WYSIWYG Editor -->
                <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
                <div id="editor" style="min-height:300px;background:#fff;">{{ old('content') }}</div>
                <input type="hidden" name="content" id="content">
                <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
                <script>
                    var quill = new Quill('#editor', { theme: 'snow' });
                    document.querySelector('form').addEventListener('submit', function() {
                        document.getElementById('content').value = quill.root.innerHTML;
                    });
                </script>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="isPublished" {{ old('is_published') ? 'checked':'' }}>
                    <label class="form-check-label" for="isPublished">Publish immediately</label>
                </div>
            </div>
            <div class="col-12">
                <button class="btn btn-dark rounded-0 px-5">Create Post</button>
            </div>
        </div>
    </form>
</div>
@endsection
