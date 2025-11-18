<!-- Top Utility Bar -->
<div class="top-utility-bar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="utility-links">
                    <a href="#" class="utility-link">İndirim Kuponlarım</a>
                    <span class="divider">|</span>
                    <a href="<?php echo e(route('vendor.login')); ?>" class="utility-link">Ticaret'te Satış Yap</a>
                    <?php if(session()->has('admin_user')): ?>
                    <span class="divider">|</span>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" target="_blank" class="utility-link" style="color: #ff6b35;">👑 Admin Panel</a>
                    <?php endif; ?>
                    <span class="divider">|</span>
                    <a href="#" class="utility-link">Hakkımızda</a>
                    <span class="divider">|</span>
                    <a href="#" class="utility-link">Yardım & Destek</a>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <div class="utility-right">
                    <a href="#" class="utility-link premium">Ticaret Premium</a>
                    <span class="divider">|</span>
                    <a href="#" class="utility-link">Müşteri Hizmetleri</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header">
    <div class="container" style="height: 100%;">
        <div class="row align-items-center" style="height: 100%;">
            <!-- Logo -->
            <div class="col-lg-2 col-md-3">
                <div class="logo-section">
                    <a href="/" class="logo">
                        <i class="bi bi-shop-window" style="font-size: 20px;"></i>
                        <span class="logo-text"><?php echo e(\App\Models\Setting::get('site_name', 'E-Ticaret Sitesi')); ?></span>
                    </a>
                </div>
            </div>
            
            <!-- Search Bar -->
            <div class="col-lg-6 col-md-5">
                <div class="search-section">
                    <form class="search-form" action="<?php echo e(route('search')); ?>" method="GET" id="headerSearchForm">
                        <div class="search-input-group">
                            <input type="text" class="search-input" name="q" id="headerSearchInput" placeholder="Aradığınız ürün, kategori veya markayı yazınız" value="" required>
                            <button type="submit" class="search-btn">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Header Actions (Hesabım, Sepetim) -->
            <div class="col-lg-4 col-md-4">
                <div class="header-actions">
                    <!-- Account Dropdown -->
                    <div class="action-item account-item" id="accountTrigger">
                        <?php
                            // Admin session-based auth kullanıyor
                            $adminUser = session('admin_user');
                            $isAdmin = !empty($adminUser);
                            
                            // Diğer guard'lar normal Laravel auth kullanıyor
                            $isCustomer = Auth::guard('customer')->check();
                            $isVendor = Auth::guard('vendor')->check();
                            $isWeb = Auth::guard('web')->check();
                            
                            $loggedInUser = null;
                            $userIcon = 'bi-person';
                            
                            if ($isAdmin) {
                                // Admin session'dan gelir
                                $loggedInUser = (object) $adminUser;
                                $userIcon = 'bi-shield-fill-check';
                            } elseif ($isCustomer) {
                                $loggedInUser = Auth::guard('customer')->user();
                                $userIcon = 'bi-person-circle';
                            } elseif ($isVendor) {
                                $loggedInUser = Auth::guard('vendor')->user();
                                $userIcon = 'bi-shop';
                            } elseif ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'vendor') {
                                $loggedInUser = Auth::user();
                                $userIcon = 'bi-shop';
                            } elseif ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'customer') {
                                $loggedInUser = Auth::user();
                                $userIcon = 'bi-person-circle';
                            }
                        ?>
                        
                        <?php if(!$isAdmin): ?>
                        <i class="bi <?php echo e($userIcon); ?>"></i>
                        <?php endif; ?>
                        <span class="action-text account-text">
                            <?php if($loggedInUser): ?>
                                <span class="sub-text">
                                    <?php if($isAdmin): ?>
                                        Admin:
                                    <?php elseif($isVendor || ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'vendor')): ?>
                                        Satıcı:
                                    <?php else: ?>
                                        Merhaba,
                                    <?php endif; ?>
                                </span>
                                <span class="main-text">
                                    <?php if($isVendor || ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'vendor')): ?>
                                        <?php
                                            $vendor = null;
                                            if ($isVendor) {
                                                $vendor = Auth::guard('vendor')->user()->vendor ?? null;
                                            } elseif ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'vendor') {
                                                $vendor = Auth::user()->vendor ?? null;
                                            }
                                        ?>
                                        <?php echo e($vendor->business_name ?? $loggedInUser->name); ?>

                                    <?php else: ?>
                                        <?php echo e($loggedInUser->name); ?>

                                    <?php endif; ?>
                                </span>
                            <?php else: ?>
                                <span class="sub-text">Giriş Yap</span>
                                <span class="main-text">veya Üye Ol</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <!-- Cart -->
                    <a href="<?php echo e(route('sepet.index')); ?>" class="action-item cart-item">
                        <i class="bi bi-cart"></i>
                        <span class="action-text cart-text">
                            <span class="sub-text">Sepetim</span>
                        </span>
                        <span class="cart-badge" id="cartCount"><?php echo e(session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
    /* Sticky Header Styles */
    .sticky-header-wrapper {
        position: sticky;
        top: 0;
        z-index: 10000;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: box-shadow 0.3s ease;
        width: 100%;
    }
    
    .sticky-header-wrapper.scrolled {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .top-utility-bar {
        background-color: var(--alibaba-dark-gray);
        color: #B0B0B0;
        padding: 0;
        font-size: 11px;
        line-height: 1.2;
        height: 24px;
        display: flex;
        align-items: center;
    }
    
    .utility-links, .utility-right {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .utility-link {
        color: white;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .utility-link:hover {
        color: var(--theme-primary);
    }
    
    .utility-link.premium {
        color: var(--theme-primary);
        font-weight: 600;
    }
    
    .divider {
        color: #6B7280;
    }
    
    .main-header {
        background: white;
        border-bottom: none;
        padding: 0;
        height: 50px;
        display: flex;
        align-items: center;
        overflow: visible;
    }
    
    .logo-section {
        display: flex;
        align-items: center;
        height: 100%;
    }
    
    .logo-section .logo {
        display: flex;
        align-items: center;
        height: 100%;
    }
    
    .logo-section .logo-text {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--theme-primary);
        text-decoration: none;
        line-height: 1;
    }
    
    .search-section {
        display: flex;
        align-items: center;
        border: 1px solid #E0E0E0;
        border-radius: 6px;
        overflow: hidden;
        background-color: white;
        height: 32px;
    }
    
    .search-input-group {
        flex-grow: 1;
        display: flex;
    }
    
    .search-input {
        border: none;
        padding: 0 10px;
        flex-grow: 1;
        font-size: 0.85rem;
        outline: none;
        background-color: #F8F8F8;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .search-input:focus {
        border-color: var(--theme-primary);
        background-color: white;
    }
    
    .search-btn {
        background: var(--theme-primary);
        border: none;
        border-radius: 0;
        color: white;
        padding: 0 12px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        height: 100%;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .search-btn:hover {
        background: var(--theme-primary);
        opacity: 0.9;
        border-color: var(--theme-primary);
    }
    
    .header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 20px;
        height: 100%;
        overflow: visible;
    }
    
    .action-item {
        display: flex;
        align-items: center;
        gap: 2px;
        text-decoration: none;
        color: #333333;
        font-size: 0.75rem;
        font-weight: 500;
        transition: color 0.3s ease;
        position: relative;
        flex-direction: column;
        padding: 0 3px;
        justify-content: center;
        height: 100%;
    }
    
    .account-item {
        overflow: visible !important;
    }
    
    .action-item:hover {
        color: var(--theme-primary);
    }
    
    .action-item i {
        font-size: 16px;
        color: #333333;
        transition: color 0.3s ease;
    }
    
    .action-item:hover i {
        color: var(--theme-primary);
    }
    
    .action-text {
        display: flex;
        flex-direction: column;
    }
    
    .action-text .main-text {
        line-height: 1;
    }
    
    .action-text .sub-text {
        font-size: 0.7rem;
        color: #666;
        line-height: 1;
    }
    
    .cart-badge {
        position: absolute;
        top: -3px;
        right: -5px;
        background-color: var(--theme-primary);
        color: white;
        font-size: 0.65rem;
        font-weight: 600;
        border-radius: 50%;
        padding: 1px 5px;
        min-width: 16px;
        text-align: center;
        line-height: 1.3;
        display: block !important;
    }
    
    .cart-badge:empty {
        display: none !important;
    }
    
    /* Account Dropdown */
    .account-dropdown {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        width: 300px;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        z-index: 10001;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
        pointer-events: none;
        overflow: visible;
    }
    
    .account-item:hover .account-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        pointer-events: auto;
    }
    
    .elite-banner {
        padding: 15px;
        border-top-left-radius: 11px;
        border-top-right-radius: 11px;
        color: white;
        text-align: center;
    }
    
    .elite-banner-title {
        font-size: 1.1rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 5px;
    }
    
    .elite-icon {
        font-size: 1.5rem;
    }
    
    .elite-subtitle {
        font-size: 0.85rem;
        opacity: 0.9;
    }
    
    .login-section {
        padding: 15px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .login-section .btn {
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }
    
    .login-section .btn-primary {
        background-color: var(--theme-primary);
        border-color: var(--theme-primary);
    }
    
    .login-section .btn-primary:hover {
        background-color: var(--theme-primary);
        border-color: var(--theme-primary);
        opacity: 0.9;
    }
    
    .login-section .btn-outline-secondary {
        color: var(--text-primary);
        border-color: var(--border-color);
    }
    
    .login-section .btn-outline-secondary:hover {
        background-color: #f8f9fa;
        border-color: var(--text-primary);
    }
    
    .dropdown-section {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .dropdown-section-title {
        font-size: 0.8rem;
        font-weight: 700;
        color: #9CA3AF;
        margin-bottom: 10px;
        text-transform: uppercase;
    }
    
    .dropdown-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        color: #374151;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s ease;
    }
    
    .dropdown-link:hover {
        color: var(--theme-primary);
    }
    
    .dropdown-link i {
        font-size: 1.1rem;
        width: 20px;
        text-align: center;
    }
    
    .vendor-login-link {
        display: block;
        padding: 15px;
        text-align: center;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--theme-primary);
        text-decoration: none;
        border-top: 1px solid #f0f0f0;
        border-bottom-left-radius: 11px;
        border-bottom-right-radius: 11px;
        transition: background-color 0.3s ease;
    }
    
    .vendor-login-link:hover {
        background-color: #f8f9fa;
    }
</style>

<script>
    // Add scrolled class when page is scrolled
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.sticky-header-wrapper');
        if (window.scrollY > 0) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
    
    // Arama formu - sayfa yüklendikten sonra temizle
    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.getElementById('headerSearchForm');
        const searchInput = document.getElementById('headerSearchInput');
        
        // Form submit edildikten sonra 100ms bekle ve temizle
        if (searchForm) {
            searchForm.addEventListener('submit', function() {
                setTimeout(function() {
                    searchInput.value = '';
                }, 100);
            });
        }
        
        // Sayfa yüklendiğinde input'u temizle (back button ile geldiğinde)
        if (searchInput && window.location.pathname === '/arama') {
            searchInput.value = '';
        }
    });
</script>

<?php /**PATH C:\xampp\htdocs\ticaret\resources\views/partials/header.blade.php ENDPATH**/ ?>