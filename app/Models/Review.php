<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'order_id',
        'rating',
        'comment',
        'images',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'images' => 'array',
            'is_approved' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (Review $review) {
            $product = $review->product;
            if ($product) {
                $product->rating_avg = $product->reviews()->avg('rating') ?? 0;
                $product->reviews_count = $product->reviews()->count();
                $product->saveQuietly();
            }
        });

        static::deleted(function (Review $review) {
            $product = $review->product;
            if ($product) {
                $product->rating_avg = $product->reviews()->avg('rating') ?? 0;
                $product->reviews_count = $product->reviews()->count();
                $product->saveQuietly();
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ReviewReply::class)->with('user')->oldest();
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(ReviewReaction::class);
    }

    public function getImageUrlsAttribute(): array
    {
        if (empty($this->images) || !is_array($this->images)) {
            return [];
        }

        return array_values(array_filter(array_map(function ($path) {
            if (!$path) {
                return null;
            }
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }
            return asset('storage/' . ltrim($path, '/'));
        }, $this->images)));
    }
}
