<div class="tree-item" data-level="{{ $level }}" data-category-id="{{ $category->id }}" data-category-name="{{ $category->name }}">
    <div class="tree-item-content" style="padding-left: {{ $level * 20 }}px;">
        @if($category->children && $category->children->count() > 0)
            <span class="tree-toggle">
                <i class="bi bi-chevron-right"></i>
            </span>
        @else
            <span class="tree-toggle-placeholder"></span>
        @endif
        
        <span class="tree-item-label" data-target-prefix="{{ $targetPrefix }}" data-category-id="{{ $category->id }}" data-category-name="{{ $category->name }}">
            <i class="bi bi-folder me-1"></i>
            {{ $category->name }}
            @if($category->children && $category->children->count() > 0)
                <span class="badge bg-secondary badge-sm ms-1">{{ $category->children->count() }}</span>
            @endif
        </span>
    </div>
    
    @if($category->children && $category->children->count() > 0)
        <div class="tree-children" style="display: none;">
            @foreach($category->children as $child)
                @include('admin.partials.category-tree-item', [
                    'category' => $child, 
                    'level' => $level + 1,
                    'targetPrefix' => $targetPrefix
                ])
            @endforeach
        </div>
    @endif
</div>



