@extends('layouts.admin')
@section('title', 'Shipping Methods')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Shipping Methods</h4>
    <a href="{{ route('admin.shipping.create') }}" class="btn-sm-dark">+ Add Method</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Cost</th>
                    <th>Est. Days</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($methods as $method)
                <tr>
                    <td class="fw-bold">{{ $method->name }}</td>
                    <td>NPR {{ number_format($method->cost) }}</td>
                    <td>{{ $method->estimated_days ?? '—' }} day(s)</td>
                    <td>
                        <span class="badge rounded-0 {{ $method->is_active ? 'bg-success' : 'bg-secondary' }}" style="font-size:0.65rem">
                            {{ $method->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.shipping.edit', $method) }}" class="btn btn-sm btn-outline-dark rounded-0">Edit</a>
                            <form method="POST" action="{{ route('admin.shipping.destroy', $method) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-0" onclick="return confirm('Delete this method?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No shipping methods added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
