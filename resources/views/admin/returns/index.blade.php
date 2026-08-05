@extends('layouts.admin')

@section('title', 'Returns — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Return Requests</h4>
    <div class="d-flex gap-2">
        @foreach(['all','pending','approved','rejected','completed'] as $s)
        <a href="?status={{ $s }}" class="btn btn-sm rounded-0 {{ $status===$s ? 'btn-dark' : 'btn-outline-dark' }}">{{ ucfirst($s) }}</a>
        @endforeach
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>Order</th><th>Customer</th><th>Product</th><th>Qty</th><th>Reason</th><th>Status</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($returns as $return)
                <tr>
                    <td class="fw-bold small">{{ $return->order->formatted_id }}</td>
                    <td class="small">{{ $return->user->name }}</td>
                    <td class="small">{{ $return->product->name }}</td>
                    <td class="small">{{ $return->quantity }}</td>
                    <td class="small">{{ $return->reason }}</td>
                    <td><span class="badge rounded-0 text-uppercase {{ match($return->status) { 'approved'=>'bg-success', 'rejected'=>'bg-danger', 'completed'=>'bg-info', default=>'bg-warning text-dark' } }}" style="font-size:0.65rem;">{{ $return->status }}</span></td>
                    <td class="small text-muted">{{ $return->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            @if($return->status === 'pending')
                            <form method="POST" action="{{ route('admin.returns.approve', $return) }}">@csrf<button class="btn btn-success btn-sm">Approve</button></form>
                            <form method="POST" action="{{ route('admin.returns.reject', $return) }}">@csrf<button class="btn btn-danger btn-sm">Reject</button></form>
                            @elseif($return->status === 'approved')
                            <form method="POST" action="{{ route('admin.returns.complete', $return) }}">@csrf<button class="btn btn-info btn-sm">Complete</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No return requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $returns->links() }}</div>
@endsection
