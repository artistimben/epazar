<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Refund extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $connection = 'payments_db';
    protected $table = 'refunds';

    protected $fillable = [
        'refund_number',
        'payment_id',
        'return_id',
        'order_id',
        'user_id',
        'amount',
        'currency',
        'refund_method',
        'status',
        'bank_name',
        'account_holder',
        'iban',
        'provider',
        'provider_refund_id',
        'provider_response',
        'processed_by',
        'processed_at',
        'completed_at',
        'failed_at',
        'error_message',
        'error_code',
        'admin_note',
        'reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'provider_response' => 'array',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    // İlişkiler
    public function payment()
    {
        return $this->belongsTo(Payment::class);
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
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function canBeProcessed()
    {
        return $this->status === 'pending';
    }
}

