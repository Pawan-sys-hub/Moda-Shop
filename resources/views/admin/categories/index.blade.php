@extends('layouts.admin')
@section('title', 'Categories')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="font-size:1rem;font-weight:700;margin:0">All Categories</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn-sm-dark">
        <i class="bi bi-plus-lg me-1"></i>New Category
    </a>
</div>

<div class="stat-card p-0" style="overflow:hidden">
    @if($categories->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-tags" style="font-size:2.5rem;opacity:.2;display:block;margin-bottom:1rem"></i>
        <p style="font-size:0.9rem">No categories yet.</p>
    </div>
    @else
    <table class="table admin-table mb-0">
        <thead>
            <tr>
                <th class="ps-3">Name</th>
                <th>Slug</th>
                <th>Products</th>
                <th class="pe-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
            <tr>
                <td class="ps-3 fw-medium">{{ $cat->name }}</td>
                <td style="color:#888;font-size:0.82rem">{{ $cat->slug }}</td>
                <td>
                    <span class="badge bg-dark" style="font-size:0.7rem;font-family:'Poppins',sans-serif">{{ $cat->products_count }}</span>
                </td>
                <td class="pe-3">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn-sm-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm-dark" onclick="return confirm('Delete category {{ addslashes($cat->name) }}?')" style="background:#c8102e;border-color:#c8102e">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-3">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
