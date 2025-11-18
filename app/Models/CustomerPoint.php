<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerPoint extends Model
{
    use HasFactory;

    protected $connection = 'users_db';

    protected $fillable = [
        'user_id',
        'points',
        'source',
        'source_id',
        'description',
        'expires_at',
        'is_used',
        'used_at',
    ];

    protected $casts = [
        'points' => 'integer',
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'is_used' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_used', false)
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isActive(): bool
    {
        return !$this->is_used && !$this->isExpired();
    }

    public function use(): void
    {
        $this->update([
            'is_used' => true,
            'used_at' => now(),
        ]);
    }

    public static function awardPoints(User $user, int $points, string $source, ?int $sourceId = null, string $description = '', ?\DateTime $expiresAt = null): self
    {
        return self::create([
            'user_id' => $user->id,
            'points' => $points,
            'source' => $source,
            'source_id' => $sourceId,
            'description' => $description,
            'expires_at' => $expiresAt,
            'is_used' => false,
        ]);
    }

    public static function getTotalActivePoints(User $user): int
    {
        return $user->points()
            ->active()
            ->sum('points');
    }

    public static function getPointsBySource(User $user, string $source): int
    {
        return $user->points()
            ->active()
            ->bySource($source)
            ->sum('points');
    }
}
