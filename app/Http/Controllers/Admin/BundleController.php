<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BundleController extends Controller
{
    public function index()
    {
        $bundles = Bundle::withCount('products')
            ->with('products')
            ->latest()
            ->paginate(15);

        return \Inertia\Inertia::render('Admin/Bundles/Index', [
            'bundles' => $bundles->through(function ($bundle) {
                return [
                    'id' => $bundle->id,
                    'name' => $bundle->name,
                    'slug' => $bundle->slug,
                    'bundle_price' => $bundle->bundle_price,
                    'original_total' => $bundle->getOriginalTotalPrice(),
                    'savings' => $bundle->getSavingsAmount(),
                    'savings_percentage' => $bundle->getSavingsPercentage(),
                    'products_count' => $bundle->products_count,
                    'is_active' => $bundle->is_active,
                    'created_at' => $bundle->created_at
                ];
            })
        ]);
    }

    public function create()
    {
        $products = Product::select('id', 'name', 'price', 'brand', 'images', 'stock')
            ->orderBy('name')
            ->get();

        return \Inertia\Inertia::render('Admin/Bundles/Create', [
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bundle_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'product_ids' => 'required|array|min:2',
            'product_ids.*' => 'exists:products,id'
        ]);

        $bundle = Bundle::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'bundle_price' => $validated['bundle_price'],
            'description' => $validated['description'] ?? null,
            'is_active' => true
        ]);

        // Attach products with order
        foreach ($validated['product_ids'] as $index => $productId) {
            $bundle->products()->attach($productId, ['order' => $index]);
        }

        return redirect()->route('admin.bundles.index')
            ->with('success', 'Bundle créé avec succès!');
    }

    public function edit($id)
    {
        $bundle = Bundle::with('products')->findOrFail($id);
        $products = Product::select('id', 'name', 'price', 'brand', 'images', 'stock')
            ->orderBy('name')
            ->get();

        return \Inertia\Inertia::render('Admin/Bundles/Edit', [
            'bundle' => $bundle,
            'products' => $products
        ]);
    }

    public function update(Request $request, $id)
    {
        $bundle = Bundle::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bundle_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'product_ids' => 'required|array|min:2',
            'product_ids.*' => 'exists:products,id',
            'is_active' => 'boolean'
        ]);

        $bundle->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'bundle_price' => $validated['bundle_price'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? $bundle->is_active
        ]);

        // Sync products with order
        $syncData = [];
        foreach ($validated['product_ids'] as $index => $productId) {
            $syncData[$productId] = ['order' => $index];
        }
        $bundle->products()->sync($syncData);

        return redirect()->route('admin.bundles.index')
            ->with('success', 'Bundle mis à jour avec succès!');
    }

    public function destroy($id)
    {
        $bundle = Bundle::findOrFail($id);
        $bundle->delete();

        return back()->with('success', 'Bundle supprimé avec succès!');
    }
}
