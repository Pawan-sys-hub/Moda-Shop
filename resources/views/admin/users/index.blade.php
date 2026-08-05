@extends('layouts.admin')
@section('title', 'Customers')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="font-size:1rem;font-weight:700;margin:0">All Customers</h2>
    <span class="text-muted" style="font-size:0.82rem">{{ $users->total() }} customers</span>
</div>

<div class="stat-card p-0" style="overflow:hidden">
    @if($users->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-people" style="font-size:2.5rem;opacity:.2;display:block;margin-bottom:1rem"></i>
        <p style="font-size:0.9rem">No customers yet.</p>
    </div>
    @else
    <table class="table admin-table mb-0">
        <thead>
            <tr>
                <th class="ps-3">Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Orders</th>
                <th>Joined</th>
                <th class="pe-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td class="ps-3 fw-medium">{{ $user->name }}</td>
                <td style="color:#666">{{ $user->email }}</td>
                <td style="color:#666">{{ $user->phone ?? '—' }}</td>
                <td>
                    <span class="badge bg-dark" style="font-size:0.7rem;font-family:'Poppins',sans-serif">{{ $user->orders_count }}</span>
                </td>
                <td style="color:#666">{{ $user->created_at->format('d M Y') }}</td>
                <td class="pe-3">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.show', $user) }}" class="btn-sm-outline">View</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm-dark" onclick="return confirm('Delete user {{ addslashes($user->name) }}? This cannot be undone.')" style="background:#c8102e;border-color:#c8102e">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-3">{{ $users->links() }}</div>
    @endif
</div>
@endsection
