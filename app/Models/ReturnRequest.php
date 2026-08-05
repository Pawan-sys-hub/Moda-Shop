<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    protected $fillable = [
        'order_id', 'user_id', 'product_id',
        'quantity', 'reason', 'description', 'status',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'approved'  => '<span class="badge badge-success">Approved</span>',
            'rejected'  => '<span class="badge badge-danger">Rejected</span>',
            'completed' => '<span class="badge badge-info">Completed</span>',
            default     => '<span class="badge badge-warning">Pending</span>',
        };
    }
}
