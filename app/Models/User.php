<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'store_name',
        'store_slug',
        'store_tagline',
        'store_description',
        'store_phone',
        'store_email',
        'store_address',
        'store_logo',
        'store_banner',
        'social_links',
        'operating_hours',
        'is_vacation_mode',
        'store_policies',
        'warehouse_address',
        'return_address',
        'delivery_fee_inside',
        'delivery_fee_outside',
        'free_shipping_threshold',
        'handling_time_days',
        'address',
        'city',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_approved' => 'boolean',
            'commission_rate' => 'decimal:2',
            'social_links' => 'array',
            'is_vacation_mode' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'kyc_verified_at' => 'datetime',
            'payout_hold_until' => 'datetime',
            'delivery_fee_inside' => 'decimal:2',
            'delivery_fee_outside' => 'decimal:2',
            'free_shipping_threshold' => 'decimal:2',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isApprovedSeller(): bool
    {
        return $this->isSeller() && $this->is_approved && $this->status === 'active';
    }

    /**
     * A seller has many products
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    /**
     * A customer has many placed orders
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    /**
     * A seller has many order items fulfilled
     */
    public function sellerOrderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'seller_id');
    }

    /**
     * A seller has many commission records
     */
    public function sellerCommissions(): HasMany
    {
        return $this->hasMany(SellerCommission::class, 'seller_id');
    }

    public function storeChangeRequests(): HasMany
    {
        return $this->hasMany(StoreChangeRequest::class, 'seller_id');
    }

    public function sellerAuditLogs(): HasMany
    {
        return $this->hasMany(SellerAuditLog::class, 'seller_id');
    }

    public function getProfileCompletenessAttribute(): array
    {
        $checks = [
            'Store Brand Name' => !empty($this->store_name),
            'Store Logo' => !empty($this->store_logo),
            'Store Bio / Description' => !empty($this->store_description),
            'Support Phone' => !empty($this->store_phone),
            'Warehouse Address' => !empty($this->warehouse_address ?: $this->store_address),
            'Return Address' => !empty($this->return_address),
            'KYC Verification' => $this->kyc_status === 'verified',
            'Payout Account' => !empty($this->payout_account_number),
        ];

        $done = count(array_filter($checks));
        $total = count($checks);
        $missing = array_keys(array_filter($checks, fn ($v) => !$v));

        return [
            'score' => (int) round(($done / $total) * 100),
            'completed' => $done,
            'total' => $total,
            'missing' => $missing,
        ];
    }

    public function getStoreLogoUrlAttribute(): ?string
    {
        if (empty($this->store_logo)) {
            return null;
        }
        if (str_starts_with($this->store_logo, 'http://') || str_starts_with($this->store_logo, 'https://')) {
            return $this->store_logo;
        }
        return asset('storage/' . ltrim($this->store_logo, '/'));
    }

    public function getStoreBannerUrlAttribute(): ?string
    {
        if (empty($this->store_banner)) {
            return null;
        }
        if (str_starts_with($this->store_banner, 'http://') || str_starts_with($this->store_banner, 'https://')) {
            return $this->store_banner;
        }
        return asset('storage/' . ltrim($this->store_banner, '/'));
    }

    /**
     * User reviews
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'user_id');
    }

    /**
     * Active cart items
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'user_id');
    }
}
