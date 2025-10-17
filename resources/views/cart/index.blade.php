@extends('layouts.app')

@section('title', 'Sepetim - Ticaret Marketplace')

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
    position: relative;
}

.user-actions .action-btn:hover {
    color: var(--alibaba-orange);
}

.user-actions .action-btn i {
    font-size: 20px;
    margin-bottom: 2px;
}

.cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--alibaba-orange);
    color: white;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: bold;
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

/* Cart Items */
.cart-item {
    display: flex;
    align-items: center;
    padding: 20px;
    border: 1px solid var(--alibaba-border);
    border-radius: 12px;
    margin-bottom: 20px;
    background: white;
    transition: box-shadow 0.3s ease;
}

.cart-item:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.cart-item-image {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 20px;
}

.cart-item-info {
    flex: 1;
}

.cart-item-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.cart-item-price {
    font-size: 1.1rem;
    color: var(--alibaba-orange);
    font-weight: 600;
    margin-bottom: 10px;
}

.cart-item-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.quantity-controls {
    display: flex;
    align-items: center;
    border: 1px solid var(--alibaba-border);
    border-radius: 8px;
    overflow: hidden;
}

.quantity-btn {
    background: var(--alibaba-gray);
    border: none;
    padding: 8px 12px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.quantity-btn:hover {
    background: var(--alibaba-orange);
    color: white;
}

.quantity-input {
    border: none;
    padding: 8px 12px;
    text-align: center;
    width: 60px;
    font-weight: 600;
}

.remove-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.remove-btn:hover {
    background: #c82333;
}

/* Cart Summary */
.cart-summary {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 30px;
    border-radius: 12px;
    margin-top: 30px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    font-size: 1.1rem;
}

.summary-row.total {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--alibaba-orange);
    border-top: 2px solid var(--alibaba-orange);
    padding-top: 15px;
    margin-top: 20px;
}

.checkout-btn {
    background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1.1rem;
    width: 100%;
    margin-top: 20px;
    transition: all 0.3s ease;
}

.checkout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 53, 0.3);
}

.empty-cart {
    text-align: center;
    padding: 60px 20px;
}

.empty-cart i {
    font-size: 4rem;
    color: var(--alibaba-border);
    margin-bottom: 20px;
}

.empty-cart h3 {
    color: var(--text-secondary);
    margin-bottom: 15px;
}

.empty-cart p {
    color: var(--text-secondary);
    margin-bottom: 30px;
}

.shop-btn {
    background: var(--alibaba-orange);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.shop-btn:hover {
    background: var(--alibaba-dark-orange);
    transform: translateY(-2px);
    color: white;
    text-decoration: none;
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
    
    .cart-item {
        flex-direction: column;
        text-align: center;
    }
    
    .cart-item-image {
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .cart-item-actions {
        justify-content: center;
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
    
    .cart-item-image {
        width: 100px;
        height: 100px;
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
                <span class="cart-count" id="cartCount">{{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}</span>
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
                <h1>Sepetim</h1>
                <p class="lead">Alışveriş sepetinizdeki ürünler</p>
            </div>
        </div>
        
        <!-- Page Body -->
        <div class="page-body">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Ana Sayfa</a></li>
                    <li class="breadcrumb-item active">Sepetim</li>
                </ol>
            </nav>

            @if(count($cartItems) > 0)
                <!-- Cart Items -->
                <div class="cart-items">
                    @foreach($cartItems as $cartItem)
                        <div class="cart-item" data-product-id="{{ $cartItem['product']->id }}">
                            <img src="{{ $cartItem['product']->main_image ?? 'https://via.placeholder.com/120x120?text=Ürün+Resmi' }}" 
                                 alt="{{ $cartItem['product']->name }}" class="cart-item-image">
                            
                            <div class="cart-item-info">
                                <h3 class="cart-item-title">{{ $cartItem['product']->name }}</h3>
                                <div class="cart-item-price">₺{{ number_format($cartItem['price'], 2) }}</div>
                                
                                <div class="cart-item-actions">
                                    <div class="quantity-controls">
                                        <button class="quantity-btn" onclick="updateQuantity({{ $cartItem['product']->id }}, {{ $cartItem['quantity'] - 1 }})">-</button>
                                        <input type="number" class="quantity-input" value="{{ $cartItem['quantity'] }}" 
                                               onchange="updateQuantity({{ $cartItem['product']->id }}, this.value)">
                                        <button class="quantity-btn" onclick="updateQuantity({{ $cartItem['product']->id }}, {{ $cartItem['quantity'] + 1 }})">+</button>
                                    </div>
                                    
                                    <button class="remove-btn" onclick="removeItem({{ $cartItem['product']->id }})">
                                        <i class="bi bi-trash"></i> Kaldır
                                    </button>
                                </div>
                            </div>
                            
                            <div class="cart-item-subtotal">
                                <strong>₺{{ number_format($cartItem['subtotal'], 2) }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3 class="mb-4">Sipariş Özeti</h3>
                    
                    <div class="summary-row">
                        <span>Ara Toplam:</span>
                        <span>₺{{ number_format($total, 2) }}</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Kargo:</span>
                        <span>Ücretsiz</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>KDV:</span>
                        <span>₺{{ number_format($total * 0.18, 2) }}</span>
                    </div>
                    
                    <div class="summary-row total">
                        <span>Toplam:</span>
                        <span>₺{{ number_format($total * 1.18, 2) }}</span>
                    </div>
                    
                    <button class="checkout-btn">
                        <i class="bi bi-credit-card me-2"></i>Ödemeye Geç
                    </button>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="empty-cart">
                    <i class="bi bi-cart-x"></i>
                    <h3>Sepetiniz Boş</h3>
                    <p>Alışverişe başlamak için ürünlere göz atın</p>
                    <a href="{{ route('home') }}" class="shop-btn">
                        <i class="bi bi-shop me-2"></i>Alışverişe Başla
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function updateQuantity(productId, quantity) {
    if (quantity < 1) {
        removeItem(productId);
        return;
    }
    
    fetch('/cart/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Güncelleme başarısız: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
}

function removeItem(productId) {
    if (confirm('Bu ürünü sepetten kaldırmak istediğinizden emin misiniz?')) {
        fetch('/cart/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Kaldırma başarısız: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu');
        });
    }
}
</script>
@endsection
