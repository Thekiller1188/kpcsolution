<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        Promotion::create([
            'title' => 'PROMO EXCLUSIVE SUR LES CLAVIERS',
            'subtitle' => 'JUSQU\'À -20%',
            'type' => 'homepage_banner',
            'is_active' => true,
            'link' => '/shop/claviers'
        ]);
        
        Promotion::create([
            'title' => 'END OF YEAR SALE',
            'subtitle' => 'Promotions Incroyables',
            'type' => 'hero_slider',
            'is_active' => true,
            'link' => '/shop'
        ]);
    }
}
