<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        return \Inertia\Inertia::render('Admin/Homepage/Index', [
            'sections' => \App\Models\HomepageSection::with('promotion')->orderBy('order')->get(),
            'availablePromotions' => \App\Models\Promotion::all()
        ]);
    }

    public function create()
    {
        return \Inertia\Inertia::render('Admin/Homepage/Create', [
            'promotions' => \App\Models\Promotion::all(),
            'categories' => \App\Models\Category::all(),
            'bundles' => \App\Models\Bundle::select('id', 'name', 'bundle_price')->where('is_active', true)->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:hero_slider,category_grid,product_list,bundle_list,banner,brand_ticker',
            'title' => 'nullable|string|max:255',
            'promotion_id' => 'nullable|exists:promotions,id',
            'config' => 'nullable|array',
            'config.category_id' => 'nullable|integer',
            'config.max_price' => 'nullable|numeric',
            'config.on_sale_only' => 'nullable|boolean',
            'config.product_limit' => 'nullable|integer',
            'config.brands' => 'nullable|string',
            'config.promotion_ids' => 'nullable|array',
            'config.promotion_ids.*' => 'integer',
            'config.category_mode' => 'nullable|string',
            'config.selected_category_ids' => 'nullable|array',
            'config.selected_category_ids.*' => 'integer',
            'config.bundle_ids' => 'nullable|array',
            'config.bundle_ids.*' => 'integer',
            'config.bundle_limit' => 'nullable|integer'
        ]);

        $maxOrder = \App\Models\HomepageSection::max('order') ?? 0;
        $validated['order'] = $maxOrder + 1;
        $validated['is_active'] = true;
        
        // Map config to data for database storage
        $validated['data'] = $validated['config'] ?? null;
        unset($validated['config']);

        $section = \App\Models\HomepageSection::create($validated);

        return redirect()->route('admin.homepage.index')->with('success', 'Section créée avec succès.');
    }

    public function edit($id)
    {
        $section = \App\Models\HomepageSection::findOrFail($id);
        return \Inertia\Inertia::render('Admin/Homepage/Edit', [
            'section' => $section,
            'promotions' => \App\Models\Promotion::all(),
            'categories' => \App\Models\Category::all(),
            'bundles' => \App\Models\Bundle::select('id', 'name', 'bundle_price')->where('is_active', true)->get()
        ]);
    }

    public function update(Request $request, $id)
    {
        $section = \App\Models\HomepageSection::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:hero_slider,category_grid,product_list,bundle_list,banner,brand_ticker',
            'title' => 'nullable|string|max:255',
            'promotion_id' => 'nullable|exists:promotions,id',
            'config' => 'nullable|array',
            'config.category_id' => 'nullable|integer',
            'config.max_price' => 'nullable|numeric',
            'config.on_sale_only' => 'nullable|boolean',
            'config.product_limit' => 'nullable|integer',
            'config.brands' => 'nullable|string',
            'config.promotion_ids' => 'nullable|array',
            'config.promotion_ids.*' => 'integer',
            'config.category_mode' => 'nullable|string',
            'config.selected_category_ids' => 'nullable|array',
            'config.selected_category_ids.*' => 'integer',
            'config.bundle_ids' => 'nullable|array',
            'config.bundle_ids.*' => 'integer',
            'config.bundle_limit' => 'nullable|integer'
        ]);
        
        // Map config to data for database storage
        $validated['data'] = $validated['config'] ?? null;
        unset($validated['config']);

        $section->update($validated);

        return redirect()->route('admin.homepage.index')->with('success', 'Section mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $section = \App\Models\HomepageSection::findOrFail($id);
        $section->delete();

        return redirect()->route('admin.homepage.index')->with('success', 'Section supprimée.');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'sections' => 'required|array',
            'sections.*.id' => 'required|exists:homepage_sections,id',
        ]);

        foreach ($request->sections as $index => $item) {
            \App\Models\HomepageSection::where('id', $item['id'])->update(['order' => $index + 1]);
        }

        return back();
    }

    public function toggleActive($id)
    {
        $section = \App\Models\HomepageSection::findOrFail($id);
        $section->update(['is_active' => !$section->is_active]);

        return back();
    }
}
