<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountCampaign;
use App\Models\Product;
use Illuminate\Http\Request;

class DiscountCampaignController extends Controller
{
    public function index()
    {
        $campaigns = DiscountCampaign::withCount('products')
            ->latest()
            ->paginate(15);

        return \Inertia\Inertia::render('Admin/DiscountCampaigns/Index', [
            'campaigns' => $campaigns
        ]);
    }

    public function create()
    {
        $products = Product::select('id', 'name', 'price', 'brand')
            ->orderBy('name')
            ->get();

        return \Inertia\Inertia::render('Admin/DiscountCampaigns/Create', [
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id'
        ]);

        $campaign = DiscountCampaign::create([
            'name' => $validated['name'],
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_active' => true
        ]);

        $campaign->products()->attach($validated['product_ids']);

        return redirect()->route('admin.discount-campaigns.index')
            ->with('success', 'Campagne créée avec succès!');
    }

    public function edit($id)
    {
        $campaign = DiscountCampaign::with('products')->findOrFail($id);
        $products = Product::select('id', 'name', 'price', 'brand')
            ->orderBy('name')
            ->get();

        return \Inertia\Inertia::render('Admin/DiscountCampaigns/Edit', [
            'campaign' => $campaign,
            'products' => $products
        ]);
    }

    public function update(Request $request, $id)
    {
        $campaign = DiscountCampaign::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id',
            'is_active' => 'boolean'
        ]);

        $campaign->update([
            'name' => $validated['name'],
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_active' => $validated['is_active'] ?? $campaign->is_active
        ]);

        $campaign->products()->sync($validated['product_ids']);

        return redirect()->route('admin.discount-campaigns.index')
            ->with('success', 'Campagne mise à jour avec succès!');
    }

    public function destroy($id)
    {
        $campaign = DiscountCampaign::findOrFail($id);
        $campaign->delete();

        return back()->with('success', 'Campagne supprimée avec succès!');
    }
}
