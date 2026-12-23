<?php

namespace Tests\Feature;

use App\Models\StoreChangeRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SellerGovernanceTest extends TestCase
{
    public function test_seller_store_change_request_requires_admin_approval(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@shopnext.com'],
            ['name' => 'ShopNext Admin', 'role' => 'admin', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );

        $seller = User::create([
            'name' => 'Gov Seller',
            'email' => 'gov.seller.' . uniqid() . '@shopnext.test',
            'phone' => '01700000001',
            'store_name' => 'Original Brand',
            'store_slug' => 'original-brand-' . uniqid(),
            'password' => Hash::make('SellerPass123!'),
        ]);
        $seller->role = 'seller';
        $seller->status = 'active';
        $seller->is_approved = true;
        $seller->save();

        try {
            // Seller submits brand rename request -> live store_name must NOT change yet
            $this->actingAs($seller)->post('/seller/profile/change-request', [
                'request_type' => 'brand_identity',
                'store_name' => 'Verified New Brand',
                'reason' => 'Rebranding official store',
            ])->assertRedirect();

            $seller->refresh();
            $this->assertEquals('Original Brand', $seller->store_name);

            $changeReq = StoreChangeRequest::where('seller_id', $seller->id)->latest()->first();
            $this->assertNotNull($changeReq);
            $this->assertEquals('pending', $changeReq->status);

            // Admin approves request -> live store_name updates
            $this->actingAs($admin)->post('/admin/change-requests/' . $changeReq->id . '/review', [
                'decision' => 'approved',
                'admin_notes' => 'Verified trademark',
            ])->assertRedirect();

            $seller->refresh();
            $changeReq->refresh();
            $this->assertEquals('Verified New Brand', $seller->store_name);
            $this->assertEquals('approved', $changeReq->status);
        } finally {
            StoreChangeRequest::where('seller_id', $seller->id)->delete();
            $seller->delete();
        }
    }

    public function test_kyc_is_locked_after_admin_verification_and_payout_requires_password(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@shopnext.com'],
            ['name' => 'ShopNext Admin', 'role' => 'admin', 'status' => 'active', 'is_approved' => true, 'password' => Hash::make('Password123!')]
        );

        $seller = User::create([
            'name' => 'KYC Seller',
            'email' => 'kyc.seller.' . uniqid() . '@shopnext.test',
            'phone' => '01700000002',
            'store_name' => 'KYC Store',
            'store_slug' => 'kyc-store-' . uniqid(),
            'password' => Hash::make('SellerPass123!'),
        ]);
        $seller->role = 'seller';
        $seller->status = 'active';
        $seller->is_approved = true;
        $seller->save();

        try {
            // Seller submits KYC
            $this->actingAs($seller)->post('/seller/profile/kyc', [
                'owner_legal_name' => 'MD Rahman',
                'business_type' => 'business',
                'nid_or_passport' => '1990123456789',
                'trade_license' => 'TL-2026-001',
            ])->assertRedirect();

            $seller->refresh();
            $this->assertEquals('pending', $seller->kyc_status);

            // Non-admin cannot access admin governance page
            $this->actingAs($seller)->get('/admin/sellers/governance')->assertStatus(404);

            // Admin verifies & locks KYC
            $this->actingAs($admin)->post('/admin/sellers/' . $seller->id . '/kyc', [
                'decision' => 'verified',
                'verification_badge' => 'flagship',
            ])->assertRedirect();

            $seller->refresh();
            $this->assertEquals('verified', $seller->kyc_status);
            $this->assertEquals('flagship', $seller->verification_badge);

            // Seller cannot directly overwrite locked KYC
            $this->actingAs($seller)->post('/seller/profile/kyc', [
                'owner_legal_name' => 'Fake Name',
                'business_type' => 'individual',
                'nid_or_passport' => '000000000',
            ])->assertStatus(403);

            // Payout update fails with wrong password
            $this->actingAs($seller)->post('/seller/profile/payout', [
                'current_password' => 'WrongPassword!',
                'payout_method' => 'bkash',
                'payout_account_number' => '01711223344',
            ])->assertSessionHasErrors('current_password');

            // Payout update succeeds with correct step-up password and locks holder name to KYC legal name + 48h hold
            $this->actingAs($seller)->post('/seller/profile/payout', [
                'current_password' => 'SellerPass123!',
                'payout_method' => 'bkash',
                'payout_account_number' => '01711223344',
                'payout_account_holder' => 'Attempted Override',
            ])->assertRedirect();

            $seller->refresh();
            $this->assertEquals('bkash', $seller->payout_method);
            $this->assertEquals('MD Rahman', $seller->payout_account_holder);
            $this->assertNotNull($seller->payout_hold_until);
            $this->assertTrue($seller->payout_hold_until->isFuture());
        } finally {
            $seller->delete();
        }
    }
}
