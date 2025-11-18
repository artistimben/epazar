<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorIntegration extends Model
{
    protected $connection = 'integrations_db';

    protected $fillable = [
        'vendor_id',
        'name',
        'type',
        'provider',
        'configuration',
        'is_active',
        'last_sync_at',
        'error_count',
        'success_rate',
        'last_test_at',
        'test_status',
        'error_message',
    ];

    protected $casts = [
        'configuration' => 'array',
        'is_active' => 'boolean',
        'last_sync_at' => 'datetime',
        'last_test_at' => 'datetime',
        'success_rate' => 'decimal:2',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}
