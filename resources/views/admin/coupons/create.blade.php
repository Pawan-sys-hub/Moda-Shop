@extends('layouts.admin')

@section('title', 'Create Coupon — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Create Coupon</h4>
    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-dark btn-sm rounded-0">← Back</a>
</div>

<div class="card border-0 shadow-sm p-4">
    <form method="POST" action="{{ route('admin.coupons.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold small">Code <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control rounded-0 text-uppercase" value="{{ old('code') }}" required style="text-transform:uppercase;">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">Type <span class="text-danger">*</span></label>
                <select name="type" class="form-select rounded-0" required>
                    <option value="percentage" {{ old('type')==='percentage'?'selected':'' }}>Percentage (%)</option>
                    <option value="fixed" {{ old('type')==='fixed'?'selected':'' }}>Fixed Amount (Rs.)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Value <span class="text-danger">*</span></label>
                <input type="number" name="value" step="0.01" class="form-control rounded-0" value="{{ old('value') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Min Order Amount</label>
                <input type="number" name="min_order_amount" step="0.01" class="form-control rounded-0" value="{{ old('min_order_amount') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Max Discount</label>
                <input type="number" name="max_discount" step="0.01" class="form-control rounded-0" value="{{ old('max_discount') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Starts At</label>
                <input type="datetime-local" name="starts_at" class="form-control rounded-0" value="{{ old('starts_at') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Expires At</label>
                <input type="datetime-local" name="ends_at" class="form-control rounded-0" value="{{ old('ends_at') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Usage Limit</label>
                <input type="number" name="usage_limit" class="form-control rounded-0" placeholder="Leave blank for unlimited" value="{{ old('usage_limit') }}">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active', '1') ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Active</label>
                </div>
            </div>
            <div class="col-12">
                <button class="btn btn-dark rounded-0 px-5">Create Coupon</button>
            </div>
        </div>
    </form>
</div>
@endsection
