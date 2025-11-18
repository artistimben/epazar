<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EliteMembership extends Model
{
    use HasFactory;

    protected $connection = 'users_db';

    protected $fillable = [
        'user_id',
        'tier',
        'points',
        'lifetime_spending',
        'tier_expires_at',
        'benefits',
        'is_active',
        'membership_start_date',
        'points_reset_date',
    ];

    protected $casts = [
        'points' => 'integer',
        'lifetime_spending' => 'decimal:2',
        'tier_expires_at' => 'datetime',
        'membership_start_date' => 'datetime',
        'points_reset_date' => 'datetime',
        'benefits' => 'array',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTierName(): string
    {
        return match($this->tier) {
            'bronze' => 'Bronz',
            'silver' => 'Gümüş',
            'gold' => 'Altın',
            'platinum' => 'Platin',
            'elite' => 'Elite',
            default => 'Bronz',
        };
    }

    public function getNextTier(): ?string
    {
        return match($this->tier) {
            'bronze' => 'silver',
            'silver' => 'gold',
            'gold' => 'platinum',
            'platinum' => 'elite',
            'elite' => null,
            default => 'silver',
        };
    }

    public function getTierRequirements(): array
    {
        return match($this->tier) {
            'bronze' => ['spending' => 0, 'points' => 0],
            'silver' => ['spending' => 1000, 'points' => 500],
            'gold' => ['spending' => 5000, 'points' => 2500],
            'platinum' => ['spending' => 15000, 'points' => 10000],
            'elite' => ['spending' => 50000, 'points' => 50000],
            default => ['spending' => 0, 'points' => 0],
        };
    }

    public function getNextTierRequirements(): array
    {
        $nextTier = $this->getNextTier();
        if (!$nextTier) {
            return ['spending' => 0, 'points' => 0];
        }

        return match($nextTier) {
            'silver' => ['spending' => 1000, 'points' => 500],
            'gold' => ['spending' => 5000, 'points' => 2500],
            'platinum' => ['spending' => 15000, 'points' => 10000],
            'elite' => ['spending' => 50000, 'points' => 50000],
            default => ['spending' => 0, 'points' => 0],
        };
    }

    public function getProgressToNextTier(): array
    {
        $nextRequirements = $this->getNextTierRequirements();
        $currentSpending = $this->lifetime_spending ?? 0;
        $currentPoints = $this->points ?? 0;

        $spendingProgress = $nextRequirements['spending'] > 0 
            ? min(100, ($currentSpending / $nextRequirements['spending']) * 100)
            : 100;

        $pointsProgress = $nextRequirements['points'] > 0 
            ? min(100, ($currentPoints / $nextRequirements['points']) * 100)
            : 100;

        return [
            'spending_progress' => round($spendingProgress, 1),
            'points_progress' => round($pointsProgress, 1),
            'spending_remaining' => max(0, $nextRequirements['spending'] - $currentSpending),
            'points_remaining' => max(0, $nextRequirements['points'] - $currentPoints),
        ];
    }

    public function getTierBenefits(): array
    {
        return match($this->tier) {
            'bronze' => [
                'free_shipping_threshold' => 500,
                'discount_percentage' => 0,
                'priority_support' => false,
                'early_access' => false,
            ],
            'silver' => [
                'free_shipping_threshold' => 300,
                'discount_percentage' => 5,
                'priority_support' => false,
                'early_access' => false,
            ],
            'gold' => [
                'free_shipping_threshold' => 200,
                'discount_percentage' => 10,
                'priority_support' => true,
                'early_access' => false,
            ],
            'platinum' => [
                'free_shipping_threshold' => 100,
                'discount_percentage' => 15,
                'priority_support' => true,
                'early_access' => true,
            ],
            'elite' => [
                'free_shipping_threshold' => 0,
                'discount_percentage' => 20,
                'priority_support' => true,
                'early_access' => true,
                'personal_shopper' => true,
                'exclusive_products' => true,
            ],
            default => [
                'free_shipping_threshold' => 500,
                'discount_percentage' => 0,
                'priority_support' => false,
                'early_access' => false,
            ],
        };
    }

    public function canEarnPoints(): bool
    {
        return $this->is_active && $this->tier !== 'elite';
    }

    public function addPoints(int $points, string $source = 'purchase'): void
    {
        if (!$this->canEarnPoints()) {
            return;
        }

        $this->increment('points', $points);
        
        // Tier kontrolü
        $this->checkTierUpgrade();
    }

    public function checkTierUpgrade(): void
    {
        $currentTier = $this->tier;
        $newTier = $this->calculateTier();

        if ($newTier !== $currentTier) {
            $this->update([
                'tier' => $newTier,
                'tier_expires_at' => now()->addYear(),
            ]);
        }
    }

    public function calculateTier(): string
    {
        $spending = $this->lifetime_spending ?? 0;
        $points = $this->points ?? 0;

        if ($spending >= 50000 || $points >= 50000) {
            return 'elite';
        } elseif ($spending >= 15000 || $points >= 10000) {
            return 'platinum';
        } elseif ($spending >= 5000 || $points >= 2500) {
            return 'gold';
        } elseif ($spending >= 1000 || $points >= 500) {
            return 'silver';
        }

        return 'bronze';
    }
}
