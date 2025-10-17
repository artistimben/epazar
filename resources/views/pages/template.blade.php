@extends('layouts.app')

@section('title', $pageTitle ?? 'Ticaret Marketplace')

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
    
    /* Yeni renk paleti */
    --primary-purple: #8B5CF6;
    --primary-orange: #F97316;
    --primary-blue: #3B82F6;
    --primary-green: #10B981;
    --primary-pink: #EC4899;
    --dark-bg: #1F2937;
    --light-bg: #F9FAFB;
    --border-color: #E5E7EB;
    --text-primary: #111827;
    --text-secondary: #6B7280;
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
    background-color: var(--dark-bg);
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

/* Breadcrumb */
.breadcrumb {
    background: none;
    padding: 0;
    margin-bottom: 30px;
}

.breadcrumb-item a {
    color: var(--alibaba-orange);
    text-decoration: none;
}

.breadcrumb-item a:hover {
    text-decoration: underline;
}

.breadcrumb-item.active {
    color: var(--text-secondary);
}

/* Content Styling */
.page-body h2 {
    color: var(--alibaba-orange);
    font-size: 1.8rem;
    margin-top: 2rem;
    margin-bottom: 1rem;
    border-bottom: 2px solid var(--alibaba-orange);
    padding-bottom: 8px;
}

.page-body h3 {
    color: var(--text-primary);
    font-size: 1.4rem;
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}

.page-body p {
    line-height: 1.8;
    margin-bottom: 1.5rem;
    font-size: 1.05rem;
}

.page-body ul, .page-body ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.page-body li {
    margin-bottom: 0.8rem;
    line-height: 1.6;
}

/* Cards */
.card {
    border: none;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border-radius: 12px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.card-header {
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-purple) 100%);
    color: white;
    border-radius: 12px 12px 0 0 !important;
    border: none;
}

/* Buttons */
.btn-primary {
    background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, var(--alibaba-dark-orange) 0%, #cc4a00 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 53, 0.3);
}

.btn-success {
    background: linear-gradient(135deg, var(--primary-green) 0%, #059669 100%);
    border: none;
    border-radius: 25px;
}

.btn-warning {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    border: none;
    border-radius: 25px;
}

.btn-info {
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--alibaba-dark-blue) 100%);
    border: none;
    border-radius: 25px;
}

/* Alerts */
.alert {
    border: none;
    border-radius: 12px;
    border-left: 4px solid;
}

.alert-info {
    background: linear-gradient(135deg, #EBF8FF 0%, #BEE3F8 100%);
    border-left-color: var(--primary-blue);
}

.alert-warning {
    background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
    border-left-color: #F59E0B;
}

/* Tables */
.table {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

.table thead th {
    background: linear-gradient(135deg, var(--dark-bg) 0%, #374151 100%);
    color: white;
    border: none;
    font-weight: 600;
}

/* Stats Cards */
.stats-card {
    background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
    color: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    margin-bottom: 20px;
}

.stats-card h3 {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 5px;
}

.stats-card p {
    margin: 0;
    opacity: 0.9;
}

/* Contact Info */
.contact-info {
    background: linear-gradient(135deg, #F3F4F6 0%, #E5E7EB 100%);
    border-left: 4px solid var(--alibaba-orange);
    border-radius: 12px;
    padding: 30px;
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
            <a href="{{ route('home') }}" class="logo">Boztech Epazar</a>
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
            <a href="#" class="action-btn">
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
                <h1>{{ $pageTitle ?? 'Sayfa Başlığı' }}</h1>
                @if(isset($pageSubtitle))
                    <p class="lead">{{ $pageSubtitle }}</p>
                @endif
            </div>
        </div>
        
        <!-- Page Body -->
        <div class="page-body">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Ana Sayfa</a></li>
                    @if(isset($breadcrumbs))
                        @foreach($breadcrumbs as $breadcrumb)
                            <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}">
                                @if($loop->last)
                                    {{ $breadcrumb['title'] }}
                                @else
                                    <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['title'] }}</a>
                                @endif
                            </li>
                        @endforeach
                    @else
                        <li class="breadcrumb-item active">{{ $pageTitle ?? 'Sayfa' }}</li>
                    @endif
                </ol>
            </nav>

            <!-- Page Content -->
            <div class="page-content">
                {!! $pageContent ?? '<p>Sayfa içeriği yakında eklenecek...</p>' !!}
            </div>

            <!-- Contact Info (for specific pages) -->
            @if(isset($showContactInfo) && $showContactInfo)
                <div class="contact-info mt-5">
                    <h3 class="h5 mb-3">İletişim Bilgileri</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Telefon:</strong> <a href="tel:08502524000">0850 252 40 00</a></p>
                            <p><strong>E-posta:</strong> <a href="mailto:info@ticaret.com">info@ticaret.com</a></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Adres:</strong> Ticaret Plaza, İstanbul, Türkiye</p>
                            <p><strong>Çalışma Saatleri:</strong> Pazartesi - Cuma 09:00 - 18:00</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Back to Home -->
            <div class="text-center mt-5">
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-house me-2"></i>Ana Sayfaya Dön
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
