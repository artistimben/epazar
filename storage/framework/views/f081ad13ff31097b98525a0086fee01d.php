<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> - Boztech Epazar</title>
    <meta name="description" content="Admin Panel - Boztech Epazar">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom Admin CSS -->
    <style>
        :root {
            --admin-primary: #fd7e14;
            --admin-secondary: #6c757d;
            --admin-success: #198754;
            --admin-danger: #dc3545;
            --admin-warning: #ffc107;
            --admin-info: #0dcaf0;
            --admin-light: #f8f9fa;
            --admin-dark: #212529;
            --sidebar-width: 280px;
            --sidebar-bg: #ffffff;
            --sidebar-text: #495057;
            --sidebar-hover: #fd7e14;
            --sidebar-active: #fd7e14;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            border-right: 1px solid #e9ecef;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .admin-sidebar .sidebar-header {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #e9ecef;
            background: linear-gradient(135deg, #fd7e14 0%, #ff8c42 100%);
        }
        
        .admin-sidebar .sidebar-header h4 {
            color: white;
            margin: 0;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .admin-sidebar .nav-link {
            color: var(--sidebar-text);
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin: 0.25rem 0.5rem;
            transition: all 0.3s ease;
            border: none;
            background: none;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        .admin-sidebar .nav-link:hover {
            color: var(--sidebar-hover);
            background-color: rgba(253, 126, 20, 0.1);
        }
        
        .admin-sidebar .nav-link.active {
            color: white;
            background-color: var(--sidebar-active);
        }
        
        .admin-sidebar .nav-link i {
            width: 20px;
            margin-right: 0.5rem;
        }
        
        .nav-section-header {
            color: var(--sidebar-text);
            font-weight: 600;
            font-size: 0.8rem;
            padding: 0.75rem 1rem 0.5rem;
            margin: 0.5rem 0.5rem 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e9ecef;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .nav-section-header:hover {
            color: var(--sidebar-hover);
        }
        
        .nav-section-header i {
            font-size: 0.7rem;
            margin-right: 0.5rem;
            transition: transform 0.3s ease;
        }
        
        .nav-section-header.collapsed i {
            transform: rotate(-90deg);
        }
        
        .nav-section-header.collapsed + ul {
            display: none;
        }
        
        .admin-sidebar .nav .nav {
            margin-left: 1rem;
        }
        
        .admin-sidebar .nav .nav .nav-link {
            font-size: 0.9rem;
            padding: 0.5rem 0.75rem;
            margin: 0.125rem 0;
        }
        
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        
        .admin-header {
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
            margin-bottom: 2rem;
        }
        
        .admin-content {
            padding: 0 2rem 2rem;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 0.75rem;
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
        
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .admin-sidebar.show {
                transform: translateX(0);
            }
        }
    </style>
    
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
    <!-- Sidebar -->
    <nav class="admin-sidebar">
        <div class="sidebar-header">
            <h4><i class="bi bi-shield-check me-2"></i>Boztech Admin Paneli</h4>
        </div>
        
        <ul class="nav flex-column">
            <!-- ANA MENÜ -->
            <li class="nav-item">
                <div class="nav-section-header">
                    <span>ANA MENÜ</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.dashboard')); ?>">
                            <i class="bi bi-speedometer2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <i class="bi bi-house"></i>Ana Sayfa
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- KULLANICI YÖNETİMİ -->
            <li class="nav-item">
                <div class="nav-section-header">
                    <span>KULLANICI YÖNETİMİ</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.users') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.users')); ?>">
                            <i class="bi bi-people"></i>Kullanıcılar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.vendors') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.vendors')); ?>">
                            <i class="bi bi-shop"></i>Satıcılar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-shield-check"></i>Rol Yönetimi
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- ÜRÜN & KATALOG -->
            <li class="nav-item">
                <div class="nav-section-header">
                    <span>ÜRÜN & KATALOG</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.products') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.products')); ?>">
                            <i class="bi bi-box"></i>Ürünler
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.categories*') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.categories')); ?>">
                            <i class="bi bi-tags"></i>Kategoriler
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.category-attributes*') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.category-attributes.index')); ?>">
                            <i class="bi bi-list-ul"></i>Kategori Özellikleri
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.xml-import*') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.xml-import.index')); ?>">
                            <i class="bi bi-file-earmark-code"></i>XML İçe Aktarma
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- SİPARİŞ & SATIŞ -->
            <li class="nav-item">
                <div class="nav-section-header">
                    <span>SİPARİŞ & SATIŞ</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.orders') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.orders')); ?>">
                            <i class="bi bi-cart-check"></i>Siparişler
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-graph-up"></i>Satış Raporları
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-arrow-return-left"></i>İade Yönetimi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-credit-card-2-back"></i>İade Ödemeleri
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- FİNANS & ÖDEME -->
            <li class="nav-item">
                <div class="nav-section-header">
                    <span>FİNANS & ÖDEME</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-credit-card"></i>Ödemeler
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-cash-coin"></i>Gelir Raporları
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-percent"></i>Komisyon Yönetimi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-wallet2"></i>Ödeme Talepleri
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- PAZARLAMA & PROMOSYON -->
            <li class="nav-item">
                <div class="nav-section-header">
                    <span>PAZARLAMA & PROMOSYON</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-percent"></i>Kuponlar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-megaphone"></i>Kampanyalar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.banners*') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.banners.index')); ?>">
                            <i class="bi bi-image"></i>Banner Yönetimi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-envelope"></i>E-posta Pazarlama
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.seo*') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.seo.index')); ?>">
                            <i class="bi bi-search"></i>SEO Yönetimi
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- İLETİŞİM & DESTEK -->
            <li class="nav-item">
                <div class="nav-section-header">
                    <span>İLETİŞİM & DESTEK</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-chat-dots"></i>Mesajlar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-headset"></i>Destek Talepleri
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-bell"></i>Bildirimler
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-chat-dots"></i>Mesajlaşma
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- SİSTEM & BAKIM -->
            <li class="nav-item">
                <div class="nav-section-header">
                    <span>SİSTEM & BAKIM</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.analytics') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.analytics')); ?>">
                            <i class="bi bi-graph-up"></i>Analitik
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-file-text"></i>Loglar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.backup*') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.backup.index')); ?>">
                            <i class="bi bi-download"></i>Yedekleme
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.performance*') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.performance.index')); ?>">
                            <i class="bi bi-speedometer"></i>Performans
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.api-keys*') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.api-keys.index')); ?>">
                            <i class="bi bi-key"></i>API Anahtarları
                        </a>
                    </li>
                </ul>
            </li>
            
            <!-- SİTE YÖNETİMİ -->
            <li class="nav-item">
                <div class="nav-section-header">
                    <span>SİTE YÖNETİMİ</span>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.settings') ? 'active' : ''); ?>" 
                           href="<?php echo e(route('admin.settings')); ?>">
                            <i class="bi bi-gear"></i>Genel Ayarlar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-palette"></i>Tema Ayarları
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-file-text"></i>İçerik Yönetimi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-translate"></i>Çoklu Dil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-envelope-open"></i>E-posta Şablonları
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    
    <!-- Main Content -->
    <main class="admin-main">
        <!-- Header -->
        <header class="admin-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0"><?php echo $__env->yieldContent('page-title', 'Admin Panel'); ?></h1>
                    <p class="text-muted mb-0"><?php echo $__env->yieldContent('page-description', 'Sistem yönetimi'); ?></p>
                </div>
                <div class="d-flex align-items-center">
                    <span class="text-muted me-3">
                        <i class="bi bi-person-circle me-1"></i>
                        <?php echo e(Auth::user()->name ?? 'Admin'); ?>

                    </span>
                    <a href="<?php echo e(route('admin.logout')); ?>" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Çıkış
                    </a>
                </div>
            </div>
        </header>
        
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
        });
        
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.admin-sidebar');
            sidebar.classList.toggle('show');
        }
        
        // Add mobile menu button for small screens
        if (window.innerWidth <= 768) {
            const header = document.querySelector('.admin-header');
            const toggleBtn = document.createElement('button');
            toggleBtn.className = 'btn btn-outline-primary me-3';
            toggleBtn.innerHTML = '<i class="bi bi-list"></i>';
            toggleBtn.onclick = toggleSidebar;
            header.querySelector('.d-flex').insertBefore(toggleBtn, header.querySelector('.d-flex').firstChild);
        }
        
        // Collapsible menu sections
        document.addEventListener('DOMContentLoaded', function() {
            const sectionHeaders = document.querySelectorAll('.nav-section-header');
            sectionHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    this.classList.toggle('collapsed');
                });
            });
        });
    </script>
    
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ticaret\resources\views/layouts/admin.blade.php ENDPATH**/ ?>