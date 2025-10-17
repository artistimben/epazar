<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LotteryCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'prize',
        'total_tickets',
        'tickets_used',
        'min_purchase',
        'starts_at',
        'ends_at',
        'draw_date',
        'status',
        'winners',
        'is_active',
    ];

    protected $casts = [
        'total_tickets' => 'integer',
        'tickets_used' => 'integer',
        'min_purchase' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'draw_date' => 'datetime',
        'winners' => 'array',
        'is_active' => 'boolean',
    ];

    public function entries(): HasMany
    {
        return $this->hasMany(LotteryEntry::class);
    }

    public function isActive(): bool
    {
        return $this->is_active 
            && $this->status === 'active'
            && now()->between($this->starts_at, $this->ends_at);
    }
}
