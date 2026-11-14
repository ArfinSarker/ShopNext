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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('transaction_id')->unique();
            $table->string('gateway')->default('sslcommerz'); // sslcommerz, cod
            $table->string('payment_type')->default('full_payment'); // full_payment, advance_delivery_charge, cod_balance
            $table->decimal('amount', 12, 2);
            $table->string('currency')->default('BDT');
            $table->string('status')->default('initiated'); // initiated, pending, successful, failed, cancelled
            $table->string('bank_tran_id')->nullable();
            $table->string('card_type')->nullable(); // bkash, nagad, visa, mastercard, etc.
            $table->string('card_brand')->nullable();
            $table->json('gateway_response')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
