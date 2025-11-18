<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Müşteri Paneli</title>
    
    <!-- Merkezi Tema Sistemi -->
    @include('partials.theme-variables')
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --customer-primary: var(--theme-primary);
            --customer-dark: var(--theme-primary);
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, var(--customer-primary) 0%, var(--customer-dark) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .sidebar {
            background: white;
            min-height: calc(100vh - 76px);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 76px;
        }
        .sidebar .nav-link {
            color: #333;
            padding: 0.75rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        .sidebar .nav-link:hover {
            background-color: #eff6ff;
            color: var(--customer-primary);
            border-left-color: var(--customer-primary);
        }
        .sidebar .nav-link.active {
            background-color: #eff6ff;
            color: var(--customer-primary);
            border-left-color: var(--customer-primary);
            font-weight: 600;
        }
        .main-content {
            padding: 2rem;
        }
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .card-header {
            background: linear-gradient(135deg, var(--customer-primary) 0%, var(--customer-dark) 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--customer-primary) 0%, var(--customer-dark) 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--customer-dark) 0%, var(--customer-primary) 100%);
        }
        .nav-section-header {
            background-color: #f8f9fa;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            color: #6c757d;
            border-bottom: 1px solid #dee2e6;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-section-header:hover {
            background-color: #e9ecef;
        }
        .nav-section-header i {
            transition: transform 0.3s ease;
        }
        .nav-section-header.collapsed i {
            transform: rotate(-90deg);
        }
        .nav-section-content {
            max-height: 1000px;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .nav-section-content.collapsed {
            max-height: 0;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('customer.dashboard') }}">
                <i class="bi bi-person-circle me-2"></i>Müşteri Paneli
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('customer.profile') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <li><a class="dropdown-item" href="{{ route('customer.settings') }}"><i class="bi bi-gear me-2"></i>Ayarlar</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right me-2"></i>Çıkış Yap
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <nav class="nav flex-column">
                        <!-- ANA MENÜ -->
                        <div class="nav-section-header" onclick="toggleSection('main-menu')">
                            <span>ANA MENÜ</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="nav-section-content" id="main-menu">
                            <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.orders*') ? 'active' : '' }}" href="{{ route('customer.orders.index') }}">
                                <i class="bi bi-bag me-2"></i>Siparişlerim
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.favorites*') ? 'active' : '' }}" href="{{ route('customer.favorites') }}">
                                <i class="bi bi-heart me-2"></i>Favorilerim
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.wishlist*') ? 'active' : '' }}" href="{{ route('customer.wishlist') }}">
                                <i class="bi bi-bookmark me-2"></i>İstek Listesi
                            </a>
                        </div>

                        <!-- FİNANS & ÖDEME -->
                        <div class="nav-section-header" onclick="toggleSection('finance-menu')">
                            <span>FİNANS & ÖDEME</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="nav-section-content" id="finance-menu">
                            <a class="nav-link {{ request()->routeIs('customer.credit-cards*') ? 'active' : '' }}" href="{{ route('customer.credit-cards') }}">
                                <i class="bi bi-credit-card me-2"></i>Kredi Kartlarım
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.credits*') ? 'active' : '' }}" href="{{ route('customer.credits') }}">
                                <i class="bi bi-wallet2 me-2"></i>Krediler & Puanlar
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.coupons*') ? 'active' : '' }}" href="{{ route('customer.coupons') }}">
                                <i class="bi bi-percent me-2"></i>Kuponlarım
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.payment-history*') ? 'active' : '' }}" href="{{ route('customer.payment-history') }}">
                                <i class="bi bi-clock-history me-2"></i>Ödeme Geçmişi
                            </a>
                        </div>

                        <!-- SOSYAL & LÜKS -->
                        <div class="nav-section-header" onclick="toggleSection('social-menu')">
                            <span>SOSYAL & LÜKS</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="nav-section-content" id="social-menu">
                            <a class="nav-link {{ request()->routeIs('customer.follows*') ? 'active' : '' }}" href="{{ route('customer.follows') }}">
                                <i class="bi bi-person-plus me-2"></i>Takip Edilen Satıcılar
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.elite*') ? 'active' : '' }}" href="{{ route('customer.elite') }}">
                                <i class="bi bi-gem me-2"></i>Elite Üyelik
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.points*') ? 'active' : '' }}" href="{{ route('customer.points-history') }}">
                                <i class="bi bi-star me-2"></i>Puan Geçmişi
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.lottery*') ? 'active' : '' }}" href="{{ route('customer.lottery') }}">
                                <i class="bi bi-gift me-2"></i>Çekilişler
                            </a>
                        </div>

                        <!-- GÜVENLİK & HESAP -->
                        <div class="nav-section-header" onclick="toggleSection('security-menu')">
                            <span>GÜVENLİK & HESAP</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="nav-section-content" id="security-menu">
                            <a class="nav-link {{ request()->routeIs('customer.profile*') ? 'active' : '' }}" href="{{ route('customer.profile') }}">
                                <i class="bi bi-person me-2"></i>Profil Bilgileri
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.sessions*') ? 'active' : '' }}" href="{{ route('customer.sessions') }}">
                                <i class="bi bi-laptop me-2"></i>Oturum Yönetimi
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.activity*') ? 'active' : '' }}" href="{{ route('customer.activity') }}">
                                <i class="bi bi-list-check me-2"></i>Hesap Aktiviteleri
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.settings*') ? 'active' : '' }}" href="{{ route('customer.settings') }}">
                                <i class="bi bi-gear me-2"></i>Hesap Ayarları
                            </a>
                        </div>

                        <!-- DESTEK & BİLGİ -->
                        <div class="nav-section-header" onclick="toggleSection('support-menu')">
                            <span>DESTEK & BİLGİ</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="nav-section-content" id="support-menu">
                            <a class="nav-link {{ request()->routeIs('customer.help*') ? 'active' : '' }}" href="{{ route('customer.help') }}">
                                <i class="bi bi-question-circle me-2"></i>Yardım Merkezi
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.announcements*') ? 'active' : '' }}" href="{{ route('customer.announcements') }}">
                                <i class="bi bi-megaphone me-2"></i>Duyurular
                            </a>
                            <a class="nav-link {{ request()->routeIs('customer.statistics*') ? 'active' : '' }}" href="{{ route('customer.statistics') }}">
                                <i class="bi bi-graph-up me-2"></i>İstatistiklerim
                            </a>
                        </div>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSection(sectionId) {
            const section = document.getElementById(sectionId);
            const header = section.previousElementSibling;
            
            section.classList.toggle('collapsed');
            header.classList.toggle('collapsed');
        }
    </script>
    @yield('scripts')
</body>
</html>
