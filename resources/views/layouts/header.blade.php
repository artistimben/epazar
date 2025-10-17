<!-- Top Utility Bar -->
<div class="top-utility-bar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="utility-links">
                    <a href="#" class="utility-link">İndirim Kuponlarım</a>
                    <span class="divider">|</span>
                    <a href="#" class="utility-link">{{ $siteName ?? 'Boztech Epazar' }}'da Satış Yap</a>
                    <span class="divider">|</span>
                    <a href="#" class="utility-link">Hakkımızda</a>
                    <span class="divider">|</span>
                    <a href="#" class="utility-link">Yardım & Destek</a>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <div class="utility-right">
                    <a href="#" class="utility-link premium">{{ str_replace(' Epazar', '', $siteName ?? 'Boztech Epazar') }} Premium</a>
                    <span class="divider">|</span>
                    <a href="#" class="utility-link">Müşteri Hizmetleri</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header">
    <div class="container">
        <div class="row align-items-center">
            <!-- Logo -->
            <div class="col-lg-2 col-md-3">
                <div class="logo-section">
                    <a href="/" class="logo">
                        <span class="logo-text">{{ $siteName ?? 'Boztech Epazar' }}</span>
                    </a>
                </div>
            </div>
            
            <!-- Search Bar -->
            <div class="col-lg-6 col-md-5">
                <div class="search-section">
                    <form class="search-form">
                        <div class="search-input-group">
                            <input type="text" class="search-input" placeholder="Aradığınız ürün, kategori veya markayı yazınız">
                            <button type="submit" class="search-btn">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- User Actions -->
            <div class="col-lg-4 col-md-4">
                <div class="user-actions">
                    <!-- Account -->
                    <div class="action-item account-item dropdown-toggle" id="accountDropdown">
                        <i class="bi bi-person"></i>
                        <div class="action-text">
                            <span class="action-label">Hesabım</span>
                            <span class="user-name">{{ Auth::check() ? Auth::user()->name : 'Giriş Yap' }}</span>
                        </div>
                        <i class="bi bi-chevron-down dropdown-arrow"></i>
                        
                        <!-- Dropdown Menu -->
                        <div class="account-dropdown">
                            @auth
                                <div class="dropdown-section">
                                    <div class="premium-banner">
                                        <span class="premium-text">PREMIUM ile 1,00 TL'ye</span>
                                    </div>
                                    <div class="premium-benefit">
                                        <i class="bi bi-box-seam"></i>
                                        <span>Kargo bedava</span>
                                    </div>
                                </div>
                                
                                <div class="dropdown-divider"></div>
                                
                                <div class="dropdown-section">
                                    <a href="/musteri" class="dropdown-link">
                                        <i class="bi bi-list-ul"></i>
                                        Siparişlerim
                                    </a>
                                    <a href="#" class="dropdown-link">
                                        <i class="bi bi-chat-dots"></i>
                                        Soru ve Taleplerim
                                    </a>
                                    <a href="#" class="dropdown-link">
                                        <i class="bi bi-star"></i>
                                        Sana Özel Fırsatlar
                                    </a>
                                    <a href="#" class="dropdown-link">
                                        <i class="bi bi-credit-card"></i>
                                        Ödeme Yöntemlerim
                                    </a>
                                    <a href="/musteri/profil" class="dropdown-link">
                                        <i class="bi bi-person-gear"></i>
                                        Kullanıcı Bilgilerim
                                    </a>
                                    <a href="#" class="dropdown-link">
                                        <i class="bi bi-star-fill"></i>
                                        Değerlendirmelerim
                                    </a>
                                </div>
                                
                                <div class="dropdown-divider"></div>
                                
                                <div class="dropdown-section">
                                    <a href="/musteri/favorilerim" class="dropdown-link">
                                        <i class="bi bi-heart"></i>
                                        Beğendiklerim
                                    </a>
                                    <a href="#" class="dropdown-link">
                                        <i class="bi bi-list"></i>
                                        Tüm Listelerim
                                    </a>
                                </div>
                                
                                <div class="dropdown-divider"></div>
                                
                                <div class="dropdown-section">
                                    <a href="/musteri/kuponlarim" class="dropdown-link">
                                        <i class="bi bi-ticket-perforated"></i>
                                        Kuponlarım
                                    </a>
                                    <a href="#" class="dropdown-link logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right"></i>
                                        Çıkış Yap
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            @else
                                <div class="dropdown-section">
                                    <a href="/login" class="dropdown-link">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                        Giriş Yap
                                    </a>
                                    <a href="/register" class="dropdown-link">
                                        <i class="bi bi-person-plus"></i>
                                        Üye Ol
                                    </a>
                                </div>
                                
                                <div class="dropdown-divider"></div>
                                
                                <div class="dropdown-section">
                                    <a href="/satici/login" class="dropdown-link vendor-login">
                                        <i class="bi bi-shop"></i>
                                        Satıcı Girişi
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </div>
                    
                    <!-- Favorites -->
                    <div class="action-item favorites-item">
                        <i class="bi bi-heart"></i>
                        <div class="action-text">
                            <span class="action-label">Favorilerim</span>
                        </div>
                    </div>
                    
                    <!-- Cart -->
                    <div class="action-item cart-item">
                        <i class="bi bi-bag"></i>
                        <div class="action-text">
                            <span class="action-label">Sepetim</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Category Navigation -->
