<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Satıcı Paneli</title>
    
    <!-- Merkezi Tema Sistemi -->
    @include('partials.theme-variables')
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --vendor-primary: var(--theme-primary);
            --vendor-dark: var(--theme-primary);
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-dark) 100%);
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
            background-color: #fff7ed;
            color: var(--vendor-primary);
            border-left-color: var(--vendor-primary);
        }
        .sidebar .nav-link.active {
            background-color: #fff7ed;
            color: var(--vendor-primary);
            border-left-color: var(--vendor-primary);
            font-weight: 600;
        }
        .main-content {
            padding: 2rem;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('vendor.dashboard') }}">
                <i class="bi bi-shop me-2"></i>Satıcı Paneli
            </a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i>{{ Auth::user()->vendor->business_name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-house me-2"></i>Ana Sayfa</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('vendor.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i>Çıkış Yap
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}" href="{{ route('vendor.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a class="nav-link {{ request()->routeIs('vendor.products*') ? 'active' : '' }}" href="{{ route('vendor.products') }}">
                            <i class="bi bi-box me-2"></i>Ürünlerim
                        </a>
                        <a class="nav-link {{ request()->routeIs('vendor.orders*') ? 'active' : '' }}" href="{{ route('vendor.orders') }}">
                            <i class="bi bi-cart-check me-2"></i>Siparişler
                        </a>
                        <a class="nav-link {{ request()->routeIs('vendor.analytics*') ? 'active' : '' }}" href="{{ route('vendor.analytics') }}">
                            <i class="bi bi-bar-chart me-2"></i>Analitik
                        </a>
                        <a class="nav-link {{ request()->routeIs('vendor.inventory*') ? 'active' : '' }}" href="{{ route('vendor.inventory') }}">
                            <i class="bi bi-boxes me-2"></i>Stok Yönetimi
                        </a>
                        
                        {{-- Finans ve Ödeme --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.finance*') ? 'active' : '' }}" href="{{ route('vendor.finance.index') }}">
                            <i class="bi bi-credit-card me-2"></i>Finans & Ödeme
                        </a> --}}
                        
                        {{-- İade/İptal --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.returns*') || request()->routeIs('vendor.cancellations*') ? 'active' : '' }}" href="{{ route('vendor.returns.index') }}">
                            <i class="bi bi-arrow-return-left me-2"></i>İade/İptal
                        </a> --}}
                        
                        {{-- Mesajlaşma --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.messages*') ? 'active' : '' }}" href="{{ route('vendor.messages.index') }}">
                            <i class="bi bi-chat-dots me-2"></i>Mesajlaşma
                        </a> --}}
                        
                        {{-- Bildirimler --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.notifications*') ? 'active' : '' }}" href="{{ route('vendor.notifications.index') }}">
                            <i class="bi bi-bell me-2"></i>Bildirimler
                        </a> --}}
                        
                        {{-- Raporlar --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.reports*') ? 'active' : '' }}" href="{{ route('vendor.reports.index') }}">
                            <i class="bi bi-graph-up me-2"></i>Raporlar
                        </a> --}}
                        
                        {{-- Kargo --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.shipments*') ? 'active' : '' }}" href="{{ route('vendor.shipments.index') }}">
                            <i class="bi bi-truck me-2"></i>Kargo
                        </a> --}}
                        
                        {{-- Kampanyalar --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.promotions*') ? 'active' : '' }}" href="{{ route('vendor.promotions.index') }}">
                            <i class="bi bi-tags me-2"></i>Kampanyalar
                        </a> --}}
                        
                        {{-- Yorumlar --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.reviews*') ? 'active' : '' }}" href="{{ route('vendor.reviews.index') }}">
                            <i class="bi bi-star me-2"></i>Yorumlar
                        </a> --}}
                        
                        {{-- Stok Uyarıları --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.stock-alerts*') ? 'active' : '' }}" href="{{ route('vendor.stock-alerts.index') }}">
                            <i class="bi bi-exclamation-triangle me-2"></i>Stok Uyarıları
                        </a> --}}
                        
                        <hr class="my-2">
                        
                        <!-- XML Import (Vendor Only) -->
                        <a class="nav-link {{ request()->routeIs('vendor.xml-import*') ? 'active' : '' }}" href="{{ route('vendor.xml-import.index') }}" target="_self">
                            <i class="bi bi-file-earmark-xml me-2"></i>Gelişmiş XML Entegrasyonu
                        </a>
                        
                        {{-- Auto Import --}}
                        {{-- <a class="nav-link {{ request()->routeIs('vendor.auto-import*') ? 'active' : '' }}" href="{{ route('vendor.auto-import.index') }}">
                            <i class="bi bi-arrow-clockwise me-2"></i>Otomatik Import
                        </a> --}}
                        
                        <a class="nav-link {{ request()->routeIs('vendor.api-key*') ? 'active' : '' }}" href="{{ route('vendor.api-key') }}" target="_self">
                            <i class="bi bi-key me-2"></i>API Anahtarı
                        </a>
                        
                        <a class="nav-link {{ request()->routeIs('vendor.settings*') ? 'active' : '' }}" href="{{ route('vendor.settings.localization') }}">
                            <i class="bi bi-gear me-2"></i>Ayarlar
                        </a>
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
    @yield('scripts')
</body>
</html>

