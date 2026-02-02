<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function create()
    {
        return \Inertia\Inertia::render('Shop/Checkout');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|max:255',
            'wilaya' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.is_bundle' => 'required|boolean',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = auth()->user();
        $total = 0;
        $orderItemsData = [];
        
        foreach ($validated['items'] as $item) {
            if ($item['is_bundle']) {
                $bundle = \App\Models\Bundle::with('products')->find($item['id']);
                if (!$bundle || !$bundle->is_active) {
                    return back()->withErrors(['error' => 'Bundle non disponible.']);
                }

                // Check stock for all products in bundle
                foreach ($bundle->products as $product) {
                    if ($product->stock < $item['quantity']) {
                        return back()->withErrors(['error' => "Stock insuffisant pour le produit '{$product->name}' dans le bundle '{$bundle->name}'."]);
                    }
                }

                $price = $bundle->bundle_price;
                $total += $price * $item['quantity'];

                $orderItemsData[] = [
                    'bundle_id' => $bundle->id,
                    'product_id' => null,
                    'name' => $bundle->name,
                    'image' => null, // We'll handle images in the item creation if needed, or take first product image
                    'quantity' => $item['quantity'],
                    'price' => $price
                ];

                // Reduce stock for all products
                foreach ($bundle->products as $product) {
                    $product->decrement('stock', $item['quantity']);
                }
            } else {
                $product = \App\Models\Product::find($item['id']);
                if (!$product || $product->stock < $item['quantity']) {
                    return back()->withErrors(['error' => "Stock insuffisant pour le produit '{$product->name}'."]);
                }
                
                $price = $product->getFinalPrice();
                $total += $price * $item['quantity'];
                
                $orderItemsData[] = [
                    'bundle_id' => null,
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'image' => !empty($product->images) ? $product->images[0] : null,
                    'quantity' => $item['quantity'],
                    'price' => $price
                ];
                
                $product->decrement('stock', $item['quantity']);
            }
        }

        // Create Order
        $order = \App\Models\Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total_price' => $total,
            'shipping_address' => $validated['shipping_address'],
            'wilaya' => $validated['wilaya'],
            'phone' => $validated['phone'],
            'payment_method' => 'cod',
        ]);

        // Create Order Items
        foreach ($orderItemsData as $data) {
            $order->items()->create([
                'bundle_id' => $data['bundle_id'],
                'product_id' => $data['product_id'],
                'product_name' => $data['name'],
                'product_price' => $data['price'],
                'product_image' => $data['image'],
                'quantity' => $data['quantity'],
                'price' => $data['price'],
            ]);
        }

        return redirect()->route('shop.index')->with('success', 'Votre commande a été enregistrée avec succès !');
    }
}
