<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorApiKey extends Model
{
    protected $connection = 'integrations_db';

    protected $fillable = [
        'vendor_id',
        'api_key',
        'secret_key',
        'is_active',
        'permissions',
        'rate_limit',
        'last_used_at',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}
