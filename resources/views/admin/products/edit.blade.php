@extends('layouts.admin')
@section('title', 'Edit Product')
@section('content')

<div class="mb-4">
    <a href="{{ route('admin.products.index') }}" class="btn-sm-outline">
        <i class="bi bi-arrow-left me-1"></i>Back to Products
    </a>
</div>

<div class="stat-card" style="max-width:700px">
    <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">Edit: {{ $product->name }}</h2>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @if($errors->any())
        <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
        @endif

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Product Name *</label>
                <input type="text" name="name" class="form-control border-dark" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Category *</label>
                <select name="category_id" class="form-select border-dark" required>
                    <option value="">Select…</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Price (NPR) *</label>
                <input type="number" name="price" class="form-control border-dark" value="{{ old('price', $product->price) }}" min="0" step="0.01" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Stock *</label>
                <input type="number" name="stock" class="form-control border-dark" value="{{ old('stock', $product->stock) }}" min="0" required>
            </div>
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0" for="description">Description</label>
                    @include('admin.products._ai-description-button')
                </div>
                <textarea name="description" id="description" class="form-control border-dark" rows="4">{{ old('description', $product->description) }}</textarea>
                <small id="aiDescMsg" role="status"></small>
            </div>
            <div class="col-12">
                <label class="form-label">Product Image</label>
                @if($product->image && $product->image !== 'products/placeholder.jpg')
                <div class="mb-2">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="height:80px;width:64px;object-fit:cover">
                    <small class="text-muted ms-2">Current image</small>
                </div>
                @endif
                <input type="file" name="image" class="form-control border-dark" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">Leave blank to keep current. JPG, PNG or WebP. Max 2MB.</small>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured" style="font-size:0.88rem">Mark as Featured / Best Seller</label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn-sm-dark" style="padding:0.6rem 1.6rem;font-size:0.85rem">Save Changes</button>
            <a href="{{ route('admin.products.index') }}" class="btn-sm-outline" style="padding:0.6rem 1.6rem;font-size:0.85rem">Cancel</a>
        </div>
    </form>
</div>
@endsection
