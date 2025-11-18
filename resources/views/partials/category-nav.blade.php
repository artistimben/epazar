<!-- Category Navigation with Mega Menu -->
<nav class="category-nav" style="background: white; border-bottom: 1px solid var(--border-color); padding: 12px 0; position: relative; z-index: 10000; overflow: visible;">
    <div class="container" style="position: static; overflow: visible;">
        <div style="display: flex; align-items: center; gap: 20px; overflow: visible; position: relative;">
            <!-- Tüm Kategoriler Butonu -->
            <div class="all-categories" style="position: static; flex-shrink: 0;">
                <button class="all-categories-btn" id="allCategoriesBtn" style="background: var(--primary-purple); color: white; border: none; padding: 10px 20px; border-radius: 6px; display: flex; align-items: center; gap: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    <i class="bi bi-list" style="font-size: 1.2rem;"></i>
                    <span>Tüm kategoriler</span>
                    <i class="bi bi-chevron-down" style="font-size: 0.8rem; margin-left: 4px;"></i>
                </button>
                
                <!-- Mega Menu -->
                <div class="mega-menu" id="megaMenu" style="position: fixed; width: 950px; max-width: calc(100vw - 40px); background: white; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 10050; margin-top: 8px;">
                    <div class="mega-menu-content" style="display: flex; min-height: 400px;">
                        <!-- Left Side - Categories List -->
                        <div class="mega-menu-left" style="width: 280px; border-right: 1px solid var(--border-color); padding: 20px; background: #f8f9fa;">
                            <h3 class="mega-menu-title" style="font-size: 1.1rem; font-weight: 700; margin-bottom: 15px; color: var(--text-primary);">Kategoriler</h3>
                            <ul class="mega-menu-categories" style="list-style: none; padding: 0; margin: 0;">
                                @if(isset($mainCategories))
                                @foreach($mainCategories as $index => $category)
                                <li class="mega-menu-category {{ $index === 0 ? 'active' : '' }}" data-category-id="{{ $category->id }}" style="padding: 10px 12px; margin-bottom: 4px; border-radius: 6px; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;">
                                    <span class="mega-menu-category-name" style="font-size: 0.85rem; font-weight: 500;">{{ $category->name }}</span>
                                    @if($category->children && $category->children->count() > 0)
                                    <i class="bi bi-chevron-right ms-auto" style="font-size: 0.8rem;"></i>
                                    @endif
                                </li>
                                @endforeach
                                @endif
                            </ul>
                        </div>
                        
                        <!-- Right Side - Subcategories -->
                        <div class="mega-menu-right" style="flex: 1; padding: 20px; overflow-y: auto; max-height: 500px;">
                            @if(isset($mainCategories))
                            @foreach($mainCategories as $index => $category)
                            <div class="mega-menu-subcategories {{ $index === 0 ? 'active' : '' }}" id="subcategories-{{ $category->id }}">
                                <h4 style="font-size: 1rem; font-weight: 700; margin-bottom: 15px; color: var(--primary-purple);">{{ $category->name }}</h4>
                                @if($category->children && $category->children->count() > 0)
                                <div class="row g-3">
                                    @foreach($category->children as $child)
                                    <div class="col-6">
                                        <a href="{{ route('categories.show', $child->slug) }}" class="mega-menu-subcategory" style="display: block; padding: 10px; border: 1px solid #e9ecef; border-radius: 8px; text-decoration: none; transition: all 0.3s ease;">
                                            <span style="font-size: 0.8rem; font-weight: 600; color: var(--text-primary);">{{ $child->name }}</span>
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <p class="text-muted">Alt kategori yok</p>
                                @endif
                            </div>
                            @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Dynamic Top Menu Items (Horizontal) -->
            @if(isset($topMenuItems) && $topMenuItems->count() > 0)
            <div class="menu-items-horizontal" style="display: flex; align-items: center; gap: 12px; flex: 1; overflow-x: auto; overflow-y: visible;">
                @foreach($topMenuItems as $menuItem)
                <div class="menu-item-dropdown" style="position: static; flex-shrink: 0;">
                    <a href="{{ $menuItem->category ? route('categories.show', $menuItem->category->slug) : '#' }}" 
                       class="menu-item menu-card" 
                       style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; text-decoration: none; color: #2d3748; font-size: 12px; font-weight: 500; padding: 8px 12px; border-radius: 8px; transition: all 0.3s ease; background: white; border: 1px solid #e2e8f0; min-width: 100px; white-space: nowrap;">
                        
                        @if($menuItem->icon_image)
                        <img src="{{ asset('storage/' . $menuItem->icon_image) }}" 
                             style="width: 24px; height: 24px; object-fit: cover; border-radius: 4px;" 
                             alt="{{ $menuItem->title }}">
                        @elseif($menuItem->icon)
                        <div style="width: 24px; height: 24px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi {{ $menuItem->icon }}" style="font-size: 12px; color: white;"></i>
                        </div>
                        @endif
                        
                        <span style="font-size: 12px; font-weight: 600; text-align: center; line-height: 1.2;">{{ $menuItem->title }}</span>
                        
                        @if($menuItem->badge_text)
                        <span style="background-color: {{ $menuItem->badge_color ?? '#ff6a00' }}; 
                                     color: white; 
                                     padding: 1px 6px; 
                                     border-radius: 8px; 
                                     font-size: 9px; 
                                     font-weight: 600; 
                                     line-height: 1.2;">
                            {{ $menuItem->badge_text }}
                        </span>
                        @endif
                    </a>
                    
                    @if($menuItem->category && $menuItem->category->children && $menuItem->category->children->count() > 0)
                    <div class="category-dropdown" style="position: fixed; min-width: 600px; max-width: min(800px, calc(100vw - 40px)); background: white; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); z-index: 10060; padding: 20px; animation: fadeInDown 0.3s ease;">
                        <h6 style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 15px; letter-spacing: 0.5px;">
                            {{ $menuItem->category->name }}
                        </h6>
                        
                        <!-- Alt Kategoriler Grid -->
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 15px;">
                            @foreach($menuItem->category->children as $child)
                            <a href="{{ route('categories.show', $child->slug) }}" 
                               class="dropdown-category-link"
                               style="display: block; padding: 10px 12px; color: #2d3748; text-decoration: none; font-size: 13px; border-radius: 6px; transition: all 0.2s; border: 1px solid #e2e8f0; text-align: center; background: #f8f9fa;">
                                {{ $child->name }}
                            </a>
                            @endforeach
                        </div>
                        
                        <a href="{{ route('categories.show', $menuItem->category->slug) }}" 
                           style="display: inline-block; padding: 8px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; font-size: 12px; border-radius: 6px; font-weight: 600; transition: all 0.2s;">
                            Tüm ürünleri gör →
                        </a>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</nav>

