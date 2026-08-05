<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'transaction_uuid', 'total_amount',
        'shipping_name', 'shipping_email', 'shipping_phone', 'shipping_address',
        'payment_method', 'payment_status', 'order_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedIdAttribute(): string
    {
        return 'MOD' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }
}
