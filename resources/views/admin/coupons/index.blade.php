@extends('layouts.admin')

@section('title', 'Coupons — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Coupons</h4>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-dark btn-sm rounded-0">+ New Coupon</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Uses</th><th>Expires</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                <tr>
                    <td class="fw-bold">{{ $coupon->code }}</td>
                    <td class="small text-capitalize">{{ $coupon->type }}</td>
                    <td class="small">{{ $coupon->type === 'percentage' ? $coupon->value.'%' : 'Rs. '.number_format($coupon->value,2) }}</td>
                    <td class="small">{{ $coupon->min_order_amount ? 'Rs. '.number_format($coupon->min_order_amount,2) : '—' }}</td>
                    <td class="small">{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                    <td class="small text-muted">{{ $coupon->ends_at?->format('M d, Y') ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $coupon->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                        <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" onsubmit="return confirm('Delete this coupon?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No coupons yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $coupons->links() }}</div>
@endsection
