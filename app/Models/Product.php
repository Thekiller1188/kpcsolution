<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = [
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_exclusive' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function ratings()
    {
        return $this->hasMany(ProductRating::class);
    }

    public function campaigns()
    {
        return $this->belongsToMany(DiscountCampaign::class, 'campaign_products', 'product_id', 'campaign_id');
    }

    // Get the active discount campaign for this product
    public function getActiveCampaign()
    {
        return $this->campaigns()
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->first();
    }

    // Get the final price after discount
    public function getFinalPrice()
    {
        $campaign = $this->getActiveCampaign();
        
        if ($campaign) {
            return $campaign->calculateDiscountedPrice($this->price);
        }
        
        return $this->price;
    }

    // Check if product has active discount
    public function hasActiveDiscount()
    {
        return $this->getActiveCampaign() !== null;
    }

    public function bundles()
    {
        return $this->belongsToMany(Bundle::class, 'bundle_products')
            ->withPivot('order');
    }
}
