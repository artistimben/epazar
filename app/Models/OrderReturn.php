<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderReturn extends Model
{
    use HasFactory;

    protected $connection = 'orders_db';
    protected $table = 'returns';

    protected $fillable = [
        'order_id',
        'order_item_id',
        'vendor_id',
        'customer_id',
        'return_number',
        'type',
        'reason',
        'reason_details',
        'status',
        'refund_amount',
        'images',
        'customer_notes',
        'vendor_notes',
        'admin_notes',
        'requested_at',
        'approved_at',
        'rejected_at',
        'completed_at',
        'approved_by'
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'images' => 'array',
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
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
            'defective' => 'Ürün Kusurlu',
            'wrong_item' => 'Yanlış Ürün',
            'not_as_described' => 'Açıklamaya Uygun Değil',
            'changed_mind' => 'Fikrim Değişti',
            'arrived_late' => 'Geç Ulaştı',
            'other' => 'Diğer'
        ];
        return $reasons[$this->reason] ?? $this->reason;
    }
}