<nav class="category-nav">
    <div class="container">
        <div class="category-nav-content">
            <!-- All Categories -->
            <div class="all-categories">
                <button class="all-categories-btn" id="allCategoriesBtn">
                    <i class="bi bi-list"></i>
                    <span>TÜM KATEGORİLER</span>
                    <span class="new-badge">Yeni</span>
                </button>
                
                <!-- Mega Menu -->
                <div class="mega-menu" id="megaMenu">
                    <div class="container">
                        <div class="mega-menu-content">
                            <!-- Left Side - Categories List -->
                            <div class="mega-menu-left">
                                <h3 class="mega-menu-title">Kategoriler</h3>
                                <ul class="mega-menu-categories">
                                    <li class="mega-menu-category active" data-category="kadin">
                                        <i class="bi bi-person-dress mega-menu-category-icon"></i>
                                        <span class="mega-menu-category-name">Kadın</span>
                                    </li>
                                    <li class="mega-menu-category" data-category="erkek">
                                        <i class="bi bi-person mega-menu-category-icon"></i>
                                        <span class="mega-menu-category-name">Erkek</span>
                                    </li>
                                    <li class="mega-menu-category" data-category="anne-cocuk">
                                        <i class="bi bi-baby-carriage mega-menu-category-icon"></i>
                                        <span class="mega-menu-category-name">Anne & Çocuk</span>
                                    </li>
                                    <li class="mega-menu-category" data-category="ev-mobilya">
                                        <i class="bi bi-house mega-menu-category-icon"></i>
                                        <span class="mega-menu-category-name">Ev & Mobilya</span>
                                    </li>
                                    <li class="mega-menu-category" data-category="elektronik">
                                        <i class="bi bi-laptop mega-menu-category-icon"></i>
                                        <span class="mega-menu-category-name">Elektronik</span>
                                    </li>
                                    <li class="mega-menu-category" data-category="supermarket">
                                        <i class="bi bi-cart3 mega-menu-category-icon"></i>
                                        <span class="mega-menu-category-name">Süpermarket</span>
                                    </li>
                                    <li class="mega-menu-category" data-category="kozmetik">
                                        <i class="bi bi-palette mega-menu-category-icon"></i>
                                        <span class="mega-menu-category-name">Kozmetik</span>
                                    </li>
                                    <li class="mega-menu-category" data-category="spor">
                                        <i class="bi bi-trophy mega-menu-category-icon"></i>
                                        <span class="mega-menu-category-name">Spor & Outdoor</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <!-- Right Side - Subcategories -->
                            <div class="mega-menu-right">
                                <!-- Kadın Kategorisi -->
                                <div class="mega-menu-subcategories active" id="subcategories-kadin">
                                    <a href="/category/kadin/giyim" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=200&h=200&fit=crop" alt="Kadın Giyim" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Kadın Giyim</span>
                                        <span class="mega-menu-subcategory-count">12,000 ürün</span>
                                    </a>
                                    <a href="/category/kadin/ayakkabi" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=200&h=200&fit=crop" alt="Kadın Ayakkabı" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Kadın Ayakkabı</span>
                                        <span class="mega-menu-subcategory-count">4,000 ürün</span>
                                    </a>
                                    <a href="/category/kadin/canta" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=200&h=200&fit=crop" alt="Kadın Çanta" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Kadın Çanta</span>
                                        <span class="mega-menu-subcategory-count">3,500 ürün</span>
                                    </a>
                                    <a href="/category/kadin/aksesuar" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=200&h=200&fit=crop" alt="Kadın Aksesuar" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Kadın Aksesuar</span>
                                        <span class="mega-menu-subcategory-count">3,000 ürün</span>
                                    </a>
                                    <a href="/category/kadin/ic-giyim" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1571945153237-4929e783af4a?w=200&h=200&fit=crop" alt="İç Giyim" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">İç Giyim & Pijama</span>
                                        <span class="mega-menu-subcategory-count">1,500 ürün</span>
                                    </a>
                                    <a href="/category/kadin/kozmetik" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=200&h=200&fit=crop" alt="Kadın Kozmetik" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Kadın Kozmetik</span>
                                        <span class="mega-menu-subcategory-count">2,000 ürün</span>
                                    </a>
                                </div>
                                
                                <!-- Erkek Kategorisi -->
                                <div class="mega-menu-subcategories" id="subcategories-erkek">
                                    <a href="/category/erkek/giyim" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop" alt="Erkek Giyim" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Erkek Giyim</span>
                                        <span class="mega-menu-subcategory-count">8,000 ürün</span>
                                    </a>
                                    <a href="/category/erkek/ayakkabi" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=200&h=200&fit=crop" alt="Erkek Ayakkabı" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Erkek Ayakkabı</span>
                                        <span class="mega-menu-subcategory-count">3,500 ürün</span>
                                    </a>
                                    <a href="/category/erkek/canta" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=200&h=200&fit=crop" alt="Erkek Çanta" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Erkek Çanta</span>
                                        <span class="mega-menu-subcategory-count">2,000 ürün</span>
                                    </a>
                                    <a href="/category/erkek/aksesuar" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=200&h=200&fit=crop" alt="Erkek Aksesuar" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Erkek Aksesuar</span>
                                        <span class="mega-menu-subcategory-count">1,800 ürün</span>
                                    </a>
                                    <a href="/category/erkek/ic-giyim" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1571945153237-4929e783af4a?w=200&h=200&fit=crop" alt="Erkek İç Giyim" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Erkek İç Giyim</span>
                                        <span class="mega-menu-subcategory-count">1,200 ürün</span>
                                    </a>
                                    <a href="/category/erkek/spor" class="mega-menu-subcategory">
                                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=200&h=200&fit=crop" alt="Erkek Spor" class="mega-menu-subcategory-image">
                                        <span class="mega-menu-subcategory-name">Erkek Spor</span>
                                        <span class="mega-menu-subcategory-count">2,500 ürün</span>
                                    </a>
                                </div>
                                
                                <!-- Diğer kategoriler için placeholder -->
                                <div class="mega-menu-subcategories" id="subcategories-anne-cocuk">
                                    <div class="text-center py-4">
                                        <h5>Anne & Çocuk Kategorileri</h5>
                                        <p>Yakında gelecek...</p>
                                    </div>
                                </div>
                                
                                <div class="mega-menu-subcategories" id="subcategories-ev-mobilya">
                                    <div class="text-center py-4">
                                        <h5>Ev & Mobilya Kategorileri</h5>
                                        <p>Yakında gelecek...</p>
                                    </div>
                                </div>
                                
                                <div class="mega-menu-subcategories" id="subcategories-elektronik">
                                    <div class="text-center py-4">
                                        <h5>Elektronik Kategorileri</h5>
                                        <p>Yakında gelecek...</p>
                                    </div>
                                </div>
                                
                                <div class="mega-menu-subcategories" id="subcategories-supermarket">
                                    <div class="text-center py-4">
                                        <h5>Süpermarket Kategorileri</h5>
                                        <p>Yakında gelecek...</p>
                                    </div>
                                </div>
                                
                                <div class="mega-menu-subcategories" id="subcategories-kozmetik">
                                    <div class="text-center py-4">
                                        <h5>Kozmetik Kategorileri</h5>
                                        <p>Yakında gelecek...</p>
                                    </div>
                                </div>
                                
                                <div class="mega-menu-subcategories" id="subcategories-spor">
                                    <div class="text-center py-4">
                                        <h5>Spor & Outdoor Kategorileri</h5>
                                        <p>Yakında gelecek...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="quick-links">
                <a href="/" class="quick-link">
                    <i class="bi bi-house"></i>
                    Ana Sayfa
                </a>
                <a href="/catalog" class="quick-link">
                    <i class="bi bi-grid"></i>
                    Ürünler
                </a>
                <a href="/categories" class="quick-link">
                    <i class="bi bi-tags"></i>
                    Kategoriler
                </a>
                <a href="/vendors" class="quick-link">
                    <i class="bi bi-building"></i>
                    Satıcılar
                </a>
                <a href="/admin" class="quick-link">
                    <i class="bi bi-gear"></i>
                    Admin
                </a>
            </div>
        </div>
    </div>
</nav>
