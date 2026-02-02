<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RecalculateProductRatings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ratings:recalculate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate average ratings and counts for all products';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting ratings recalculation...');

        $products = \App\Models\Product::all();
        $updatedCount = 0;

        foreach ($products as $product) {
            $ratings = \App\Models\ProductRating::where('product_id', $product->id)->get();
            
            if ($ratings->count() > 0) {
                $averageRating = $ratings->avg('rating');
                $ratingsCount = $ratings->count();
                
                $product->update([
                    'average_rating' => round($averageRating, 2),
                    'ratings_count' => $ratingsCount
                ]);
                
                $updatedCount++;
            } else {
                // Reset to 0 if no ratings
                $product->update([
                    'average_rating' => 0,
                    'ratings_count' => 0
                ]);
            }
        }

        $this->info("Ratings recalculated for {$updatedCount} products.");
        return 0;
    }
}
