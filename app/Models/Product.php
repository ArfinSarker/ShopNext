<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'slug',
        'category',
        'price',
        'original_price',
        'cost_price',
        'stock',
        'unit',
        'sku',
        'short_description',
        'description',
        'specifications',
        'sizes',
        'image_url',
        'images',
        'gallery_images',
        'status',
        'rating_avg',
        'reviews_count',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'original_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'rating_avg' => 'decimal:2',
            'reviews_count' => 'integer',
            'images' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $baseSlug = Str::slug($product->name);
                $slug = $baseSlug;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$baseSlug}-{$count}";
                    $count++;
                }
                $product->slug = $slug;
            }

            if (empty($product->sku)) {
                $product->sku = 'SN-' . strtoupper(Str::random(8));
            }
        });
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function categoryModel(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function allReviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeCategory($query, $category = null)
    {
        if (empty($category)) {
            return $query;
        }

        return $query->where('category', $category)
            ->orWhereHas('categoryModel', function ($q) use ($category) {
                $q->where('slug', $category)->orWhere('name', $category);
            });
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%")
              ->orWhere('category', 'like', "%{$term}%");
        });
    }

    public function getSizesListAttribute(): array
    {
        if (empty($this->sizes)) {
            return [];
        }
        if (is_array($this->sizes)) {
            return $this->sizes;
        }
        $decoded = json_decode($this->sizes, true);
        if (is_array($decoded)) {
            return $decoded;
        }
        return array_map('trim', explode(',', $this->sizes));
    }

    public function getSpecificationsListAttribute(): array
    {
        if (empty($this->specifications)) {
            return [];
        }
        if (is_array($this->specifications)) {
            return $this->specifications;
        }
        $decoded = json_decode($this->specifications, true);
        if (is_array($decoded)) {
            return $decoded;
        }
        // If line separated Key: Value
        $lines = explode("\n", str_replace("\r", "", $this->specifications));
        $specs = [];
        foreach ($lines as $line) {
            if (str_contains($line, ':')) {
                [$k, $v] = explode(':', $line, 2);
                $specs[trim($k)] = trim($v);
            }
        }
        return $specs;
    }

    public function isAvailable(): bool
    {
        return $this->status === 'active' && $this->stock > 0;
    }

    public function getAllImagesAttribute(): array
    {
        $list = [];
        if (!empty($this->images)) {
            $list = is_array($this->images) ? $this->images : json_decode($this->images, true);
        }
        if (empty($list) && !empty($this->gallery_images)) {
            $list = is_array($this->gallery_images) ? $this->gallery_images : json_decode($this->gallery_images, true);
        }
        if (empty($list) && !empty($this->image_url)) {
            $list = [$this->image_url];
        }
        if (empty($list)) {
            $list = ['https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80'];
        }
        return array_values(array_filter((array) $list));
    }

    public function getImagesListAttribute(): array
    {
        return $this->all_images;
    }

    public function hasDiscount(): bool
    {
        return $this->original_price && $this->original_price > $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        if (!$this->hasDiscount()) return 0;
        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }
}
