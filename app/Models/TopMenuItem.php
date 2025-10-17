<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TopMenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'icon',
        'icon_image',
        'badge_text',
        'badge_color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * İlişki: TopMenuItem -> Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope: Sadece aktif menü öğelerini getir
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Sıralı olarak getir
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}

