<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'seller_id',
        'product_id',
        'product_name',
        'product_sku',
        'product_image',
        'unit_price',
        'cost_price',
        'quantity',
        'selected_size',
        'specifications',
        'subtotal',
        'commission_rate',
        'commission_fee',
        'seller_earning',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'commission_rate' => 'decimal:2',
            'commission_fee' => 'decimal:2',
            'seller_earning' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Estimated profit = (seller_earning - total cost)
     */
    public function getEstimatedProfitAttribute(): float
    {
        $totalCost = (float) $this->cost_price * $this->quantity;
        return (float) $this->seller_earning - $totalCost;
    }
}
