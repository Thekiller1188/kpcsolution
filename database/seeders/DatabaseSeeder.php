<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@ssjstore.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Standard User
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'client@ssjstore.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // Categories
        $mice = Category::create(['name' => 'Souris', 'slug' => 'souris', 'image_path' => 'categories/mice.png']);
        $keyboards = Category::create(['name' => 'Claviers', 'slug' => 'claviers', 'image_path' => 'categories/keyboards.png']);
        $headsets = Category::create(['name' => 'Casques', 'slug' => 'casques', 'image_path' => 'categories/headsets.png']);
        $mousepads = Category::create(['name' => 'Tapis de Souris', 'slug' => 'tapis-de-souris', 'image_path' => 'categories/mousepads.png']);

        // Products - Mice
        Product::create([
            'category_id' => $mice->id,
            'name' => 'Logitech G PRO X Superlight',
            'slug' => 'logitech-g-pro-x-superlight',
            'brand' => 'Logitech',
            'price' => 28000,
            'original_price' => 32000,
            'stock' => 10,
            'description' => 'La souris gaming la plus légère et rapide de Logitech.',
            'images' => ['products/gpro_superlight_1.png', 'products/gpro_superlight_2.png'],
            'is_featured' => true,
        ]);

        Product::create([
            'category_id' => $mice->id,
            'name' => 'Razer Viper V2 Pro',
            'slug' => 'razer-viper-v2-pro',
            'brand' => 'Razer',
            'price' => 29500,
            'stock' => 5,
            'description' => 'Souris esports ultra-légère.',
            'images' => ['products/viper_v2_1.png'],
            'is_featured' => true,
        ]);

        // Homepage Sections
        \App\Models\HomepageSection::create([
            'type' => 'hero_slider',
            'title' => 'Hero Slider',
            'order' => 1,
            'is_active' => true,
            'data' => [
                 'promotions' => [
                     [
                         'id' => 1,
                         'type' => 'hero_slider',
                         'title' => 'NOUVELLE COLLECTION GAMING 2026',
                         'subtitle' => 'Équipez-vous comme un pro',
                         'image_path' => 'hero/slider1.jpg',
                         'link' => '/shop/souris'
                     ],
                     [
                         'id' => 2,
                         'type' => 'hero_slider',
                         'title' => 'SOLDES D\'HIVER',
                         'subtitle' => 'Jusqu\'à -50%',
                         'image_path' => 'hero/slider2.jpg',
                         'link' => '/shop'
                     ]
                 ]
            ]
        ]);

        \App\Models\HomepageSection::create([
            'type' => 'category_grid',
            'title' => 'Catégories Populaires',
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\HomepageSection::create([
             'type' => 'product_list',
             'title' => 'Meilleures Offres',
             'order' => 3,
             'is_active' => true,
             'data' => ['query' => 'featured', 'count' => 4]
        ]);

        \App\Models\HomepageSection::create([
            'type' => 'banner',
            'title' => 'Promo Banner',
            'order' => 4,
            'is_active' => true,
            'data' => [
                'title' => 'IEMs & Audio',
                'subtitle' => 'Découvrez notre gamme audio',
                'image_path' => '/images/banner_iem.jpg',
                'link' => '/shop/casques'
            ]
        ]);
        
        \App\Models\HomepageSection::create([
            'type' => 'brand_ticker',
            'title' => 'Nos Marques',
            'order' => 5,
            'is_active' => true,
        ]);


        // Products - Keyboards
        Product::create([
            'category_id' => $keyboards->id,
            'name' => 'Wooting 60HE',
            'slug' => 'wooting-60he',
            'brand' => 'Wooting',
            'price' => 45000,
            'stock' => 2,
            'description' => 'Le clavier le plus rapide du monde avec switchs analogiques.',
            'images' => ['products/wooting.png'],
            'is_featured' => true,
            'is_exclusive' => true,
        ]);

        Product::create([
            'category_id' => $keyboards->id,
            'name' => 'Keychron Q1 Pro',
            'slug' => 'keychron-q1-pro-iso',
            'brand' => 'Keychron',
            'price' => 38000,
            'stock' => 8,
            'description' => 'Clavier mécanique custom sans fil QMK/VIA.',
            'images' => ['products/keychron_q1.png'],
        ]);
    }
}
