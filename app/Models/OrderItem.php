<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory, HasUuids;

    protected $connection = 'orders_db';
    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'product_id',
        'vendor_id',
        'product_name',
        'product_sku',
        'product_image',
        'product_attributes',
        'price',
        'quantity',
        'tax_rate',
        'tax_amount',
        'discount_amount',
        'total',
        'status',
        'is_returnable',
        'return_deadline',
    ];

    protected $casts = [
        'product_attributes' => 'array',
        'price' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'is_returnable' => 'boolean',
        'return_deadline' => 'datetime',
    ];

    // İlişkiler
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Helper methods
    public function canBeReturned()
    {
        if (!$this->is_returnable) {
            return false;
        }

        if ($this->return_deadline && now()->isAfter($this->return_deadline)) {
            return false;
        }

        return in_array($this->status, ['delivered']);
    }
}