<style>
    /* Mega Menu Styles */
    .mega-menu {
        display: none;
    }
    
    .mega-menu.show {
        display: block !important;
    }
    
    .mega-menu-subcategories {
        display: none;
    }
    
    .mega-menu-subcategories.active {
        display: block !important;
    }
    
    .category-dropdown {
        display: none;
    }
    
    .category-dropdown.show {
        display: block !important;
    }
    
    .all-categories-btn:hover {
        background: var(--theme-primary) !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(133, 60, 241, 0.3);
    }
    
    .mega-menu-category {
        color: var(--text-secondary);
    }
    
    .mega-menu-category:hover {
        background: #e9ecef !important;
        color: var(--primary-purple) !important;
    }
    
    .mega-menu-category.active {
        background: var(--primary-purple) !important;
        color: white !important;
    }
    
    .mega-menu-category.active .mega-menu-category-name {
        color: white !important;
    }
    
    .mega-menu-subcategory:hover {
        background: #f8f9fa !important;
        border-color: var(--primary-purple) !important;
        transform: translateX(4px);
    }
    
    /* Menu Cards */
    .menu-card {
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }

    .menu-card:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        border-color: transparent !important;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2) !important;
    }
    
    .menu-card:hover span {
        color: white !important;
    }
    
    .menu-card:hover i {
        color: white !important;
    }

    .menu-card:hover div {
        background: rgba(255, 255, 255, 0.2) !important;
    }

    /* Dropdown Menu Styles */
    .menu-item-dropdown {
        z-index: 1;
    }

    .menu-item-dropdown:hover {
        z-index: 10060;
    }

    .dropdown-category-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        transform: translateY(-2px);
        border-color: transparent !important;
    }

    /* Horizontal Menu Scrollbar - Hide scrollbar but keep functionality */
    .menu-items-horizontal {
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE and Edge */
    }
    
    .menu-items-horizontal::-webkit-scrollbar {
        display: none; /* Chrome, Safari, Opera */
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- Script moved to bottom of body in layouts/app.blade.php -->

