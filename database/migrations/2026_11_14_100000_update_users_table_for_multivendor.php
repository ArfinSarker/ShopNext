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
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->default('active')->after('role'); // active, pending, suspended, rejected
            $table->boolean('is_approved')->default(true)->after('status');
            $table->string('store_name')->nullable()->after('is_approved');
            $table->string('store_slug')->nullable()->unique()->after('store_name');
            $table->text('store_description')->nullable()->after('store_slug');
            $table->string('store_phone')->nullable()->after('store_description');
            $table->string('store_address')->nullable()->after('store_phone');
            $table->string('store_logo')->nullable()->after('store_address');
            $table->string('store_banner')->nullable()->after('store_logo');
            $table->decimal('commission_rate', 5, 2)->default(5.00)->after('store_banner'); // default 5%
            $table->string('address')->nullable()->after('commission_rate');
            $table->string('city')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'is_approved',
                'store_name',
                'store_slug',
                'store_description',
                'store_phone',
                'store_address',
                'store_logo',
                'store_banner',
                'commission_rate',
                'address',
                'city',
            ]);
        });
    }
};
