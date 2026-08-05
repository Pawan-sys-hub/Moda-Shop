@extends('layouts.admin')
@section('title', 'Products')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" action="{{ route('admin.products.index') }}" class="d-flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search products..." style="width:240px">
        <button type="submit" class="btn-sm-dark">Search</button>
        @if(request('search'))
        <a href="{{ route('admin.products.index') }}" class="btn-sm-outline">Clear</a>
        @endif
    </form>
    <a href="{{ route('admin.products.create') }}" class="btn-sm-dark">
        <i class="bi bi-plus-lg me-1"></i>New Product
    </a>
</div>

<div class="stat-card p-0" style="overflow:hidden">
    @if($products->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-box-seam" style="font-size:2.5rem;opacity:.2;display:block;margin-bottom:1rem"></i>
        <p style="font-size:0.9rem">No products found.</p>
    </div>
    @else
    <table class="table admin-table mb-0">
        <thead>
            <tr>
                <th class="ps-3">Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Featured</th>
                <th class="pe-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td class="ps-3" style="width:60px">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width:48px;height:60px;object-fit:cover;background:#f5f5f5">
                </td>
                <td class="fw-medium">{{ $product->name }}</td>
                <td style="color:#666">{{ $product->category->name }}</td>
                <td class="fw-bold">NPR {{ number_format($product->price) }}</td>
                <td>
                    <span class="{{ $product->stock < 5 ? 'text-danger fw-bold' : '' }}">{{ $product->stock }}</span>
                </td>
                <td>
                    @if($product->is_featured)
                    <span class="badge bg-dark" style="font-size:0.65rem;font-family:'Poppins',sans-serif">Yes</span>
                    @else
                    <span style="color:#aaa;font-size:0.85rem">—</span>
                    @endif
                </td>
                <td class="pe-3">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn-sm-outline">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-sm-dark" onclick="return confirm('Delete {{ addslashes($product->name) }}?')" style="background:#c8102e;border-color:#c8102e">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-3">{{ $products->links() }}</div>
    @endif
</div>
@endsection
