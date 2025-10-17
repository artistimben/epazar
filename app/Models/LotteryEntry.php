<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LotteryEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'lottery_campaign_id',
        'user_id',
        'order_id',
        'ticket_number',
        'tickets_count',
        'is_winner',
    ];

    protected $casts = [
        'tickets_count' => 'integer',
        'is_winner' => 'boolean',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(LotteryCampaign::class, 'lottery_campaign_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
