<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * User Model
 * 
 * Represents users in the marketplace
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $connection = 'users_db';
    
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
        'status',
        'total_spent',
        'total_orders',
        'rating',
        'address',
        'preferences',
        'email_verified_at'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
        'total_spent' => 'decimal:2',
        'rating' => 'float',
        'address' => 'array',
        'preferences' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    /**
     * Get the vendor profile for the user
     */
    public function vendor(): HasOne
    {
        return $this->hasOne(Vendor::class);
    }

    /**
     * Get the orders for the user
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the credit cards for the user
     */
    public function creditCards(): HasMany
    {
        return $this->hasMany(CustomerCreditCard::class);
    }

    /**
     * Get the credit balance for the user
     */
    public function credit(): HasOne
    {
        return $this->hasOne(CustomerCredit::class);
    }

    /**
     * Get the coupons for the user
     */
    public function coupons(): HasMany
    {
        return $this->hasMany(CustomerCoupon::class);
    }

    /**
     * Get the payment history for the user
     */
    public function paymentHistory(): HasMany
    {
        return $this->hasMany(PaymentHistory::class);
    }

    /**
     * Get the sessions for the user
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(CustomerSession::class);
    }

    /**
     * Get the activity log for the user
     */
    public function activityLog(): HasMany
    {
        return $this->hasMany(AccountActivityLog::class);
    }

    /**
     * Get the vendor follows for the user
     */
    public function vendorFollows(): HasMany
    {
        return $this->hasMany(VendorFollow::class);
    }

    /**
     * Get the elite membership for the user
     */
    public function eliteMembership(): HasOne
    {
        return $this->hasOne(EliteMembership::class);
    }

    /**
     * Get the lottery entries for the user
     */
    public function lotteryEntries(): HasMany
    {
        return $this->hasMany(LotteryEntry::class);
    }

    /**
     * Get the customer points for the user
     */
    public function points(): HasMany
    {
        return $this->hasMany(CustomerPoint::class);
    }

    /**
     * Get total active points for the user
     */
    public function getTotalActivePoints(): int
    {
        return CustomerPoint::getTotalActivePoints($this);
    }

    /**
     * Get points by source
     */
    public function getPointsBySource(string $source): int
    {
        return CustomerPoint::getPointsBySource($this, $source);
    }

    /**
     * Award points to user
     */
    public function awardPoints(int $points, string $source, ?int $sourceId = null, string $description = '', ?\DateTime $expiresAt = null): CustomerPoint
    {
        return CustomerPoint::awardPoints($this, $points, $source, $sourceId, $description, $expiresAt);
    }
}
