<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'section',
        'title',
        'url',
        'icon',
        'button_text',
        'sort_order',
        'is_active',
        'extra_data'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'extra_data' => 'array',
        'sort_order' => 'integer'
    ];

    // Scope for active items
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for section
    public function scopeSection($query, $section)
    {
        return $query->where('section', $section);
    }

    // Scope for ordered items
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    // Get items by section
    public static function getBySection($section)
    {
        return self::active()
            ->section($section)
            ->ordered()
            ->get();
    }

    // Get all footer data organized by section
    public static function getFooterData()
    {
        $sections = ['kurumsal', 'ticaret', 'social', 'mobile', 'support'];
        $footerData = [];

        foreach ($sections as $section) {
            $footerData[$section] = self::getBySection($section);
        }

        return $footerData;
    }

    // Get section display names
    public static function getSectionNames()
    {
        return [
            'kurumsal' => 'Kurumsal',
            'ticaret' => 'Ticaret',
            'social' => 'Bizi Takip Edin',
            'mobile' => 'Mobil Uygulamalar',
            'support' => 'Destek'
        ];
    }

    // Get section name by key
    public function getSectionNameAttribute()
    {
        $names = self::getSectionNames();
        return $names[$this->section] ?? $this->section;
    }
}
