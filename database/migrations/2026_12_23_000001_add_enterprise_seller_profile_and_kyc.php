<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Store & Brand Profile
            $table->string('store_tagline', 255)->nullable()->after('store_slug');
            $table->json('social_links')->nullable()->after('store_banner');
            $table->string('operating_hours', 120)->nullable()->after('social_links');
            $table->boolean('is_vacation_mode')->default(false)->after('operating_hours');
            $table->text('store_policies')->nullable()->after('is_vacation_mode');
            $table->string('verification_badge', 40)->default('standard')->after('store_policies'); // standard, verified, flagship

            // 2. Business, Owner & Legal / KYC Info (Locked once verified)
            $table->string('owner_legal_name', 255)->nullable()->after('verification_badge');
            $table->string('business_type', 30)->default('individual')->after('owner_legal_name'); // individual, business
            $table->string('nid_or_passport', 100)->nullable()->after('business_type');
            $table->string('trade_license', 100)->nullable()->after('nid_or_passport');
            $table->string('tin_bin_vat', 100)->nullable()->after('trade_license');
            $table->string('kyc_status', 30)->default('unverified')->after('tin_bin_vat'); // unverified, pending, verified, rejected
            $table->timestamp('kyc_verified_at')->nullable()->after('kyc_status');
            $table->text('kyc_rejection_reason')->nullable()->after('kyc_verified_at');

            // 3. Warehouse & Delivery Configuration
            $table->string('warehouse_address', 500)->nullable()->after('kyc_rejection_reason');
            $table->string('return_address', 500)->nullable()->after('warehouse_address');
            $table->decimal('delivery_fee_inside', 10, 2)->nullable()->after('return_address');
            $table->decimal('delivery_fee_outside', 10, 2)->nullable()->after('delivery_fee_inside');
            $table->decimal('free_shipping_threshold', 10, 2)->nullable()->after('delivery_fee_outside');
            $table->unsignedSmallInteger('handling_time_days')->default(2)->after('free_shipping_threshold');

            // 4. Payout & Bank / MFS Settlement (Step-Up Protected)
            $table->string('payout_method', 30)->nullable()->after('handling_time_days'); // bank, bkash, nagad, rocket
            $table->string('payout_account_number', 100)->nullable()->after('payout_method');
            $table->string('payout_bank_name', 120)->nullable()->after('payout_account_number');
            $table->string('payout_branch_name', 120)->nullable()->after('payout_bank_name');
            $table->string('payout_routing_number', 50)->nullable()->after('payout_branch_name');
            $table->string('payout_account_holder', 255)->nullable()->after('payout_routing_number');
            $table->timestamp('payout_hold_until')->nullable()->after('payout_account_holder');

            // 5. Merchant Security
            $table->boolean('two_factor_enabled')->default(false)->after('payout_hold_until');
        });

        Schema::create('store_change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->string('request_type', 50); // brand_identity, support_contact, kyc_reverification
            $table->json('payload');
            $table->json('previous_values')->nullable();
            $table->string('status', 30)->default('pending'); // pending, approved, rejected
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['seller_id', 'status']);
            $table->index(['status', 'created_at']);
        });

        Schema::create('seller_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->json('changes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['seller_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_audit_logs');
        Schema::dropIfExists('store_change_requests');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'store_tagline',
                'social_links',
                'operating_hours',
                'is_vacation_mode',
                'store_policies',
                'verification_badge',
                'owner_legal_name',
                'business_type',
                'nid_or_passport',
                'trade_license',
                'tin_bin_vat',
                'kyc_status',
                'kyc_verified_at',
                'kyc_rejection_reason',
                'warehouse_address',
                'return_address',
                'delivery_fee_inside',
                'delivery_fee_outside',
                'free_shipping_threshold',
                'handling_time_days',
                'payout_method',
                'payout_account_number',
                'payout_bank_name',
                'payout_branch_name',
                'payout_routing_number',
                'payout_account_holder',
                'payout_hold_until',
                'two_factor_enabled',
            ]);
        });
    }
};
