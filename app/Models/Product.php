<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'price', 'stock', 'image', 'is_featured',
        'meta_title', 'meta_description', 'low_stock_threshold',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'price'       => 'decimal:2',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function stockHistory()
    {
        return $this->hasMany(StockHistory::class)->latest('created_at');
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews()->approved()->avg('rating') ?? 0, 1);
    }

    public function getReviewCountAttribute(): int
    {
        return $this->reviews()->approved()->count();
    }

    public function isLowStock(): bool
    {
        return $this->stock <= ($this->low_stock_threshold ?? 5);
    }

    /**
     * Calculate effective price after store-wide discount.
     */
    public function getDiscountedPrice(?float $discountPercent = null): float
    {
        if (!$discountPercent) {
            return (float) $this->price;
        }
        return round($this->price * (1 - $discountPercent / 100), 2);
    }

    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return asset('images/placeholder.jpg');
        }

        // If image is already a full URL (online/external), use it directly
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        // If image path starts with 'images/' it lives directly in public/images/
        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        // Local storage file (public disk)
        $localPath = storage_path('app/public/' . $this->image);
        if (file_exists($localPath)) {
            return asset('storage/' . $this->image);
        }

        // Fallback to placeholder
        return asset('images/placeholder.jpg');
    }
}
