<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DiscountCampaign extends Model
{
    protected $fillable = [
        'name',
        'discount_type',
        'discount_value',
        'starts_at',
        'ends_at',
        'is_active'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'discount_value' => 'decimal:2'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'campaign_products', 'campaign_id', 'product_id');
    }

    // Check if campaign is currently active
    public function isCurrentlyActive()
    {
        $now = Carbon::now();
        return $this->is_active 
            && $this->starts_at <= $now 
            && $this->ends_at >= $now;
    }

    // Calculate discounted price for a given originalPrice
    public function calculateDiscountedPrice($originalPrice)
    {
        if ($this->discount_type === 'percentage') {
            return $originalPrice - ($originalPrice * ($this->discount_value / 100));
        } else {
            return max(0, $originalPrice - $this->discount_value);
        }
    }
}
