<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $connection = 'payments_db';
    protected $table = 'payments';

    protected $fillable = [
        'payment_number',
        'order_id',
        'user_id',
        'amount',
        'currency',
        'payment_method',
        'status',
        'card_brand',
        'card_last4',
        'card_holder_name',
        'installment',
        'installment_amount',
        'provider',
        'provider_transaction_id',
        'provider_response',
        'paid_at',
        'failed_at',
        'refunded_at',
        'error_message',
        'error_code',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'installment_amount' => 'decimal:2',
        'provider_response' => 'array',
        'paid_at' => 'datetime',
        'failed_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    // İlişkiler
    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    // Helper methods
    public function isPaid()
    {
        return $this->status === 'completed';
    }

    public function isFailed()
    {
        return $this->status === 'failed';
    }

    public function canBeRefunded()
    {
        return $this->status === 'completed' && !$this->refunded_at;
    }
}

