<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminAuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'admin_id',
        'action',
        'target_type',
        'target_id',
        'ip_address',
        'user_agent',
        'metadata',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public static function record(
        int $adminId,
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        array $metadata = []
    ): void {
        try {
            $req = request();
            static::create([
                'admin_id' => $adminId,
                'action' => $action,
                'target_type' => $targetType,
                'target_id' => $targetId,
                'ip_address' => $req ? $req->ip() : null,
                'user_agent' => $req ? mb_substr((string) $req->userAgent(), 0, 255) : null,
                'metadata' => !empty($metadata) ? $metadata : null,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Never block primary admin workflow if audit write fails
        }
    }
}
