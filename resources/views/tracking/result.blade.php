@extends('layouts.app')

@section('title', 'Order ' . $order->formatted_id . ' — Tracking')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold mb-0" style="font-family:'Poppins',sans-serif;">{{ $order->formatted_id }}</h1>
                    <div class="text-muted small">Placed {{ $order->created_at->format('M d, Y') }}</div>
                </div>
                <a href="{{ route('track.index') }}" class="btn btn-outline-dark btn-sm rounded-0">Track Another</a>
            </div>

            {{-- Progress Bar --}}
            @php
                $currentIndex = array_search($order->effective_status, $steps);
                if ($currentIndex === false) $currentIndex = 0;
            @endphp
            <div class="border p-4 mb-4">
                <h6 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">Delivery Progress</h6>
                <div class="position-relative mb-4">
                    <div class="progress rounded-0" style="height:4px;">
                        <div class="progress-bar bg-dark" style="width:{{ ($currentIndex / max(count($steps)-1,1)) * 100 }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        @foreach($steps as $i => $step)
                        <div class="text-center" style="width:{{ 100/count($steps) }}%;">
                            <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center mb-1
                                {{ $i <= $currentIndex ? 'bg-dark text-white' : 'bg-light border' }}"
                                style="width:28px;height:28px;font-size:0.75rem;">
                                @if($i < $currentIndex)
                                    <i class="bi bi-check"></i>
                                @else
                                    {{ $i + 1 }}
                                @endif
                            </div>
                            <div style="font-size:0.65rem;font-family:'Poppins',sans-serif;text-transform:uppercase;letter-spacing:.03em;">{{ str_replace('_',' ',$step) }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @if($order->tracking_number)
                <div class="border-top pt-3 mt-2">
                    <span class="text-muted small">Tracking #:</span>
                    <span class="fw-bold ms-2">{{ $order->tracking_number }}</span>
                </div>
                @endif
                @if($order->shippingMethod)
                <div class="small text-muted mt-1">
                    Estimated delivery: <strong>{{ $order->shippingMethod->estimated_days }} business days</strong> via {{ $order->shippingMethod->name }}
                </div>
                @endif
            </div>

            {{-- Status Timeline --}}
            <div class="border p-4 mb-4">
                <h6 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">Status Timeline</h6>
                @forelse($statuses as $status)
                <div class="d-flex gap-3 mb-3">
                    <div class="mt-1">
                        <div class="rounded-circle bg-dark" style="width:10px;height:10px;"></div>
                    </div>
                    <div>
                        <div class="fw-bold" style="font-size:0.9rem;">{{ $status->label }}</div>
                        @if($status->note) <div class="text-muted small">{{ $status->note }}</div> @endif
                        <div class="text-muted" style="font-size:0.75rem;">{{ $status->created_at->format('M d, Y \a\t h:i A') }}</div>
                    </div>
                </div>
                @empty
                <p class="text-muted small">No status updates yet.</p>
                @endforelse
            </div>

            {{-- Order Items --}}
            <div class="border p-4">
                <h6 class="fw-bold mb-4" style="font-family:'Poppins',sans-serif;">Items in This Order</h6>
                @foreach($order->items as $item)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ $item->product->image_url ?? asset('images/placeholder.jpg') }}" style="width:60px;height:70px;object-fit:cover;" alt="">
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:0.9rem;">{{ $item->product->name ?? 'Product' }}</div>
                        <div class="text-muted small">Qty: {{ $item->quantity }}</div>
                    </div>
                    <div class="fw-bold">Rs. {{ number_format($item->subtotal, 2) }}</div>
                </div>
                @endforeach
                <div class="border-top pt-3 text-end fw-bold">Total: Rs. {{ number_format($order->total_amount, 2) }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
