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
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('seller_id')->constrained('categories')->nullOnDelete();
            $table->decimal('cost_price', 10, 2)->default(0.00)->after('price'); // product cost for seller profit/loss calculation
            $table->text('specifications')->nullable()->after('description'); // specifications JSON or text
            $table->text('sizes')->nullable()->after('specifications'); // selectable sizes JSON or comma separated
            $table->decimal('rating_avg', 3, 2)->default(0.00)->after('status');
            $table->unsignedInteger('reviews_count')->default(0)->after('rating_avg');
            $table->text('gallery_images')->nullable()->after('image_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn([
                'category_id',
                'cost_price',
                'specifications',
                'sizes',
                'rating_avg',
                'reviews_count',
                'gallery_images',
            ]);
        });
    }
};
