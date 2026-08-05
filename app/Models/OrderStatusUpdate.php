<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusUpdate extends Model
{
    public $timestamps = false;

    protected $fillable = ['order_id', 'status', 'note', 'created_at'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Human-readable status label
    public function getLabelAttribute(): string
    {
        return match ($this->status) {
            'placed'           => 'Order Placed',
            'confirmed'        => 'Order Confirmed',
            'processing'       => 'Processing',
            'shipped'          => 'Shipped',
            'out_for_delivery' => 'Out for Delivery',
            'delivered'        => 'Delivered',
            'cancelled'        => 'Cancelled',
            'returned'         => 'Returned',
            default            => ucfirst($this->status),
        };
    }
}
