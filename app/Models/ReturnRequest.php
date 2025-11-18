<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReturnRequest extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $connection = 'orders_db';
    protected $table = 'returns';

    protected $fillable = [
        'return_number',
        'order_id',
        'user_id',
        'reason',
        'reason_description',
        'status',
        'refund_amount',
        'refunded_amount',
        'refund_method',
        'bank_name',
        'account_holder',
        'iban',
        'return_tracking_number',
        'return_shipping_company',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'rejected_at',
        'images',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'refunded_amount' => 'decimal:2',
        'images' => 'array',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    // İlişkiler
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function items()
    {
        return $this->hasMany(ReturnItem::class, 'return_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Helper methods
    public function canBeApproved()
    {
        return $this->status === 'pending';
    }

    public function canBeRejected()
    {
        return $this->status === 'pending';
    }
}

