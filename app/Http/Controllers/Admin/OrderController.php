<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Order::with('user');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return \Inertia\Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'filters' => $request->only('search')
        ]);
    }

    public function show($id)
    {
        $order = \App\Models\Order::with(['items.product', 'items.bundle.products', 'user'])->findOrFail($id);

        return \Inertia\Inertia::render('Admin/Orders/Show', [
            'order' => $order
        ]);
    }

    public function updateStatus(\Illuminate\Http\Request $request, $id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $order->update([
            'status' => $request->status
        ]);

        return back();
    }

    public function updateTracking(\Illuminate\Http\Request $request, $id)
    {
        $request->validate([
            'tracking_number' => 'nullable|string|max:255'
        ]);

        $order = \App\Models\Order::findOrFail($id);
        $order->update([
            'tracking_number' => $request->tracking_number
        ]);

        return back()->with('success', 'Numéro de suivi mis à jour avec succès.');
    }
}
