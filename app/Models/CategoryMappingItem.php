<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CategoryMappingItem extends Model
{
    use HasFactory;

    protected $connection = 'catalog_db';

    protected $fillable = [
        'profile_id',
        'xml_category',
        'system_category_id',
    ];

    protected $casts = [
        'profile_id' => 'integer',
        'system_category_id' => 'integer',
    ];

    /**
     * Profil ilişkisi
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(CategoryMappingProfile::class, 'profile_id');
    }

    /**
     * Sistem kategorisi ilişkisi
     */
    public function systemCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'system_category_id');
    }
}
