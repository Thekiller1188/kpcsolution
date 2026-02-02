<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $sections = \App\Models\HomepageSection::where('is_active', true)
        ->with('promotion')
        ->orderBy('order')
        ->get();
        
    // Prepare products for each section that needs them
    $sectionsWithProducts = $sections->map(function($section) {
        $sectionArray = $section->toArray();
        
        if ($section->type === 'product_list') {
            $query = \App\Models\Product::query();
            
            $data = is_array($section->data) ? $section->data : [];
            
            if (!empty($data['category_id'])) {
                $query->where('category_id', $data['category_id']);
            }
            
            if (!empty($data['max_price'])) {
                $query->where('price', '<=', $data['max_price']);
            }
            
            if (!empty($data['on_sale_only']) && $data['on_sale_only'] == true) {
                // Filter products with active discount campaigns
                $query->whereHas('campaigns', function ($q) {
                    $q->where('is_active', true)
                        ->where('starts_at', '<=', now())
                        ->where('ends_at', '>=', now());
                });
            }
            
            $limit = $data['product_limit'] ?? 4;
            $products = $query->take($limit)->get();
            
            // Add discount information to each product
            $sectionArray['filtered_products'] = $products->map(function($product) {
                $productArray = $product->toArray();
                $productArray['final_price'] = $product->getFinalPrice();
                $productArray['has_active_discount'] = $product->hasActiveDiscount();
                return $productArray;
            })->toArray();
        }
        
        // Load bundles for bundle_list sections
        if ($section->type === 'bundle_list') {
            $data = is_array($section->data) ? $section->data : [];
            $bundleQuery = \App\Models\Bundle::where('is_active', true)->with('products');
            
            // If specific bundles selected, load only those
            if (!empty($data['bundle_ids']) && is_array($data['bundle_ids'])) {
                $bundleQuery->whereIn('id', $data['bundle_ids']);
            } else {
                // Otherwise load all active bundles with limit
                $limit = $data['bundle_limit'] ?? 4;
                $bundleQuery->take($limit);
            }
            
            $bundles = $bundleQuery->get();
            
            $sectionArray['bundles'] = $bundles->map(function($bundle) {
                $bundleArray = $bundle->toArray();
                $bundleArray['original_total'] = $bundle->getOriginalTotalPrice();
                $bundleArray['savings'] = $bundle->getSavingsAmount();
                $bundleArray['savings_percentage'] = $bundle->getSavingsPercentage();
                return $bundleArray;
            })->toArray();
        }
        
        // Load selected promotions for hero slider
        if ($section->type === 'hero_slider' && !empty($section->data['promotion_ids'])) {
            $sectionArray['selected_promotions'] = \App\Models\Promotion::whereIn('id', $section->data['promotion_ids'])
                ->where('is_active', true)
                ->get()
                ->toArray();
        }
        
        // Load custom categories for category grid
        if ($section->type === 'category_grid' && !empty($section->data['category_mode']) && $section->data['category_mode'] === 'custom' && !empty($section->data['selected_category_ids'])) {
            $sectionArray['custom_categories'] = \App\Models\Category::whereIn('id', $section->data['selected_category_ids'])
                ->get()
                ->toArray();
        }
        
        return $sectionArray;
    });
        
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'sections' => $sectionsWithProducts,
        'homepageCategories' => \App\Models\Category::whereNotNull('parent_id')->get(),
        'featuredProducts' => \App\Models\Product::where('is_featured', true)->take(4)->get()->map(function($product) {
            $productArray = $product->toArray();
            $productArray['final_price'] = $product->getFinalPrice();
            $productArray['has_active_discount'] = $product->hasActiveDiscount();
            return $productArray;
        }),
        'promotions' => \App\Models\Promotion::where('is_active', true)->get(),
    ]);
});

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    
    $orders = auth()->user()->orders()->with('items.product')->latest()->get();
    
    return Inertia::render('Dashboard', [
        'orders' => $orders
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/checkout', [\App\Http\Controllers\Shop\CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [\App\Http\Controllers\Shop\CheckoutController::class, 'store'])->name('checkout.store');

    // Wishlist routes
    Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [\App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{id}', [\App\Http\Controllers\WishlistController::class, 'destroy'])->name('wishlist.destroy');
});

Route::get('/shop', [\App\Http\Controllers\ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{slug}', [\App\Http\Controllers\ShopController::class, 'index'])->name('shop.category');

Route::get('/product/{slug}', [\App\Http\Controllers\ShopController::class, 'show'])->name('shop.show');
Route::get('/bundles/{slug}', [\App\Http\Controllers\ShopController::class, 'showBundle'])->name('bundles.show');

Route::post('/product/{id}/rate', [\App\Http\Controllers\RatingController::class, 'store'])->middleware('auth')->name('product.rate');

Route::get('/cart', function () {
    return Inertia::render('Shop/Cart');
})->name('cart.index');

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'products_count' => \App\Models\Product::count(),
                'users_count' => \App\Models\User::where('role', 'customer')->count(),
                'orders_count' => \App\Models\Order::count(),
                'total_sales' => number_format(\App\Models\Order::sum('total_price'), 0, ',', ' ') . ' DA',
            ]
        ]);
    })->name('dashboard');

    Route::resource('promotions', \App\Http\Controllers\Admin\PromotionController::class);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Homepage Management
    Route::get('/homepage', [\App\Http\Controllers\Admin\HomepageController::class, 'index'])->name('homepage.index');
    Route::get('/homepage/create', [\App\Http\Controllers\Admin\HomepageController::class, 'create'])->name('homepage.create');
    Route::post('/homepage', [\App\Http\Controllers\Admin\HomepageController::class, 'store'])->name('homepage.store');
    Route::get('/homepage/{id}/edit', [\App\Http\Controllers\Admin\HomepageController::class, 'edit'])->name('homepage.edit');
    Route::put('/homepage/{id}', [\App\Http\Controllers\Admin\HomepageController::class, 'update'])->name('homepage.update');
    Route::delete('/homepage/{id}', [\App\Http\Controllers\Admin\HomepageController::class, 'destroy'])->name('homepage.destroy');
    Route::post('/homepage/reorder', [\App\Http\Controllers\Admin\HomepageController::class, 'updateOrder'])->name('homepage.reorder');
    Route::post('/homepage/{id}/toggle', [\App\Http\Controllers\Admin\HomepageController::class, 'toggleActive'])->name('homepage.toggle');

    // Orders Management
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{id}/tracking', [\App\Http\Controllers\Admin\OrderController::class, 'updateTracking'])->name('orders.tracking');
    
    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    
    // Discount Campaigns
    Route::resource('discount-campaigns', \App\Http\Controllers\Admin\DiscountCampaignController::class);
    
    // Bundles
    Route::resource('bundles', \App\Http\Controllers\Admin\BundleController::class);
    
    // Menu Management
    Route::get('/menu', [\App\Http\Controllers\Admin\MenuController::class, 'index'])->name('menu.index');
    Route::post('/menu', [\App\Http\Controllers\Admin\MenuController::class, 'update'])->name('menu.update');
});

require __DIR__.'/auth.php';
