@extends('layouts.admin')
@section('title', 'Settings')
@section('content')

<div class="stat-card" style="max-width:680px">
    <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem">Site Settings</h2>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @if($errors->any())
        <div class="alert alert-danger rounded-0">{{ $errors->first() }}</div>
        @endif

        <div class="mb-4 pb-4 border-bottom">
            <p style="font-family:'Poppins',sans-serif;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#888;margin-bottom:1rem">Hero Banner</p>
            <div class="mb-3">
                <label class="form-label">Banner Title *</label>
                <input type="text" name="banner_title" class="form-control border-dark" value="{{ old('banner_title', $setting->banner_title) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Banner Subtitle</label>
                <input type="text" name="banner_subtitle" class="form-control border-dark" value="{{ old('banner_subtitle', $setting->banner_subtitle) }}" placeholder="Tagline below the title">
            </div>
            <div class="mb-3">
                <label class="form-label">Banner Image</label>
                @if($setting->banner_image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $setting->banner_image) }}" alt="Banner" style="height:80px;border:1px solid #e0e0e0">
                    <small class="text-muted ms-2">Current banner</small>
                </div>
                @endif
                <input type="file" name="banner_image" class="form-control border-dark" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">JPG, PNG or WebP. Max 4MB. Leave blank to keep current.</small>
            </div>
        </div>

        <div class="mb-4">
            <p style="font-family:'Poppins',sans-serif;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#888;margin-bottom:1rem">Promotions</p>
            <div class="mb-3">
                <label class="form-label">Site-Wide Discount (%)</label>
                <input type="number" name="site_discount_percent" class="form-control border-dark" value="{{ old('site_discount_percent', $setting->site_discount_percent) }}" min="0" max="100" step="0.1" required style="max-width:180px">
                <small class="text-muted">Set to 0 to disable discount badges. Applied to all product prices.</small>
            </div>
        </div>

        <button type="submit" class="btn-sm-dark" style="padding:0.6rem 1.8rem;font-size:0.85rem">Save Settings</button>
    </form>
</div>
@endsection
