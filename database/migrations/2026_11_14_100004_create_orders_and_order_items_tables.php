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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->text('shipping_address');
            $table->string('shipping_city');
            $table->string('shipping_postal_code')->nullable();
            $table->text('order_notes')->nullable();

            // Financial breakdown
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 10, 2)->default(0.00);
            $table->decimal('delivery_charge', 10, 2)->default(60.00);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('advance_paid', 10, 2)->default(0.00); // Delivery charge paid in advance for COD
            $table->decimal('due_amount', 12, 2)->default(0.00); // Remaining product amount upon delivery

            // Payment and Order Status
            $table->string('payment_method')->default('cod'); // cod, sslcommerz
            $table->string('payment_channel')->nullable(); // bkash, nagad, card, cod
            $table->string('payment_status')->default('pending'); // pending, advance_paid, paid, failed, refunded
            $table->string('order_status')->default('pending'); // pending, payment_verification, confirmed, processing, shipped, delivered, cancelled, returned_refunded

            // Order Tracking and Cancellation/Refund
            $table->text('tracking_notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->decimal('refund_amount', 10, 2)->default(0.00);
            $table->string('refund_status')->nullable(); // none, requested, approved, refunded
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('seller_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->string('product_sku')->nullable();
            $table->string('product_image')->nullable();
            $table->decimal('unit_price', 10, 2);
            $table->decimal('cost_price', 10, 2)->default(0.00);
            $table->integer('quantity');
            $table->string('selected_size')->nullable();
            $table->text('specifications')->nullable();
            $table->decimal('subtotal', 12, 2);

            // Platform Commission & Seller Earnings
            $table->decimal('commission_rate', 5, 2)->default(5.00);
            $table->decimal('commission_fee', 10, 2)->default(0.00);
            $table->decimal('seller_earning', 10, 2)->default(0.00);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
