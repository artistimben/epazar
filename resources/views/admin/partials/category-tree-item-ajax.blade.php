{{-- AJAX Lazy Loaded Category Tree Item --}}
@php
    $iconClass = $adminCategoryIcons[$index % count($adminCategoryIcons)];
    $bgColor = $adminCategoryColors[$index % count($adminCategoryColors)];
    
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
    $iconSize = max(36 - (($level - 1) * 4), 20);
    $fontSize = max(0.9 - (($level - 1) * 0.05), 0.75);
    $padding = max(8 - (($level - 1) * 2), 4);
@endphp

<div class="category-item mb-2 mt-2" data-id="{{ $category->id }}" data-level="{{ $level }}" data-loaded="false">
    <div class="category-card p-2 border rounded cursor-pointer" 
         onclick="selectCategory({{ $category->id }})" 
         style="background: {{ $cardBg }}; {{ $level > 1 ? 'border-left: 3px solid ' . $bgColor . ' !important;' : '' }}">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                {{-- Toggle Button for categories with children --}}
                @if($category->children_count > 0)
                    <button class="btn btn-sm btn-outline-secondary me-2" 
                            onclick="event.stopPropagation(); toggleArrowLazy({{ $category->id }}, {{ $level }})" 
                            style="padding: {{ max(4 - ($level - 1), 2) }}px {{ max(8 - (($level - 1) * 2), 4) }}px;">
                        <i class="bi bi-chevron-right" id="arrow-{{ $category->id }}" 
                           style="font-size: {{ max(14 - ($level - 1), 10) }}px;"></i>
                    </button>
                @else
                    <div class="me-2" style="width: {{ max(30 - (($level - 1) * 4), 20) }}px;"></div>
                @endif
                
                {{-- Category Icon --}}
                <div style="width: {{ $iconSize }}px; height: {{ $iconSize }}px; border-radius: {{ max(6 - $level, 3) }}px; display: flex; align-items: center; justify-content: center; background: {{ $level > 1 ? $bgColor . '40' : $bgColor }}; flex-shrink: 0; margin-right: {{ max(10 - $level, 6) }}px;">
                    @if($level > 1)
                        <i class="bi bi-circle-fill" style="font-size: {{ max(8 - $level, 4) }}px; color: {{ $bgColor }};"></i>
                    @else
                        <i class="bi {{ $iconClass }}" style="font-size: {{ max(1.1 - (($level - 1) * 0.15), 0.7) }}rem; color: white;"></i>
                    @endif
                </div>
                
                {{-- Category Info --}}
                <div>
                    <h6 class="mb-0" style="font-size: {{ $fontSize }}rem; font-weight: 500;">
                        {{ $category->name }}
                    </h6>
                    <small class="text-muted" style="font-size: {{ max(0.75 - (($level - 1) * 0.05), 0.65) }}rem;">
                        ID: {{ $category->id }}
                        @if($category->children_count > 0)
                            <span class="ms-1">• {{ $category->children_count }} alt</span>
                        @endif
                    </small>
                </div>
            </div>
            
            {{-- Action Buttons --}}
            <div class="btn-group btn-group-sm">
                <button class="btn btn-outline-primary btn-sm" 
                        onclick="event.stopPropagation(); editCategory({{ $category->id }})"
                        style="padding: {{ max(4 - ($level - 1), 1) }}px {{ max(8 - ($level - 1), 4) }}px; font-size: {{ max(0.85 - (($level - 1) * 0.05), 0.7) }}rem;">
                    <i class="bi bi-pencil" style="font-size: {{ max(0.85 - (($level - 1) * 0.05), 0.7) }}rem;"></i>
                </button>
                <button class="btn btn-outline-danger btn-sm" 
                        onclick="event.stopPropagation(); deleteCategory({{ $category->id }})"
                        style="padding: {{ max(4 - ($level - 1), 1) }}px {{ max(8 - ($level - 1), 4) }}px; font-size: {{ max(0.85 - (($level - 1) * 0.05), 0.7) }}rem;">
                    <i class="bi bi-trash" style="font-size: {{ max(0.85 - (($level - 1) * 0.05), 0.7) }}rem;"></i>
                </button>
            </div>
        </div>
    </div>
    
    {{-- Children Container (Loaded via AJAX) --}}
    @if($category->children_count > 0)
        <div class="subcategories ms-4" id="subcategories-{{ $category->id }}" style="display: none;">
            {{-- Alt kategoriler AJAX ile yüklenecek --}}
        </div>
    @endif
</div>

