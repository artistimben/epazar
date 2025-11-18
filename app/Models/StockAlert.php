<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAlert extends Model
{
    use HasFactory;

    protected $connection = 'products_db';

    protected $fillable = [
        'vendor_id',
        'product_id',
        'threshold',
        'current_stock',
        'alert_type',
        'status',
        'notification_sent',
        'resolved_at'
    ];

    protected $casts = [
        'notification_sent' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeLowStock($query)
    {
        return $query->where('alert_type', 'low_stock');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('alert_type', 'out_of_stock');
    }

    public function getAlertTypeLabelAttribute(): string
    {
        $labels = [
            'low_stock' => 'Düşük Stok',
            'out_of_stock' => 'Stokta Yok',
            'restock_needed' => 'Stok Gerekli'
        ];
        return $labels[$this->alert_type] ?? $this->alert_type;
    }

    public function getSeverityAttribute(): string
    {
        if ($this->alert_type == 'out_of_stock') {
            return 'danger';
        } elseif ($this->alert_type == 'low_stock') {
            return 'warning';
        }
        return 'info';
    }
}

