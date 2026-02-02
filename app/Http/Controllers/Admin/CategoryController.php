<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Category::with('parent')->withCount('products');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $categories = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return \Inertia\Inertia::render('Admin/Categories/Index', [
            'categories' => $categories,
            'filters' => $request->only('search')
        ]);
    }

    public function create()
    {
        $parentCategories = \App\Models\Category::parents()->orderBy('name')->get();
        
        return \Inertia\Inertia::render('Admin/Categories/Create', [
            'parentCategories' => $parentCategories
        ]);
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories',
            'image' => 'nullable|image|max:2048',
            'image_path' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        // Prevent sub-subcategories (only one level of depth)
        if ($request->filled('parent_id')) {
            $parentCategory = \App\Models\Category::find($request->parent_id);
            if ($parentCategory && $parentCategory->parent_id !== null) {
                return back()->withErrors(['parent_id' => 'Vous ne pouvez pas créer une sous-catégorie d\'une sous-catégorie. Seulement un niveau de profondeur est autorisé.']);
            }
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $validated['image_path'] = 'storage/' . $path;
        }
        unset($validated['image']);

        \App\Models\Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée avec succès.');
    }

    public function edit($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        $parentCategories = \App\Models\Category::parents()
            ->where('id', '!=', $id)
            ->orderBy('name')
            ->get();
            
        return \Inertia\Inertia::render('Admin/Categories/Edit', [
            'category' => $category,
            'parentCategories' => $parentCategories
        ]);
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        $category = \App\Models\Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'image' => 'nullable|image|max:2048',
            'image_path' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        // Rule 3: Cannot edit the type (Parent vs Subcategory)
        $isParent = is_null($category->parent_id);
        $willBeParent = is_null($request->input('parent_id'));

        if ($isParent && !$willBeParent) {
            return back()->withErrors(['parent_id' => 'Vous ne pouvez pas transformer une catégorie parente en sous-catégorie.']);
        }
        if (!$isParent && $willBeParent) {
            return back()->withErrors(['parent_id' => 'Vous ne pouvez pas transformer une sous-catégorie en catégorie parente.']);
        }

        // Prevent sub-subcategories (sanity check)
        if ($request->filled('parent_id')) {
            $parentCategory = \App\Models\Category::find($request->parent_id);
            if ($parentCategory && $parentCategory->parent_id !== null) {
                return back()->withErrors(['parent_id' => 'Vous ne pouvez pas créer une sous-catégorie d\'une sous-catégorie.']);
            }
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $validated['image_path'] = 'storage/' . $path;
        }
        unset($validated['image']);

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        
        // Rule 4: Cannot delete parent category that has subcategories
        if ($category->children()->count() > 0) {
            return back()->withErrors(['error' => 'Impossible de supprimer une catégorie parente qui contient des sous-catégories.']);
        }
        
        // Rule 4: If subcategory has products, delete them (Frontend warns user before calling this)
        if ($category->products()->count() > 0) {
            $category->products()->delete();
        }
        
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée.');
    }
}
