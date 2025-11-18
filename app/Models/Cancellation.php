<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cancellation extends Model
{
    use HasFactory;

    protected $connection = 'orders_db';

    protected $fillable = [
        'order_id',
        'vendor_id',
        'customer_id',
        'cancellation_number',
        'initiated_by',
        'reason',
        'reason_details',
        'status',
        'refund_amount',
        'refund_processed',
        'customer_notes',
        'vendor_notes',
        'requested_at',
        'approved_at',
        'completed_at'
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'refund_processed' => 'boolean',
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function getReasonLabelAttribute(): string
    {
        $reasons = [
            'out_of_stock' => 'Stokta Yok',
            'customer_request' => 'Müşteri Talebi',
            'payment_failed' => 'Ödeme Başarısız',
            'duplicate_order' => 'Mükerrer Sipariş',
            'address_issue' => 'Adres Sorunu',
            'other' => 'Diğer'
        ];
        return $reasons[$this->reason] ?? $this->reason;
    }
}

