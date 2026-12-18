<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'order_notes',
        'subtotal',
        'discount_amount',
        'delivery_charge',
        'total_amount',
        'advance_paid',
        'due_amount',
        'payment_method',
        'payment_channel',
        'payment_status',
        'order_status',
        'tracking_notes',
        'cancellation_reason',
        'refund_amount',
        'refund_status',
        'cancelled_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'delivery_charge' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'advance_paid' => 'decimal:2',
            'due_amount' => 'decimal:2',
            'refund_amount' => 'decimal:2',
            'cancelled_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = 'SN-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(SellerCommission::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->order_status, ['pending', 'payment_verification', 'confirmed']);
    }

    public function deductStock(): void
    {
        $this->loadMissing('items');
        foreach ($this->items as $item) {
            $affected = Product::where('id', $item->product_id)
                ->where('stock', '>=', $item->quantity)
                ->decrement('stock', $item->quantity);

            if ($affected > 0) {
                Product::where('id', $item->product_id)
                    ->where('stock', '<=', 0)
                    ->update(['status' => 'out_of_stock']);
            }
        }
    }

    public function restoreStock(): void
    {
        $this->loadMissing('items');
        foreach ($this->items as $item) {
            $affected = Product::where('id', $item->product_id)
                ->increment('stock', $item->quantity);

            if ($affected > 0) {
                Product::where('id', $item->product_id)
                    ->where('status', 'out_of_stock')
                    ->where('stock', '>', 0)
                    ->update(['status' => 'active']);
            }
        }
    }
}
