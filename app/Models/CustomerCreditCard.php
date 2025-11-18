<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerCreditCard extends Model
{
    use HasFactory;

    protected $connection = 'users_db';

    protected $fillable = [
        'user_id',
        'card_name',
        'card_number_masked',
        'card_type',
        'expiry_month',
        'expiry_year',
        'token',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        $currentYear = date('Y');
        $currentMonth = date('m');
        
        if ($this->expiry_year < $currentYear) {
            return true;
        }
        
        if ($this->expiry_year == $currentYear && $this->expiry_month < $currentMonth) {
            return true;
        }
        
        return false;
    }
}
