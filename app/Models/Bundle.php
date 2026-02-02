<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Bundle extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'bundle_price',
        'description',
        'is_active'
    ];

    protected $casts = [
        'bundle_price' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function products()
    {
        return $this->belongsToMany(Product::class, 'bundle_products')
            ->withPivot('order')
            ->orderBy('bundle_products.order');
    }

    // Calculate original total price (sum of base product prices, ignoring discounts)
    public function getOriginalTotalPrice()
    {
        return $this->products->sum('price');
    }

    // Calculate savings amount
    public function getSavingsAmount()
    {
        return $this->getOriginalTotalPrice() - $this->bundle_price;
    }

    // Calculate savings percentage
    public function getSavingsPercentage()
    {
        $originalTotal = $this->getOriginalTotalPrice();
        if ($originalTotal == 0) return 0;
        
        return round((($originalTotal - $this->bundle_price) / $originalTotal) * 100, 1);
    }

    // Check if bundle is available (all products in stock)
    public function isAvailable()
    {
        return $this->products->every(fn($product) => $product->stock > 0);
    }

    // Get minimum stock from all products
    public function getAvailableStock()
    {
        return $this->products->min('stock') ?? 0;
    }

    // Auto-generate slug from name
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($bundle) {
            if (empty($bundle->slug)) {
                $bundle->slug = Str::slug($bundle->name);
            }
        });
    }
}
