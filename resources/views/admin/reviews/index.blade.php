@extends('layouts.admin')

@section('title', 'Reviews — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Reviews Moderation</h4>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>User</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                <tr>
                    <td class="fw-bold small">{{ $review->product->name ?? '—' }}</td>
                    <td class="small">{{ $review->user->name ?? '—' }}</td>
                    <td class="text-warning">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5-$review->rating) }}</td>
                    <td class="small" style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $review->comment }}</td>
                    <td>
                        @if($review->deleted_at)
                            <span class="badge bg-secondary">Deleted</span>
                        @elseif($review->is_approved)
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $review->created_at->format('M d') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            @if(!$review->is_approved && !$review->deleted_at)
                            <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                                @csrf <button class="btn btn-success btn-sm">Approve</button>
                            </form>
                            @endif
                            @if($review->is_approved)
                            <form method="POST" action="{{ route('admin.reviews.hide', $review) }}">
                                @csrf <button class="btn btn-warning btn-sm">Hide</button>
                            </form>
                            @endif
                            @if(!$review->deleted_at)
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Permanently delete this review?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No reviews found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
