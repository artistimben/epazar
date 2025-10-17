<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorConversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'customer_id',
        'subject',
        'status',
        'last_message_id',
        'last_message_at',
        'unread_vendor_count',
        'unread_customer_count'
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function lastMessage(): BelongsTo
    {
        return $this->belongsTo(VendorMessage::class, 'last_message_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(VendorMessage::class, 'parent_id', 'id');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function close()
    {
        $this->update(['status' => 'closed']);
    }

    public function reopen()
    {
        $this->update(['status' => 'open']);
    }
}

