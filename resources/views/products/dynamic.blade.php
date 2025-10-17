<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['title'] ?? 'Ürün Detay'; ?> - Ürün Detay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-orange: #FF6600;
            --text-primary: #333;
            --text-secondary: #666;
            --border-light: #eee;
            --white: #fff;
            --light-gray: #f8f9fa;
            --flormar-green: #4CAF50;
            --flormar-purple: #8A2BE2;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-gray);
            color: var(--text-primary);
        }
        
        .container {
            max-width: 1200px;
        }
        
        .product-detail-wrapper {
            background-color: var(--white);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-top: 30px;
        }

        /* Left Column - Image Gallery */
        .product-images-section {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .main-image-container {
            position: relative;
            width: 100%;
            max-width: 500px;
            height: 500px;
            background-color: var(--light-gray);
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .main-product-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .image-overlay-text {
            position: absolute;
            color: #333;
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
            transform-origin: 0 0;
        }
        
        .overlay-left {
            top: 50%;
            left: 15px;
            transform: translateY(-50%) rotate(-90deg);
        }
        
        .overlay-right {
            top: 50%;
            right: 15px;
            transform: translateY(-50%) rotate(90deg);
        }
        
        .overlay-bottom-left {
            position: absolute;
            bottom: 15px;
            left: 15px;
            font-size: 12px;
            font-weight: normal;
            color: var(--text-secondary);
        }
        
        .cheaper-price-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: var(--flormar-purple);
            color: var(--white);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 10px;
            text-align: center;
            line-height: 1.2;
            padding: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .thumbnail-gallery {
            display: flex;
            gap: 10px;
            justify-content: center;
            width: 100%;
            max-width: 500px;
        }
        
        .thumbnail-gallery img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border: 1px solid var(--border-light);
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .thumbnail-gallery img.active,
        .thumbnail-gallery img:hover {
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 2px rgba(255, 102, 0, 0.3);
        }

        /* Right Column - Product Info (Sticky) */
        .product-info-panel {
            padding: 20px;
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 20px;
            height: fit-content;
        }
        
        .product-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 10px;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 14px;
            color: var(--text-secondary);
        }
        
        .product-rating .stars {
            color: #FFD700;
            margin-right: 5px;
        }
        
        .seller-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-light);
        }
        
        .seller-name {
            font-weight: 600;
            color: var(--primary-orange);
            cursor: pointer;
        }
        
        .official-seller-badge {
            background-color: var(--flormar-green);
            color: var(--white);
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 3px;
        }
        
        .seller-rating {
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .seller-actions a {
            color: var(--primary-orange);
            text-decoration: none;
            font-size: 14px;
            margin-left: 10px;
        }

        .price-section {
            margin-bottom: 15px;
        }
        
        .current-price {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-orange);
            margin-bottom: 5px;
        }
        
        .savings-box {
            background-color: #E8F5E9;
            color: #2E7D32;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 5px;
        }
        
        .premium-price {
            font-size: 16px;
            color: var(--text-secondary);
            margin-bottom: 10px;
        }
        
        .discount-banner {
            background-color: #FFF3E0;
            color: var(--primary-orange);
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 15px;
        }

        .color-tone-selection {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .color-tone-selection img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border: 1px solid var(--border-light);
            border-radius: 4px;
        }

        .action-buttons-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            align-items: center;
        }
        
        .btn-add-to-cart {
            background-color: var(--primary-orange);
            color: var(--white);
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-add-to-cart:hover {
            background-color: #e65c00;
        }
        
        .icon-button {
            background: var(--light-gray);
            border: 1px solid var(--border-light);
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .icon-button:hover {
            background-color: var(--border-light);
            color: var(--primary-orange);
        }

        .delivery-options {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-light);
        }
        
        .delivery-options h5 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .delivery-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 5px;
        }
        
        .delivery-item img {
            height: 20px;
        }
        
        .delivery-info-box {
            background-color: #E0F7FA;
            color: #00796B;
            padding: 10px;
            border-radius: 4px;
            font-size: 13px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 10px;
        }

        .product-details-summary {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-light);
        }
        
        .product-details-summary h5 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .detail-row span:first-child {
            color: var(--text-secondary);
        }
        
        .detail-row span:last-child {
            font-weight: 500;
        }
        
        .all-details-link {
            color: var(--primary-orange);
            text-decoration: none;
            font-size: 14px;
            margin-top: 10px;
            display: inline-block;
        }

        .coupon-section {
            margin-bottom: 20px;
        }
        
        .coupon-card {
            background-color: #FFFDE7;
            border: 1px dashed #FFD700;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .coupon-info {
            flex-grow: 1;
        }
        
        .coupon-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary-orange);
        }
        
        .coupon-min-spend {
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        .coupon-actions {
            display: flex;
            flex-direction: column;
            gap: 5px;
            align-items: flex-end;
        }
        
        .btn-coupon-action {
            background-color: var(--primary-orange);
            color: var(--white);
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
        }
        
        .coupon-validity {
            font-size: 11px;
            color: var(--text-secondary);
        }
        
        .coupon-details-link {
            font-size: 11px;
            color: var(--primary-orange);
            text-decoration: none;
        }

        /* Top Right Panel - Campaigns */
        .campaigns-panel {
            background-color: var(--white);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        .campaigns-panel h5 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .campaign-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--text-primary);
            margin-bottom: 10px;
        }
        
        .campaign-item i {
            color: var(--flormar-green);
        }
        
        .premium-promo {
            background-color: #FCE4EC;
            color: #C2185B;
            padding: 12px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            font-weight: 600;
        }
        
        .premium-promo .badge {
            background-color: #C2185B;
            color: var(--white);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        
        .advantageous-price-badge {
            background-color: #FFF3E0;
            color: var(--primary-orange);
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            margin-top: 15px;
        }

        /* Bottom Tabs & Description */
        .product-tabs {
            margin-top: 30px;
            border-bottom: 1px solid var(--border-light);
        }
        
        .product-tabs .nav-link {
            color: var(--text-secondary);
            font-weight: 500;
            padding: 15px 20px;
            border: none;
            border-bottom: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .product-tabs .nav-link.active {
            color: var(--primary-orange);
            border-bottom-color: var(--primary-orange);
            background-color: transparent;
        }
        
        .product-tabs .nav-link:hover {
            color: var(--primary-orange);
        }
        
        .tab-content {
            padding: 20px 0;
            line-height: 1.6;
            color: var(--text-primary);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row mt-4">
            <!-- Campaigns and Additional Info (Top Right Panel) -->
            <div class="col-lg-3 order-lg-3">
                <div class="campaigns-panel">
                    <h5>Kampanyalar</h5>
                    <div class="campaign-item">
                        <i class="bi bi-tag-fill"></i> <?php echo $product['seller'] ?? 'Satıcı'; ?> seçili ürünlerde %10 indirim
                    </div>
                    <div class="campaign-item">
                        <i class="bi bi-gift-fill"></i> <?php echo $product['seller'] ?? 'Satıcı'; ?> seçili ürünlerde 800 TL ve üzerine 200 TL indirim
                    </div>
                    <div class="campaign-item">
                        <i class="bi bi-truck"></i> 300 TL üzeri kargo bedava
                    </div>
                    <div class="premium-promo">
                        <span class="badge">PREMIUM</span>
                        <span>Premium'a geç, avantajlarını katla!</span>
                        <i class="bi bi-chevron-right"></i>
                    </div>
                    <h5 class="mt-4">Ek bilgiler</h5>
                    <div class="advantageous-price-badge">
                        AVANTAJLI FİYAT
                    </div>
                </div>
            </div>

            <!-- Product Detail Wrapper -->
            <div class="col-lg-9 order-lg-1">
                <div class="product-detail-wrapper">
                    <div class="row">
                        <!-- Left Column - Product Image Gallery -->
                        <div class="col-lg-6">
                            <div class="product-images-section">
                                <div class="main-image-container">
                                    <img src="<?php echo $product['images'][0] ?? 'https://via.placeholder.com/500x500'; ?>" alt="<?php echo $product['title'] ?? 'Ürün'; ?>" class="main-product-image" id="mainProductImage">
                                    <div class="image-overlay-text overlay-left">ÖZEL TASA ^ KALIN FIRÇA</div>
                                    <div class="image-overlay-text overlay-right">İNCİ PARLAKLIĞI</div>
                                    <div class="overlay-bottom-left">PL308 SNOW GLAM</div>
                                    <div class="cheaper-price-badge">UCUZUNU BULURSAN FARKINI İADE</div>
                                </div>
                                <div class="thumbnail-gallery">
                                    <?php for($i = 0; $i < 4; $i++): ?>
                                    <img src="<?php echo $product['thumbnails'][$i] ?? 'https://via.placeholder.com/200x200'; ?>" alt="Thumbnail <?php echo $i+1; ?>" class="<?php echo $i === 0 ? 'active' : ''; ?>" onclick="changeMainImage(this)">
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Product Information Panel -->
                        <div class="col-lg-6">
                            <div class="product-info-panel">
                                <h1 class="product-title"><?php echo $product['title'] ?? 'Ürün Başlığı'; ?></h1>
                                <div class="product-rating">
                                    <span class="stars">★★★★★</span> <?php echo $product['rating'] ?? '4,8'; ?> <span class="ms-2"><?php echo $product['reviews'] ?? '405'; ?> Değerlendirme</span> <i class="bi bi-info-circle ms-1"></i>
                                </div>
                                <div class="seller-info">
                                    <span>Satıcı: <span class="seller-name"><?php echo $product['seller'] ?? 'Satıcı'; ?></span></span>
                                    <span class="official-seller-badge"><i class="bi bi-check-circle-fill"></i> Resmi Satıcı</span>
                                    <span class="seller-rating"><?php echo $product['sellerRating'] ?? '9,5'; ?></span>
                                    <div class="seller-actions">
                                        <a href="#">Takip et, kazan</a>
                                        <a href="#">Satıcıya sor</a>
                                    </div>
                                </div>
                                <div class="price-section">
                                    <div class="current-price"><?php echo $product['price'] ?? '0,00 TL'; ?></div>
                                    <div class="savings-box">
                                        <i class="bi bi-currency-dollar"></i> Kazancımı gör 6,60 TL <i class="bi bi-chevron-down"></i>
                                    </div>
                                    <div class="premium-price">Premium ile 59,39 TL</div>
                                    <div class="discount-banner"><?php echo $product['seller'] ?? 'Satıcı'; ?> satıcılı seçili ürünlerde %10 indirim</div>
                                </div>
                                <div class="color-tone-selection">
                                    <span>Renk Tonu: <?php echo explode(' - ', $product['title'] ?? 'Ürün')[0]; ?></span>
                                    <img src="<?php echo $product['thumbnails'][0] ?? 'https://via.placeholder.com/100x100'; ?>" alt="Color Tone Thumbnail">
                                </div>
                                <div class="action-buttons-group">
                                    <button class="btn-add-to-cart" onclick="addToCart()">
                                        <i class="bi bi-cart-fill"></i> Sepete ekle
                                    </button>
                                    <button class="icon-button"><i class="bi bi-heart"></i></button>
                                    <button class="icon-button"><i class="bi bi-bookmark"></i></button>
                                </div>
                                <div class="delivery-options">
                                    <h5>Teslimat Seçenekleri</h5>
                                    <div class="delivery-item">
                                        <i class="bi bi-truck"></i> Tahmini 10 Ekim Cuma günü kargoda
                                    </div>
                                    <div class="delivery-item">
                                        <i class="bi bi-box"></i> Standart Teslimat <img src="https://via.placeholder.com/60x20/FF6600/FFFFFF?text=hepsiJET" alt="hepsiJET Logo">
                                    </div>
                                    <div class="delivery-info-box">
                                        <i class="bi bi-info-circle-fill"></i>
                                        <span>En hızlı teslimat seçeneklerini ve Hepsimat Noktalarını görmek için konumunu seç ve alışverişe başla</span>
                                    </div>
                                </div>
                                <div class="product-details-summary">
                                    <h5>Ürün Bilgileri</h5>
                                    <div class="detail-row">
                                        <span>Yurt Dışı Satış:</span> <span>Yok</span>
                                    </div>
                                    <div class="detail-row">
                                        <span>Stok Kodu:</span> <span><?php echo strtoupper(substr($product['seller'] ?? 'PROD', 0, 4)) . date('Ymd'); ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span>Stok Adedi:</span> <span>10.000 adetten az</span>
                                    </div>
                                    <a href="#" class="all-details-link">Tüm Ürün Bilgileri</a>
                                </div>
                                <div class="coupon-section">
                                    <h5>Kuponlar</h5>
                                    <div class="coupon-card">
                                        <div class="coupon-info">
                                            <div class="coupon-value">100 TL</div>
                                            <div class="coupon-min-spend">Alt limit: 700 TL</div>
                                        </div>
                                        <div class="coupon-actions">
                                            <button class="btn-coupon-action">Takip et, kazan</button>
                                            <div class="coupon-validity">Geçerlilik 31.10.2025 23:59</div>
                                            <a href="#" class="coupon-details-link">Detaylar</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Tabs and Product Description -->
        <div class="row mt-4">
            <div class="col-12">
                <ul class="nav nav-tabs product-tabs" id="productDetailTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab" aria-controls="description" aria-selected="true">Ürün Açıklaması</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">Değerlendirmeler <?php echo $product['reviews'] ?? '405'; ?></button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="qa-tab" data-bs-toggle="tab" data-bs-target="#qa" type="button" role="tab" aria-controls="qa" aria-selected="false">Soru Cevap</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="installments-tab" data-bs-toggle="tab" data-bs-target="#installments" type="button" role="tab" aria-controls="installments" aria-selected="false">Kredi Kart Taksitleri</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="loan-tab" data-bs-toggle="tab" data-bs-target="#loan" type="button" role="tab" aria-controls="loan" aria-selected="false">Alışveriş Kredisi</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="returns-tab" data-bs-toggle="tab" data-bs-target="#returns" type="button" role="tab" aria-controls="returns" aria-selected="false">İptal ve İade Koşulları</button>
                    </li>
                </ul>
                <div class="tab-content" id="productDetailTabsContent">
                    <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
                        <p><?php echo $product['title'] ?? 'Ürün'; ?> hakkında detaylı bilgiler. Bu ürün yüksek kaliteli malzemelerden üretilmiştir ve uzun süre kullanım için tasarlanmıştır. Modern tasarımı ve fonksiyonelliği ile dikkat çeken bu ürün, günlük kullanım için idealdir.</p>
                    </div>
                    <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                        <p>Değerlendirmeler burada gösterilecek.</p>
                    </div>
                    <div class="tab-pane fade" id="qa" role="tabpanel" aria-labelledby="qa-tab">
                        <p>Soru ve Cevaplar burada gösterilecek.</p>
                    </div>
                    <div class="tab-pane fade" id="installments" role="tabpanel" aria-labelledby="installments-tab">
                        <p>Kredi Kartı Taksit bilgileri burada gösterilecek.</p>
                    </div>
                    <div class="tab-pane fade" id="loan" role="tabpanel" aria-labelledby="loan-tab">
                        <p>Alışveriş Kredisi bilgileri burada gösterilecek.</p>
                    </div>
                    <div class="tab-pane fade" id="returns" role="tabpanel" aria-labelledby="returns-tab">
                        <p>İptal ve İade Koşulları burada gösterilecek.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function changeMainImage(thumbnail) {
            const mainImage = document.getElementById('mainProductImage');
            mainImage.src = thumbnail.src;

            document.querySelectorAll('.thumbnail-gallery img').forEach(img => {
                img.classList.remove('active');
            });
            thumbnail.classList.add('active');
        }

        function addToCart() {
            alert('<?php echo $product['title'] ?? 'Ürün'; ?> sepete eklendi!');
        }
    </script>
</body>
</html>
