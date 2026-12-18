<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admin_audit_logs')) {
            Schema::create('admin_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
                $table->string('action', 100);
                $table->string('target_type', 100)->nullable();
                $table->unsignedBigInteger('target_id')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['admin_id', 'created_at']);
                $table->index(['action', 'created_at']);
            });
        }

        // Performance & concurrency indexes for high-traffic queries
        Schema::table('products', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_products_status_created');
            $table->index(['seller_id', 'status'], 'idx_products_seller_status');
            $table->index(['category', 'status'], 'idx_products_category_status');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['customer_id', 'order_status'], 'idx_orders_customer_status');
            $table->index(['order_status', 'created_at'], 'idx_orders_status_created');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->index(['seller_id', 'order_id'], 'idx_order_items_seller_order');
        });

        Schema::table('seller_commissions', function (Blueprint $table) {
            $table->index(['seller_id', 'billing_month', 'status'], 'idx_commissions_seller_month_status');
        });
    }

    public function down(): void
    {
        Schema::table('seller_commissions', function (Blueprint $table) {
            $table->dropIndex('idx_commissions_seller_month_status');
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('idx_order_items_seller_order');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_customer_status');
            $table->dropIndex('idx_orders_status_created');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_status_created');
            $table->dropIndex('idx_products_seller_status');
            $table->dropIndex('idx_products_category_status');
        });
        Schema::dropIfExists('admin_audit_logs');
    }
};
