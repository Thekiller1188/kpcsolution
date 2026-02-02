<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ShopController extends Controller
{
    public function index(\Illuminate\Http\Request $request, $slug = null)
    {
        $type = $request->input('type', 'all'); // all, products, bundles
        $categoryName = null;
        $category = null;

        if ($slug) {
            $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
            $categoryName = $category->name;
        }

        $itemsData = collect();
        $total = 0;
        $perPage = 12;
        $page = $request->input('page', 1);

        if ($type === 'bundles' || $type === 'all') {
            $bundleQuery = \App\Models\Bundle::where('is_active', true)->with('products');
            
            // Apply common filters to bundles
            if ($request->filled('search')) {
                $searchTerm = $request->input('search');
                $bundleQuery->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%")
                      ->orWhere('description', 'like', "%{$searchTerm}%");
                });
            }

            if ($request->filled('min_price')) {
                $bundleQuery->where('bundle_price', '>=', $request->input('min_price'));
            }
            if ($request->filled('max_price')) {
                $bundleQuery->where('bundle_price', '<=', $request->input('max_price'));
            }

            // If a category is selected, we might want to only show bundles containing products of that category
            // But for "all" view (not category specific), we show all active bundles
            if ($category) {
                $bundleQuery->whereHas('products', function($q) use ($category) {
                    if ($category->parent_id === null) {
                        $categoryIds = $category->children()->pluck('id')->push($category->id);
                        $q->whereIn('category_id', $categoryIds);
                    } else {
                        $q->where('category_id', $category->id);
                    }
                });
            }

            $bundles = $bundleQuery->get()->map(function ($bundle) {
                $bundleArray = $bundle->toArray();
                $bundleArray['original_total'] = $bundle->getOriginalTotalPrice();
                $bundleArray['savings'] = $bundle->getSavingsAmount();
                $bundleArray['savings_percentage'] = $bundle->getSavingsPercentage();
                $bundleArray['is_bundle'] = true;
                $bundleArray['price'] = (float)$bundle->bundle_price;
                $bundleArray['created_at_timestamp'] = $bundle->created_at->timestamp;
                return $bundleArray;
            });

            $itemsData = $itemsData->merge($bundles);
        }

        if ($type === 'products' || $type === 'all') {
            $productQuery = \App\Models\Product::query();

            // Category Filter
            if ($category) {
                if ($category->parent_id === null) {
                    $categoryIds = $category->children()->pluck('id')->push($category->id);
                    $productQuery->whereIn('category_id', $categoryIds);
                } else {
                    $productQuery->where('category_id', $category->id);
                }
            }

            // Price Filter
            if ($request->filled('min_price')) {
                $productQuery->where('price', '>=', $request->input('min_price'));
            }
            if ($request->filled('max_price')) {
                $productQuery->where('price', '<=', $request->input('max_price'));
            }

            // Search Filter
            if ($request->filled('search')) {
                $searchTerm = $request->input('search');
                $productQuery->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%")
                      ->orWhere('brand', 'like', "%{$searchTerm}%")
                      ->orWhere('description', 'like', "%{$searchTerm}%");
                });
            }

            // Brand Filter
            if ($request->filled('brands')) {
                 $brands = explode(',', $request->input('brands'));
                 $productQuery->whereIn('brand', $brands);
            }

            // Availability Filter
            if ($request->filled('stock_status')) {
                if ($request->input('stock_status') === 'in_stock') $productQuery->where('stock', '>', 0);
                elseif ($request->input('stock_status') === 'out_of_stock') $productQuery->where('stock', '=', 0);
            }

            $products = $productQuery->get()->map(function ($product) {
                $productArray = $product->toArray();
                $productArray['final_price'] = $product->getFinalPrice();
                $productArray['has_active_discount'] = $product->hasActiveDiscount();
                $productArray['is_bundle'] = false;
                $productArray['price'] = (float)$productArray['final_price'];
                $productArray['created_at_timestamp'] = $product->created_at->timestamp;
                return $productArray;
            });

            $itemsData = $itemsData->merge($products);
        }

        // Sorting the unified collection
        $sort = $request->input('sort', 'newest');
        if ($sort === 'price_asc') {
            $itemsData = $itemsData->sortBy('price');
        } elseif ($sort === 'price_desc') {
            $itemsData = $itemsData->sortByDesc('price');
        } else {
            $itemsData = $itemsData->sortByDesc('created_at_timestamp');
        }

        // Manual Pagination
        $total = $itemsData->count();
        $paginatedItems = $itemsData->forPage($page, $perPage)->values();
        
        $paginator = new LengthAwarePaginator(
            $paginatedItems,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return \Inertia\Inertia::render('Shop/Index', [
            'products' => $paginatedItems, 
            'links' => $paginator->linkCollection(),
            'meta' => [
                 'current_page' => $paginator->currentPage(),
                 'last_page' => $paginator->lastPage(),
                 'total' => $paginator->total()
            ],
            'categoryName' => $categoryName,
            'filters' => $request->only(['min_price', 'max_price', 'sort', 'brands', 'stock_status', 'type', 'search']),
            'available_brands' => \App\Models\Product::select('brand')->distinct()->pluck('brand')
        ]);
    }

    public function show($slug)
    {
        $product = \App\Models\Product::where('slug', $slug)->with('category')->firstOrFail();

        $userRating = null;
        $inWishlist = false;
        if (auth()->check()) {
            $existingRating = \App\Models\ProductRating::where('product_id', $product->id)
                ->where('user_id', auth()->id())
                ->first();
            $userRating = $existingRating ? $existingRating->rating : 0;
            $inWishlist = \App\Models\Wishlist::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->exists();
        }
        
        $product->final_price = $product->getFinalPrice();
        $product->has_active_discount = $product->hasActiveDiscount();

        $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $additionalProducts = \App\Models\Product::where('brand', $product->brand)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->inRandomOrder()
                ->take(4 - $relatedProducts->count())
                ->get();

            $relatedProducts = $relatedProducts->merge($additionalProducts);
        }

        return \Inertia\Inertia::render('Shop/Show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'userRating' => $userRating,
            'inWishlist' => $inWishlist
        ]);
    }

    public function showBundle($slug)
    {
        $bundle = \App\Models\Bundle::where('slug', $slug)
            ->where('is_active', true)
            ->with('products')
            ->firstOrFail();

        $bundleData = $bundle->toArray();
        $bundleData['original_total'] = $bundle->getOriginalTotalPrice();
        $bundleData['savings'] = $bundle->getSavingsAmount();
        $bundleData['savings_percentage'] = $bundle->getSavingsPercentage();
        $bundleData['available_stock'] = $bundle->getAvailableStock();

        return \Inertia\Inertia::render('Shop/Bundle/Show', [
            'bundle' => $bundleData
        ]);
    }
}
