<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SellerCommission;
use Carbon\Carbon;

class CommissionService
{
    /**
     * Generate commission records for order items
     */
    public function generateCommissionsForOrder(Order $order): void
    {
        $billingMonth = Carbon::parse($order->created_at)->format('Y-m');

        foreach ($order->items as $item) {
            if (!$item->seller_id) {
                continue;
            }

            // Prevent duplicate commission record
            $existing = SellerCommission::where('order_item_id', $item->id)->first();
            if ($existing) {
                continue;
            }

            $seller = $item->seller;
            $rate = $seller ? (float) $seller->commission_rate : 5.00;
            if ($rate <= 0) {
                $rate = 5.00; // default 5%
            }

            $saleAmount = (float) $item->subtotal;
            $commissionAmount = round(($saleAmount * ($rate / 100)), 2);
            $sellerNet = round($saleAmount - $commissionAmount, 2);

            // Update item record
            $item->commission_rate = $rate;
            $item->commission_fee = $commissionAmount;
            $item->seller_earning = $sellerNet;
            $item->save();

            // Create ledger entry
            SellerCommission::create([
                'seller_id' => $item->seller_id,
                'order_id' => $order->id,
                'order_item_id' => $item->id,
                'sale_amount' => $saleAmount,
                'commission_rate' => $rate,
                'commission_amount' => $commissionAmount,
                'seller_net_earning' => $sellerNet,
                'status' => 'pending',
                'billing_month' => $billingMonth,
            ]);
        }
    }

    /**
     * Mark commissions for a seller in a billing month as settled/paid
     */
    public function settleMonthlyCommissions(int $sellerId, string $billingMonth): int
    {
        return SellerCommission::where('seller_id', $sellerId)
            ->where('billing_month', $billingMonth)
            ->where('status', 'pending')
            ->update([
                'status' => 'settled',
                'settled_at' => now(),
            ]);
    }
}
