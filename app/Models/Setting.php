<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'id';
    public $incrementing = false;

    protected $fillable = [
        'id', 'banner_image', 'banner_title', 'banner_subtitle', 'site_discount_percent',
    ];

    public static function getSetting(): self
    {
        return self::firstOrCreate(['id' => 1], [
            'banner_title'    => 'New Season. New You.',
            'banner_subtitle' => 'Shop the latest in Men, Women & Accessories.',
            'site_discount_percent' => 0,
        ]);
    }
}
