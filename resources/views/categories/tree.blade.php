@extends('layouts.app')

@section('title', 'Kategori Ağacı - Ticaret Marketplace')

@section('styles')
<style>
:root {
    --alibaba-orange: #FF6A00;
    --alibaba-dark-orange: #E55A00;
    --alibaba-blue: #1890FF;
    --alibaba-dark-blue: #096DD9;
    --alibaba-gray: #F5F5F5;
    --alibaba-dark-gray: #262626;
    --alibaba-text: #333333;
    --alibaba-light-gray: #FAFAFA;
    --alibaba-border: #E8E8E8;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: var(--alibaba-light-gray);
    min-height: 100vh;
    color: var(--alibaba-text);
}

/* Top Utility Bar */
.top-utility-bar {
    background-color: var(--alibaba-dark-gray);
    color: white;
    padding: 8px 0;
    font-size: 12px;
}

.top-utility-bar .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.top-utility-bar .left-links a {
    color: white;
    text-decoration: none;
    margin-right: 15px;
    font-size: 11px;
}

.top-utility-bar .right-links a {
    color: white;
    text-decoration: none;
    margin-left: 15px;
    font-size: 11px;
}

.top-utility-bar .right-links a:hover {
    color: var(--alibaba-orange);
}

/* Main Header */
.main-header {
    background-color: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 15px 0;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.main-header .container {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo-section {
    display: flex;
    align-items: center;
}

.logo-section .logo {
    font-size: 24px;
    font-weight: bold;
    color: var(--alibaba-orange);
    text-decoration: none;
}

.logo-section .logo:hover {
    color: var(--alibaba-dark-orange);
}

.search-section {
    flex: 1;
    max-width: 500px;
    margin: 0 30px;
    position: relative;
}

.search-section .search-input {
    width: 100%;
    padding: 12px 45px 12px 15px;
    border: 2px solid var(--alibaba-border);
    border-radius: 25px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s ease;
}

.search-section .search-input:focus {
    border-color: var(--alibaba-orange);
}

.search-section .search-btn {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    background-color: var(--alibaba-orange);
    color: white;
    border: none;
    border-radius: 20px;
    padding: 8px 15px;
    cursor: pointer;
    font-size: 12px;
    transition: background-color 0.3s ease;
}

.search-section .search-btn:hover {
    background-color: var(--alibaba-dark-orange);
}

.user-actions {
    display: flex;
    align-items: center;
    gap: 20px;
}

.user-actions .action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: var(--alibaba-text);
    font-size: 11px;
    transition: color 0.3s ease;
}

.user-actions .action-btn:hover {
    color: var(--alibaba-orange);
}

.user-actions .action-btn i {
    font-size: 20px;
    margin-bottom: 2px;
}

/* Page Content */
.page-content-wrapper {
    background-color: white;
    margin: 20px auto;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

.page-header {
    background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
    color: white;
    padding: 40px 0;
    text-align: center;
}

.page-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.page-header .lead {
    font-size: 1.1rem;
    opacity: 0.9;
}

.page-body {
    padding: 40px;
}

/* Category Tree */
.category-tree {
    max-width: 1200px;
    margin: 0 auto;
}

.category-level-1 {
    margin-bottom: 30px;
}

.category-level-1 .category-item {
    background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
    color: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
}

.category-level-1 .category-name {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.category-level-1 .category-description {
    opacity: 0.9;
    font-size: 1rem;
}

.category-level-2 {
    margin-left: 30px;
    margin-top: 15px;
}

.category-level-2 .category-item {
    background: linear-gradient(135deg, var(--alibaba-blue) 0%, var(--alibaba-dark-blue) 100%);
    color: white;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 15px;
    box-shadow: 0 3px 12px rgba(24, 144, 255, 0.3);
}

.category-level-2 .category-name {
    font-size: 1.2rem;
    font-weight: 600;
}

.category-level-3 {
    margin-left: 30px;
    margin-top: 10px;
}

.category-level-3 .category-item {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: white;
    padding: 12px 18px;
    border-radius: 8px;
    margin-bottom: 10px;
    box-shadow: 0 2px 10px rgba(16, 185, 129, 0.3);
}

.category-level-3 .category-name {
    font-size: 1rem;
    font-weight: 500;
}

.category-level-4 {
    margin-left: 30px;
    margin-top: 8px;
}

.category-level-4 .category-item {
    background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
    color: white;
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 8px;
    box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
    transition: all 0.3s ease;
}

.category-level-4 .category-item:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
}

.category-level-4 .category-name {
    font-size: 0.9rem;
    font-weight: 500;
}

.category-stats {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
    padding: 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    min-width: 120px;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--alibaba-orange);
    margin-bottom: 5px;
}

.stat-label {
    color: var(--alibaba-text);
    font-size: 0.9rem;
    font-weight: 500;
}

.toggle-btn {
    background: var(--alibaba-orange);
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.8rem;
    margin-left: 10px;
    transition: background-color 0.3s ease;
}

.toggle-btn:hover {
    background: var(--alibaba-dark-orange);
}

/* Responsive */
@media (max-width: 768px) {
    .main-header .container {
        flex-direction: column;
        gap: 15px;
    }
    
    .search-section {
        margin: 0;
        max-width: 100%;
    }
    
    .user-actions {
        gap: 15px;
    }
    
    .page-header h1 {
        font-size: 2rem;
    }
    
    .page-body {
        padding: 20px;
    }
    
    .category-level-2,
    .category-level-3,
    .category-level-4 {
        margin-left: 15px;
    }
    
    .category-stats {
        gap: 15px;
    }
    
    .stat-item {
        min-width: 100px;
        padding: 15px;
    }
}

@media (max-width: 576px) {
    .top-utility-bar .container {
        flex-direction: column;
        gap: 8px;
    }
    
    .user-actions .action-btn {
        font-size: 10px;
    }
    
    .user-actions .action-btn i {
        font-size: 16px;
    }
    
    .category-level-2,
    .category-level-3,
    .category-level-4 {
        margin-left: 10px;
    }
}
</style>
@endsection

@section('content')
<!-- Top Utility Bar -->
<div class="top-utility-bar">
    <div class="container">
        <div class="left-links">
            <a href="#">Teslimat Adresi</a>
            <a href="#">İletişim</a>
            <a href="#">Yardım</a>
        </div>
        <div class="right-links">
            <a href="{{ route('home') }}">Ana Sayfa</a>
            <a href="#">Hesabım</a>
            <a href="#">Üye Ol</a>
            <a href="#">Giriş Yap</a>
            <a href="#">Satıcı Girişi</a>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header">
    <div class="container">
        <div class="logo-section">
            <a href="{{ route('home') }}" class="logo">Ticaret Marketplace</a>
        </div>
        
        <div class="search-section">
            <input type="text" class="search-input" placeholder="Ürün, kategori veya satıcı ara...">
            <button class="search-btn">Ara</button>
        </div>
        
        <div class="user-actions">
            <a href="#" class="action-btn">
                <i class="bi bi-person"></i>
                <span>Hesabım</span>
            </a>
            <a href="#" class="action-btn">
                <i class="bi bi-heart"></i>
                <span>Favoriler</span>
            </a>
            <a href="{{ route('sepet.index') }}" class="action-btn">
                <i class="bi bi-cart"></i>
                <span>Sepetim</span>
            </a>
            <a href="#" class="action-btn">
                <i class="bi bi-chat"></i>
                <span>Mesajlar</span>
            </a>
        </div>
    </div>
</header>

<!-- Page Content -->
<div class="container">
    <div class="page-content-wrapper">
        <!-- Page Header -->
        <div class="page-header">
            <div class="container">
                <h1>Kategori Ağacı</h1>
                <p class="lead">4 seviyeli kategori yapısı</p>
            </div>
        </div>
        
        <!-- Page Body -->
        <div class="page-body">
            <!-- Category Statistics -->
            <div class="category-stats">
                <div class="stat-item">
                    <div class="stat-number">{{ $categories->count() }}</div>
                    <div class="stat-label">1. Seviye (Ana)</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $categories->sum(function($cat) { return $cat->children->count(); }) }}</div>
                    <div class="stat-label">2. Seviye</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $categories->sum(function($cat) { return $cat->children->sum(function($child) { return $child->children->count(); }); }) }}</div>
                    <div class="stat-label">3. Seviye</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $categories->sum(function($cat) { return $cat->children->sum(function($child) { return $child->children->sum(function($grandchild) { return $grandchild->children->count(); }); }); }) }}</div>
                    <div class="stat-label">4. Seviye</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ \App\Models\Category::count() }}</div>
                    <div class="stat-label">Toplam Kategori</div>
                </div>
            </div>

            <!-- Category Tree -->
            <div class="category-tree">
                @foreach($categories as $category)
                    <div class="category-level-1">
                        <div class="category-item">
                            <div class="category-name">
                                {{ $category->name }}
                                <button class="toggle-btn" onclick="toggleCategory({{ $category->id }})">
                                    <i class="bi bi-chevron-down" id="icon-{{ $category->id }}"></i>
                                </button>
                            </div>
                            @if($category->description)
                                <div class="category-description">{{ $category->description }}</div>
                            @endif
                        </div>

                        <div class="category-level-2" id="level2-{{ $category->id }}">
                            @foreach($category->children as $child)
                                <div class="category-item">
                                    <div class="category-name">
                                        {{ $child->name }}
                                        @if($child->children->count() > 0)
                                            <button class="toggle-btn" onclick="toggleCategory({{ $child->id }})">
                                                <i class="bi bi-chevron-down" id="icon-{{ $child->id }}"></i>
                                            </button>
                                        @endif
                                    </div>

                                    <div class="category-level-3" id="level3-{{ $child->id }}">
                                        @foreach($child->children as $grandchild)
                                            <div class="category-item">
                                                <div class="category-name">
                                                    {{ $grandchild->name }}
                                                    @if($grandchild->children->count() > 0)
                                                        <button class="toggle-btn" onclick="toggleCategory({{ $grandchild->id }})">
                                                            <i class="bi bi-chevron-down" id="icon-{{ $grandchild->id }}"></i>
                                                        </button>
                                                    @endif
                                                </div>

                                                <div class="category-level-4" id="level4-{{ $grandchild->id }}">
                                                    @foreach($grandchild->children as $greatGrandchild)
                                                        <div class="category-item">
                                                            <div class="category-name">{{ $greatGrandchild->name }}</div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
