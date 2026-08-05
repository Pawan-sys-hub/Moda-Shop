<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'min_order_amount', 'max_discount',
        'starts_at', 'ends_at', 'usage_limit', 'used_count', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active'        => 'boolean',
            'value'            => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount'     => 'decimal:2',
            'starts_at'        => 'datetime',
            'ends_at'          => 'datetime',
            'used_count'       => 'integer',
            'usage_limit'      => 'integer',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function users()
    {
        return $this->belongsToMany(User::class, 'coupon_user')->withPivot('used_at');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // ─── Validation Logic ────────────────────────────────────────────────────

    public function isValid(float $orderAmount, int $userId): bool
    {
        if (!$this->is_active) return false;

        $now = Carbon::now();
        if ($this->starts_at && $now->lt($this->starts_at)) return false;
        if ($this->ends_at   && $now->gt($this->ends_at))   return false;

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) return false;
        if ($this->min_order_amount !== null && $orderAmount < $this->min_order_amount) return false;

        // Per-user limit: one use per user
        if ($this->users()->where('user_id', $userId)->exists()) return false;

        return true;
    }

    public function calculateDiscount(float $orderAmount): float
    {
        if ($this->type === 'percentage') {
            $discount = $orderAmount * ($this->value / 100);
            if ($this->max_discount !== null) {
                $discount = min($discount, $this->max_discount);
            }
        } else {
            $discount = $this->value;
        }

        return min($discount, $orderAmount); // cannot exceed order total
    }
}
