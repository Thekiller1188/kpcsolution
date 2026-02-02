<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistItems = Wishlist::where('user_id', auth()->id())
            ->with('product')
            ->latest()
            ->get();

        return \Inertia\Inertia::render('Wishlist/Index', [
            'wishlistItems' => $wishlistItems
        ]);
    }

    public function toggle(Request $request)
    {
        $productId = $request->input('product_id');
        $userId = auth()->id();

        $existingItem = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existingItem) {
            // Remove from wishlist
            $existingItem->delete();
            return response()->json(['in_wishlist' => false]);
        } else {
            // Add to wishlist
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $productId
            ]);
            return response()->json(['in_wishlist' => true]);
        }
    }

    public function destroy($id)
    {
        $wishlistItem = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->first();

        if ($wishlistItem) {
            $wishlistItem->delete();
        }

        return back();
    }
}
