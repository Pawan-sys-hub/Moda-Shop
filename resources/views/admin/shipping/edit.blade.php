@extends('layouts.admin')
@section('title', 'Edit Shipping Method')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Edit Shipping Method</h4>
    <a href="{{ route('admin.shipping.index') }}" class="btn-sm-outline">← Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        @if($errors->any())
        <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('admin.shipping.update', $shipping) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Method Name *</label>
                    <input type="text" name="name" class="form-control rounded-0" value="{{ old('name', $shipping->name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Cost (NPR) *</label>
                    <input type="number" name="cost" class="form-control rounded-0" value="{{ old('cost', $shipping->cost) }}" min="0" step="0.01" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Est. Days</label>
                    <input type="number" name="estimated_days" class="form-control rounded-0" value="{{ old('estimated_days', $shipping->estimated_days) }}" min="1">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" class="form-control rounded-0" rows="2">{{ old('description', $shipping->description) }}</textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active', $shipping->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="isActive">Active</label>
                    </div>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-dark rounded-0">Update</button>
                    <form method="POST" action="{{ route('admin.shipping.destroy', $shipping) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger rounded-0" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
