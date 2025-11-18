{{-- Recursive Category Tree Item --}}
@php
    $level = $level ?? 0;
    $adminCategoryIcons = $adminCategoryIcons ?? [
        'bi-laptop', 'bi-phone', 'bi-tv', 'bi-headphones', 'bi-camera', 
        'bi-watch', 'bi-bag', 'bi-house', 'bi-car-front', 'bi-book',
        'bi-gift', 'bi-heart-pulse', 'bi-bicycle', 'bi-palette', 'bi-music-note'
    ];
    $adminCategoryColors = $adminCategoryColors ?? [
        '#8B5CF6', '#3B82F6', '#10B981', '#F59E0B', '#EF4444',
        '#EC4899', '#6366F1', '#14B8A6', '#F97316', '#8B5CF6',
        '#06B6D4', '#84CC16', '#A855F7', '#F43F5E', '#0EA5E9'
    ];
    $iconClass = $adminCategoryIcons[$loop->index % count($adminCategoryIcons)];
    $bgColor = $adminCategoryColors[$loop->index % count($adminCategoryColors)];
    
    // Arka plan rengini seviyeye göre ayarla
    $backgrounds = [
        0 => '#ffffff',
        1 => '#f8f9fa', 
        2 => '#ffffff',
        3 => '#fafbfc',
        4 => '#ffffff'
    ];
    $cardBg = $backgrounds[$level % 5] ?? '#ffffff';
    
    // Padding ve icon boyutlarını seviyeye göre ayarla
    if ($level == 0) {
        $iconSize = 48;
        $fontSize = 1.0;
        $padding = 12;
    } else {
        $iconSize = max(36 - (($level - 1) * 4), 20);
        $fontSize = max(0.9 - (($level - 1) * 0.05), 0.75);
        $padding = max(8 - (($level - 1) * 2), 4);
    }
@endphp

<div class="category-item mb-2 {{ $level > 0 ? 'mt-2' : '' }}" data-id="{{ $category->id }}" data-level="{{ $level }}" data-loaded="false">
    <div class="category-card {{ $level == 0 ? 'p-3' : 'p-2' }} border rounded cursor-pointer" 
         onclick="selectCategory({{ $category->id }})" 
         style="background: {{ $cardBg }}; {{ $level > 1 ? 'border-left: 3px solid ' . $bgColor . ' !important;' : '' }}">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                {{-- Toggle Button for categories with children --}}
                @if(isset($category->children_count) && $category->children_count > 0)
                    <button class="btn btn-sm btn-outline-secondary {{ $level == 0 ? 'me-2' : 'me-2' }}" 
                            onclick="event.stopPropagation(); toggleArrowLazy({{ $category->id }}, {{ $level }})" 
                            style="padding: {{ $level == 0 ? '6px 10px' : max(4 - ($level - 1), 2) . 'px ' . max(8 - (($level - 1) * 2), 4) . 'px' }};">
                        <i class="bi bi-chevron-right" id="arrow-{{ $category->id }}" 
                           style="font-size: {{ $level == 0 ? '14' : max(14 - ($level - 1), 10) }}px;"></i>
                    </button>
                @else
                    <div class="{{ $level == 0 ? 'me-4' : 'me-2' }}" style="width: {{ $level == 0 ? '40' : max(30 - (($level - 1) * 4), 20) }}px;"></div>
                @endif
                
                {{-- Category Icon --}}
                <div style="width: {{ $iconSize }}px; height: {{ $iconSize }}px; border-radius: {{ max(6 - $level, 3) }}px; display: flex; align-items: center; justify-content: center; background: {{ $level > 1 ? $bgColor . '40' : $bgColor }}; flex-shrink: 0; margin-right: {{ max(10 - $level, 6) }}px;">
                    @if($level > 1)
                        <i class="bi bi-circle-fill" style="font-size: {{ max(8 - $level, 4) }}px; color: {{ $bgColor }};"></i>
                    @else
                        <i class="bi {{ $iconClass }}" style="font-size: {{ max(1.1 - ($level * 0.15), 0.7) }}rem; color: white;"></i>
                    @endif
                </div>
                
                {{-- Category Info --}}
                <div>
                    <h6 class="mb-{{ $level == 0 ? '1' : '0' }}" style="font-size: {{ $fontSize }}rem; font-weight: {{ $level == 0 ? '600' : '500' }};">
                        {{ $category->name }}
                    </h6>
                    @if($level == 0)
                        <span class="badge bg-primary">{{ $category->children_count ?? 0 }} alt kategori</span>
                    @else
                        <small class="text-muted" style="font-size: {{ max(0.75 - (($level - 1) * 0.05), 0.65) }}rem;">
                            ID: {{ $category->id }}
                            @if(isset($category->children_count) && $category->children_count > 0)
                                <span class="ms-1">• {{ $category->children_count }} alt</span>
                            @endif
                        </small>
                    @endif
                </div>
            </div>
            
            {{-- Action Buttons --}}
            <div class="btn-group btn-group-sm">
                <button class="btn btn-outline-primary btn-sm" 
                        onclick="event.stopPropagation(); editCategory({{ $category->id }})"
                        style="padding: {{ max(4 - $level, 1) }}px {{ max(8 - $level, 4) }}px; font-size: {{ max(0.85 - ($level * 0.05), 0.7) }}rem;">
                    <i class="bi bi-pencil" style="font-size: {{ max(0.85 - ($level * 0.05), 0.7) }}rem;"></i>
                </button>
                <button class="btn btn-outline-danger btn-sm" 
                        onclick="event.stopPropagation(); deleteCategory({{ $category->id }})"
                        style="padding: {{ max(4 - $level, 1) }}px {{ max(8 - $level, 4) }}px; font-size: {{ max(0.85 - ($level * 0.05), 0.7) }}rem;">
                    <i class="bi bi-trash" style="font-size: {{ max(0.85 - ($level * 0.05), 0.7) }}rem;"></i>
                </button>
            </div>
        </div>
    </div>
    
    {{-- Children Container (Loaded via AJAX for lazy loading) --}}
    @if(isset($category->children_count) && $category->children_count > 0)
        <div class="subcategories ms-4" id="subcategories-{{ $category->id }}" style="display: none;">
            {{-- Alt kategoriler AJAX ile yüklenecek --}}
        </div>
    @endif
</div>
