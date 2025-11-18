<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnItem extends Model
{
    use HasFactory, HasUuids;

    protected $connection = 'orders_db';
    protected $table = 'return_items';

    protected $fillable = [
        'return_id',
        'order_item_id',
        'product_id',
        'vendor_id',
        'product_name',
        'product_sku',
        'quantity',
        'max_quantity',
        'unit_price',
        'refund_amount',
        'condition',
        'condition_notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'refund_amount' => 'decimal:2',
    ];

    // İlişkiler
    public function returnRequest()
    {
        return $this->belongsTo(ReturnRequest::class, 'return_id');
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}

