@extends('layouts.admin')
@section('title', 'Edit Category')
@section('content')

<div class="mb-4">
    <a href="{{ route('admin.categories.index') }}" class="btn-sm-outline">
        <i class="bi bi-arrow-left me-1"></i>Back to Categories
    </a>
</div>

<div class="stat-card" style="max-width:440px">
    <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">Edit: {{ $category->name }}</h2>
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf @method('PUT')
        @if($errors->any())
        <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
        @endif
        <div class="mb-4">
            <label class="form-label">Category Name *</label>
            <input type="text" name="name" class="form-control border-dark" value="{{ old('name', $category->name) }}" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn-sm-dark" style="padding:0.6rem 1.6rem;font-size:0.85rem">Save Changes</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-sm-outline" style="padding:0.6rem 1.6rem;font-size:0.85rem">Cancel</a>
        </div>
    </form>
</div>
@endsection
