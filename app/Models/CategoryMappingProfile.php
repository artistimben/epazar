<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryMappingProfile extends Model
{
    use HasFactory;

    protected $connection = 'catalog_db';

    protected $fillable = [
        'name',
        'description',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Profildeki eşleştirmeler
     */
    public function items(): HasMany
    {
        return $this->hasMany(CategoryMappingItem::class, 'profile_id');
    }

    /**
     * Varsayılan profili getir
     */
    public static function getDefault()
    {
        return self::where('is_default', true)->first();
    }

    /**
     * Bu profili varsayılan yap (diğerlerini kaldır)
     */
    public function makeDefault()
    {
        // Önce tüm varsayılanları kaldır
        self::where('is_default', true)->update(['is_default' => false]);
        
        // Bu profili varsayılan yap
        $this->update(['is_default' => true]);
    }
}
