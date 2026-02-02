<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductRating;
use App\Models\Product;

class RatingController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5'
        ]);

        $user = auth()->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Update or create rating
        ProductRating::updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $productId
            ],
            [
                'rating' => $request->rating
            ]
        );

        // Immediately recalculate this product's rating
        $this->recalculateSingleProduct($productId);

        return back()->with('success', 'Votre note a été enregistrée.');
    }

    private function recalculateSingleProduct($productId)
    {
        $product = Product::findOrFail($productId);
        $ratings = ProductRating::where('product_id', $productId)->get();

        if ($ratings->count() > 0) {
            $product->update([
                'average_rating' => round($ratings->avg('rating'), 2),
                'ratings_count' => $ratings->count()
            ]);
        }
    }
}
