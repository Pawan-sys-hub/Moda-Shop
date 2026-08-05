<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'transaction_uuid', 'total_amount',
        'shipping_name', 'shipping_email', 'shipping_phone', 'shipping_address',
        'payment_method', 'payment_status', 'order_status',
        'shipping_method_id', 'tracking_number', 'delivery_status',
        'order_status_ext', 'coupon_id', 'discount_amount',
    ];

    protected function casts(): array
    {
        return [
            'total_amount'    => 'decimal:2',
            'discount_amount' => 'decimal:2',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shippingMethod()
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    public function statusUpdates()
    {
        return $this->hasMany(OrderStatusUpdate::class)->orderBy('created_at', 'asc');
    }

    public function latestStatus()
    {
        return $this->hasOne(OrderStatusUpdate::class)->latestOfMany('created_at');
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function returnRequests()
    {
        return $this->hasMany(ReturnRequest::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function getFormattedIdAttribute(): string
    {
        return 'MOD' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getEffectiveStatusAttribute(): string
    {
        return $this->order_status_ext ?? $this->order_status;
    }

    /**
     * Ordered list of all possible tracking steps.
     */
    public static function trackingSteps(): array
    {
        return [
            'placed', 'confirmed', 'processing',
            'shipped', 'out_for_delivery', 'delivered',
        ];
    }
}
