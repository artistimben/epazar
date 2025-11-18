<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> - Boztech Epazar</title>
    <meta name="description" content="Admin Panel - Boztech Epazar">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <!-- Merkezi Tema Sistemi -->
    <?php echo $__env->make('partials.theme-variables', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom Admin CSS -->
    <style>
        :root {
            --admin-primary: var(--theme-primary);
            --admin-secondary: var(--theme-secondary);
            --admin-success: var(--theme-success);
            --admin-danger: var(--theme-danger);
            --admin-warning: var(--theme-warning);
            --admin-info: var(--theme-accent);
            --admin-light: #f8f9fa;
            --admin-dark: #212529;
        }
        
        body {
            background-color: #f8f9fa;
            padding-top: 70px;
            overflow-x: hidden;
        }
        
        /* Top Navigation */
        .admin-topnav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: var(--theme-primary);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1020;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            overflow: visible;
        }
        
        .admin-topnav .brand {
            color: white;
            font-size: 1.3rem;
            font-weight: 700;
            margin-right: 3rem;
            text-decoration: none;
            white-space: nowrap;
        }
        
        .admin-topnav .nav-menu {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex: 1;
            overflow: visible;
        }
        
        .admin-topnav .nav-item {
            position: relative;
        }
        
        .admin-topnav .dropdown {
            position: relative;
        }
        
        .admin-topnav .nav-link {
            color: white;
            padding: 0.75rem 1.25rem;
            text-decoration: none;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .admin-topnav .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        
        .admin-topnav .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
        }
        
        .admin-topnav .dropdown-menu {
            position: absolute !important;
            top: 100% !important;
            left: 0 !important;
            background: white;
            border: none;
            box-shadow: 0 8px 30px rgba(0,0,0,0.25);
            border-radius: 0.75rem;
            padding: 0.5rem;
            min-width: 220px;
            margin-top: 0;
            padding-top: 0.75rem;
            z-index: 1030 !important;
            display: none !important;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-5px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
        }
        
        .admin-topnav .dropdown-menu::before {
            content: '';
            position: absolute;
            top: -10px;
            left: 0;
            right: 0;
            height: 10px;
            background: transparent;
        }
        
        .admin-topnav .dropdown-menu.show {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateY(0) !important;
        }
        
        .admin-topnav .dropdown-item {
            padding: 0.65rem 1rem;
            border-radius: 0.5rem;
            color: #495057;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .admin-topnav .dropdown-item:hover {
            background: rgba(253, 126, 20, 0.1);
            color: var(--admin-primary);
        }
        
        .admin-topnav .dropdown-item i {
            width: 18px;
            font-size: 1.1rem;
        }
        
        
        .admin-topnav .user-section {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .admin-topnav .user-info {
            color: white;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .admin-main {
            min-height: calc(100vh - 70px);
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }
        
        .admin-content {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 0.75rem;
            position: relative;
            z-index: 1;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #e9ecef;
            border-radius: 0.75rem 0.75rem 0 0 !important;
        }
        
        .btn {
            border-radius: 0.5rem;
            font-weight: 500;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
            background-color: #f8f9fa;
        }
        
        .badge {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
        }
        
        .form-control, .form-select {
            border-radius: 0.5rem;
            border: 1px solid #ced4da;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        .alert {
            border-radius: 0.75rem;
            border: none;
        }
        
        .pagination {
            justify-content: center;
        }
        
        .page-link {
            border-radius: 0.5rem;
            margin: 0 0.25rem;
            border: 1px solid #dee2e6;
        }
        
        .page-item.active .page-link {
            background-color: var(--admin-primary);
            border-color: var(--admin-primary);
        }
        
        @media (max-width: 992px) {
            .admin-topnav .brand {
                font-size: 1.1rem;
                margin-right: 1rem;
            }
            
            .admin-topnav .nav-link {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 768px) {
            .admin-topnav {
                padding: 0 1rem;
            }
            
            .admin-topnav .brand {
                font-size: 1rem;
            }
            
            .admin-topnav .user-info span {
                display: none;
            }
        }
    </style>
    
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="admin-topnav">
        <!-- Brand -->
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="brand">
            <i class="bi bi-shield-check me-2"></i>Boztech Admin
        </a>
        
        <!-- Navigation Menu -->
        <div class="nav-menu">
            <!-- Dashboard -->
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-speedometer2"></i>Dashboard
            </a>
            
            <!-- Yönetim Dropdown -->
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button">
                    <i class="bi bi-people"></i>Yönetim
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.users')); ?>">
                        <i class="bi bi-people"></i>Kullanıcılar
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.vendors')); ?>">
                        <i class="bi bi-shop"></i>Satıcılar
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.roles.index')); ?>">
                        <i class="bi bi-shield-check"></i>Roller
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.carriers.index')); ?>">
                        <i class="bi bi-truck"></i>Kargo Yönetimi
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.settings')); ?>">
                        <i class="bi bi-gear"></i>Genel Ayarlar
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.theme')); ?>">
                        <i class="bi bi-palette"></i>Tema Ayarları
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.top-menu')); ?>">
                        <i class="bi bi-menu-button-wide"></i>Üst Menü Ayarları
                    </a></li>
                </ul>
            </div>
            
            <!-- Ürünler Dropdown -->
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button">
                    <i class="bi bi-box"></i>Ürünler
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.products.index')); ?>">
                        <i class="bi bi-box"></i>Tüm Ürünler
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.categories')); ?>">
                        <i class="bi bi-tags"></i>Kategoriler
                    </a></li>
                </ul>
            </div>
            
            <!-- Satışlar Dropdown -->
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button">
                    <i class="bi bi-cart-check"></i>Satışlar
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.orders.index')); ?>">
                        <i class="bi bi-cart-check"></i>Siparişler
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.reports.index')); ?>">
                        <i class="bi bi-graph-up"></i>Satış Raporları
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.returns.index')); ?>">
                        <i class="bi bi-arrow-return-left"></i>İadeler
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-credit-card"></i>Ödemeler
                    </a></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-percent"></i>Komisyonlar
                    </a></li>
                </ul>
            </div>
            
            <!-- Pazarlama Dropdown -->
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button">
                    <i class="bi bi-megaphone"></i>Pazarlama
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-percent"></i>Kuponlar
                    </a></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-megaphone"></i>Kampanyalar
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.banners.index')); ?>">
                        <i class="bi bi-image"></i>Bannerlar
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.seo.index')); ?>">
                        <i class="bi bi-search"></i>SEO
                    </a></li>
                </ul>
            </div>
            
            <!-- Sadakat Dropdown -->
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button">
                    <i class="bi bi-gift"></i>Sadakat
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.lottery.index')); ?>">
                        <i class="bi bi-gift"></i>Çekilişler
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.points.index')); ?>">
                        <i class="bi bi-star"></i>Puan Sistemi
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.reward-coupons.index')); ?>">
                        <i class="bi bi-ticket-perforated"></i>Ödül Kuponları
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.elite.index')); ?>">
                        <i class="bi bi-award"></i>Elite Üyelik
                    </a></li>
                </ul>
            </div>
            
            <!-- Destek Dropdown -->
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button">
                    <i class="bi bi-headset"></i>Destek
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-chat-dots"></i>Mesajlar
                    </a></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-headset"></i>Destek Talepleri
                    </a></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-bell"></i>Bildirimler
                    </a></li>
                </ul>
            </div>
            
            <!-- Sistem Dropdown -->
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button">
                    <i class="bi bi-gear"></i>Sistem
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.analytics')); ?>">
                        <i class="bi bi-graph-up"></i>Analitik
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.backup.index')); ?>">
                        <i class="bi bi-download"></i>Yedekleme
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.performance.index')); ?>">
                        <i class="bi bi-speedometer"></i>Performans
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('admin.api-keys.index')); ?>">
                        <i class="bi bi-key"></i>API Anahtarları
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-file-text"></i>Loglar
                    </a></li>
                </ul>
            </div>
        </div>
        
        <!-- User Section -->
        <div class="user-section">
            <div class="user-info">
                <i class="bi bi-person-circle"></i>
                <span><?php echo e(Auth::user()->name ?? 'Admin'); ?></span>
            </div>
            <a href="<?php echo e(route('admin.logout')); ?>" class="btn btn-light btn-sm">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="admin-main">
        
        <!-- Content -->
        <div class="admin-content">
            <!-- Flash Messages -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(session('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo e(session('warning')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(session('info')): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i><?php echo e(session('info')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <!-- Page Content -->
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Admin JS -->
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            // Dropdown hover functionality
            const dropdowns = document.querySelectorAll('.admin-topnav .dropdown');
            
            dropdowns.forEach((dropdown, index) => {
                const toggle = dropdown.querySelector('.dropdown-toggle');
                const menu = dropdown.querySelector('.dropdown-menu');
                
                if (!toggle || !menu) {
                    return;
                }
                
                let hideTimeout;
                
                // Show dropdown
                const showDropdown = () => {
                    clearTimeout(hideTimeout);
                    menu.classList.add('show');
                    toggle.setAttribute('aria-expanded', 'true');
                };
                
                // Hide dropdown with delay
                const hideDropdown = () => {
                    hideTimeout = setTimeout(() => {
                        menu.classList.remove('show');
                        toggle.setAttribute('aria-expanded', 'false');
                    }, 100);
                };
                
                // Dropdown container hover
                dropdown.addEventListener('mouseenter', showDropdown);
                dropdown.addEventListener('mouseleave', hideDropdown);
                
                // Menu hover (keep open)
                menu.addEventListener('mouseenter', showDropdown);
                menu.addEventListener('mouseleave', hideDropdown);
                
                // Click toggle (for mobile)
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const isShown = menu.classList.contains('show');
                    
                    // Close all other dropdowns
                    document.querySelectorAll('.admin-topnav .dropdown-menu.show').forEach(m => {
                        if (m !== menu) m.classList.remove('show');
                    });
                    
                    // Toggle current
                    if (isShown) {
                        menu.classList.remove('show');
                        toggle.setAttribute('aria-expanded', 'false');
                    } else {
                        menu.classList.add('show');
                        toggle.setAttribute('aria-expanded', 'true');
                    }
                });
            });
            
            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.admin-topnav .dropdown')) {
                    document.querySelectorAll('.admin-topnav .dropdown-menu.show').forEach(menu => {
                        menu.classList.remove('show');
                        menu.previousElementSibling.setAttribute('aria-expanded', 'false');
                    });
                }
            });
        });
    </script>
    
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ticaret\resources\views/layouts/admin.blade.php ENDPATH**/ ?>