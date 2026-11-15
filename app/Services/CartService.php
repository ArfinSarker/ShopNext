<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\User;

class CartService
{
    /**
     * Migrate and merge guest cart items into an authenticated user's cart.
     *
     * @param User $user
     * @param string|null $sessionId
     * @return int Number of items migrated
     */
    public static function migrateGuestCart(User $user, ?string $sessionId): int
    {
        if (empty($sessionId)) {
            return 0;
        }

        $guestItems = CartItem::where('session_id', $sessionId)
            ->whereNull('user_id')
            ->get();

        if ($guestItems->isEmpty()) {
            return 0;
        }

        $migratedCount = 0;

        foreach ($guestItems as $guestItem) {
            // Check if this user already has this product and size in their cart
            $userItem = CartItem::where('user_id', $user->id)
                ->where('product_id', $guestItem->product_id)
                ->where('size', $guestItem->size)
                ->first();

            if ($userItem) {
                // Merge quantity respecting available stock
                $maxStock = $userItem->product ? (int) $userItem->product->stock : 999;
                $userItem->quantity = min($userItem->quantity + $guestItem->quantity, $maxStock);
                $userItem->save();
                $guestItem->delete();
            } else {
                // Reassign guest item to the logged-in user
                $guestItem->user_id = $user->id;
                $guestItem->session_id = null;
                $guestItem->save();
            }

            $migratedCount++;
        }

        return $migratedCount;
    }

    /**
     * Get total quantity count for user or session.
     */
    public static function getCount(?User $user, ?string $sessionId): int
    {
        if ($user) {
            return (int) CartItem::where('user_id', $user->id)->sum('quantity');
        }

        if (!empty($sessionId)) {
            return (int) CartItem::where('session_id', $sessionId)->whereNull('user_id')->sum('quantity');
        }

        return 0;
    }
}
