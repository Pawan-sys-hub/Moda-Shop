@extends('layouts.admin')

@section('title', 'Inventory — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Inventory Management</h4>
    <div class="d-flex gap-2">
        @foreach(['all'=>'All','low'=>'Low Stock','out'=>'Out of Stock'] as $key=>$label)
        <a href="?filter={{ $key }}" class="btn btn-sm rounded-0 {{ ($filter??'all')===$key ? 'btn-dark' : 'btn-outline-dark' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>Product</th><th>Category</th><th>Stock</th><th>Threshold</th><th>Status</th><th>Adjust</th><th>History</th></tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="fw-bold small">{{ $product->name }}</td>
                    <td class="small text-muted">{{ $product->category->name ?? '—' }}</td>
                    <td class="fw-bold {{ $product->stock == 0 ? 'text-danger' : ($product->isLowStock() ? 'text-warning' : 'text-success') }}">
                        {{ $product->stock }}
                    </td>
                    <td class="small text-muted">{{ $product->low_stock_threshold }}</td>
                    <td>
                        @if($product->stock == 0)
                            <span class="badge bg-danger">Out of Stock</span>
                        @elseif($product->isLowStock())
                            <span class="badge bg-warning text-dark">Low Stock</span>
                        @else
                            <span class="badge bg-success">In Stock</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.inventory.adjust', $product) }}" class="d-flex gap-1">
                            @csrf
                            <input type="number" name="change_qty" class="form-control form-control-sm rounded-0" style="width:70px;" placeholder="±qty" required>
                            <input type="text" name="note" class="form-control form-control-sm rounded-0" style="width:120px;" placeholder="Note">
                            <button class="btn btn-sm btn-dark rounded-0">Apply</button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('admin.inventory.history', $product) }}" class="btn btn-sm btn-outline-dark rounded-0">History</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
