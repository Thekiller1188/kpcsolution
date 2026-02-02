<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::parents()
            ->withCount('children')
            ->orderBy('name')
            ->get();
            
        return \Inertia\Inertia::render('Admin/Menu/Index', [
            'categories' => $categories
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id'
        ]);

        // Set all parent categories to not show in menu
        \App\Models\Category::parents()->update(['show_in_menu' => false]);

        // Set selected categories to show in menu
        \App\Models\Category::whereIn('id', $validated['category_ids'])
            ->update(['show_in_menu' => true]);

        return back()->with('success', 'Menu mis à jour avec succès.');
    }
}
