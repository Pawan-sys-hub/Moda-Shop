@extends('layouts.app')

@section('title', 'Track Your Order — MODA')

@section('content')
<div class="container py-5" style="max-width:700px;">
    <h1 class="fw-bold mb-2 text-center" style="font-family:'Poppins',sans-serif;">Track Your Order</h1>
    <p class="text-center text-muted mb-5">Enter your order number and email to track delivery status.</p>

    @if(session('error'))
    <div class="alert alert-danger rounded-0">{{ session('error') }}</div>
    @endif

    <div class="border p-4 p-md-5">
        <form method="POST" action="{{ route('track') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase" style="letter-spacing:.05em;">Order Number</label>
                <input type="text" name="order_number" class="form-control rounded-0 form-control-lg @error('order_number') is-invalid @enderror"
                    placeholder="e.g. MOD0001" value="{{ old('order_number') }}" required>
                @error('order_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold small text-uppercase" style="letter-spacing:.05em;">Email Address</label>
                <input type="email" name="email" class="form-control rounded-0 form-control-lg @error('email') is-invalid @enderror"
                    placeholder="Email used at checkout" value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button class="btn btn-dark rounded-0 w-100 py-3" style="font-family:'Poppins',sans-serif;font-weight:600;letter-spacing:.08em;text-transform:uppercase;">
                Track Order
            </button>
        </form>
    </div>
</div>
@endsection
