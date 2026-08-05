@extends('layouts.app')

@section('title', 'Request a Return — MODA')

@section('content')
<div class="container py-5" style="max-width:650px;">
    <h1 class="fw-bold mb-2" style="font-family:'Poppins',sans-serif;">Request a Return</h1>
    <p class="text-muted mb-4">Order <strong>{{ $order->formatted_id }}</strong> · Returns accepted within 30 days of purchase.</p>

    @if(session('error'))
    <div class="alert alert-danger rounded-0">{{ session('error') }}</div>
    @endif

    <div class="border p-4">
        <form method="POST" action="{{ route('returns.store', $order) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase" style="letter-spacing:.05em;">Item to Return</label>
                <select name="product_id" class="form-select rounded-0" required>
                    <option value="">Select item...</option>
                    @foreach($items as $item)
                    <option value="{{ $item->product_id }}">{{ $item->product->name }} (Qty: {{ $item->quantity }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase" style="letter-spacing:.05em;">Quantity</label>
                <input type="number" name="quantity" class="form-control rounded-0" min="1" value="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small text-uppercase" style="letter-spacing:.05em;">Reason</label>
                <select name="reason" class="form-select rounded-0" required>
                    <option value="">Select reason...</option>
                    <option>Wrong size</option>
                    <option>Defective/damaged</option>
                    <option>Not as described</option>
                    <option>Changed mind</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold small text-uppercase" style="letter-spacing:.05em;">Description (optional)</label>
                <textarea name="description" class="form-control rounded-0" rows="3" placeholder="Provide additional details..."></textarea>
            </div>
            <button class="btn btn-dark rounded-0 w-100 py-3" style="font-family:'Poppins',sans-serif;font-weight:600;letter-spacing:.08em;text-transform:uppercase;">
                Submit Return Request
            </button>
        </form>
    </div>
</div>
@endsection