function toggleCategory(categoryId) {
    const level2 = document.getElementById(`level2-${categoryId}`);
    const level3 = document.getElementById(`level3-${categoryId}`);
    const level4 = document.getElementById(`level4-${categoryId}`);
    const icon = document.getElementById(`icon-${categoryId}`);
    
    // Toggle visibility
    if (level2) {
        level2.style.display = level2.style.display === 'none' ? 'block' : 'none';
    }
    if (level3) {
        level3.style.display = level3.style.display === 'none' ? 'block' : 'none';
    }
    if (level4) {
        level4.style.display = level4.style.display === 'none' ? 'block' : 'none';
    }
    
    // Toggle icon
    if (icon) {
        icon.classList.toggle('bi-chevron-down');
        icon.classList.toggle('bi-chevron-up');
    }
}

// Initially hide all sub-levels
document.addEventListener('DOMContentLoaded', function() {
    const level2Elements = document.querySelectorAll('.category-level-2');
    const level3Elements = document.querySelectorAll('.category-level-3');
    const level4Elements = document.querySelectorAll('.category-level-4');
    
    level2Elements.forEach(el => el.style.display = 'none');
    level3Elements.forEach(el => el.style.display = 'none');
    level4Elements.forEach(el => el.style.display = 'none');
});
</script>
@endsection
