<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $fillable = ['type', 'title', 'order', 'is_active', 'data', 'promotion_id'];

    protected $casts = [
        'is_active' => 'boolean',
        'data' => 'array',
    ];

    public function promotion()
    {
        return $this->belongsTo(\App\Models\Promotion::class);
    }
}
