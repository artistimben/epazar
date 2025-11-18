<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    use HasFactory;

    protected $connection = 'orders_db';

    protected $fillable = [
        'order_id',
        'vendor_id',
        'tracking_number',
        'carrier',
        'status',
        'shipping_address',
        'weight',
        'package_size',
        'shipping_cost',
        'notes',
        'tracking_history',
        'shipped_at',
        'delivered_at'
    ];

    protected $casts = [
        'shipping_address' => 'array',
        'tracking_history' => 'array',
        'weight' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInTransit($query)
    {
        return $query->where('status', 'in_transit');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function addTrackingUpdate($status, $description, $location = null)
    {
        $history = $this->tracking_history ?? [];
        
        $history[] = [
            'status' => $status,
            'description' => $description,
            'location' => $location,
            'timestamp' => now()->toDateTimeString()
        ];
        
        $this->update(['tracking_history' => $history]);
    }

    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'pending' => 'Beklemede',
            'picked_up' => 'Toplandı',
            'in_transit' => 'Yolda',
            'out_for_delivery' => 'Dağıtımda',
            'delivered' => 'Teslim Edildi',
            'failed' => 'Başarısız',
            'returned' => 'İade Edildi'
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        $colors = [
            'pending' => 'warning',
            'picked_up' => 'info',
            'in_transit' => 'primary',
            'out_for_delivery' => 'info',
            'delivered' => 'success',
            'failed' => 'danger',
            'returned' => 'danger'
        ];
        return $colors[$this->status] ?? 'secondary';
    }
}

