<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerAuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'seller_id',
        'actor_id',
        'action',
        'changes',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public static function record(int $sellerId, ?int $actorId, string $action, array $changes = []): void
    {
        try {
            $req = request();
            static::create([
                'seller_id' => $sellerId,
                'actor_id' => $actorId,
                'action' => $action,
                'changes' => !empty($changes) ? $changes : null,
                'ip_address' => $req ? $req->ip() : null,
                'user_agent' => $req ? mb_substr((string) $req->userAgent(), 0, 255) : null,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Do not break primary workflow on audit log failure
        }
    }
}
