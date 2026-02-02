<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Make product_id nullable (keep for reference but not required)
            $table->integer('product_id')->nullable()->change();
            
            // Add product snapshot fields
            $table->string('product_name')->after('product_id');
            $table->decimal('product_price', 10, 2)->after('product_name');
            $table->string('product_image')->nullable()->after('product_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['product_name', 'product_price', 'product_image']);
            // Note: Can't easily revert product_id to non-nullable in SQLite
        });
    }
};
