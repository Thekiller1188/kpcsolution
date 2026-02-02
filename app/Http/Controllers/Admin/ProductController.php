<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Product::with('category');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhereHas('category', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $products = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return \Inertia\Inertia::render('Admin/Products/Index', [
            'products' => $products,
            'filters' => $request->only('search')
        ]);
    }

    public function create()
    {
        return \Inertia\Inertia::render('Admin/Products/Create', [
            'categories' => \App\Models\Category::all()
        ]);
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:2048', // 2MB max
            'is_featured' => 'boolean',
            'is_exclusive' => 'boolean'
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // Store in 'products' directory in public disk
                $path = $image->store('products', 'public');
                $imagePaths[] = 'storage/' . $path; // Accessible via public/storage symlink
            }
        }

        \App\Models\Product::create([
            ...$validated,
            'images' => !empty($imagePaths) ? $imagePaths : null // Casts will handle JSON serialization
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produit créé avec succès.');
    }

    public function edit($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        return \Inertia\Inertia::render('Admin/Products/Edit', [
            'product' => $product,
            'categories' => \App\Models\Category::all()
        ]);
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        $product = \App\Models\Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|max:2048',
            'is_featured' => 'boolean',
            'is_exclusive' => 'boolean',
            'existing_images' => 'nullable|array' // For processing retained images
        ]);

        // Get existing images from request, not from validated array
        $imagePaths = $request->input('existing_images', []);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $imagePaths[] = 'storage/' . $path;
            }
        }

        // Remove existing_images from validated data before update
        unset($validated['existing_images']);

        $product->update([
            ...$validated,
            'images' => !empty($imagePaths) ? $imagePaths : null
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(Request $request, $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        
        // Set product_id to null in order_items (we have snapshots now)
        \DB::table('order_items')->where('product_id', $id)->update(['product_id' => null]);
        
        // Delete product images if they exist
        if (!empty($product->images)) {
            foreach ($product->images as $imagePath) {
                if (file_exists(public_path($imagePath))) {
                    unlink(public_path($imagePath));
                }
            }
        }
        
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produit supprimé.');
    }
}
