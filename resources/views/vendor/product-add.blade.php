<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Ürün Ekle - <?= $_SESSION['vendor_store_name'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --vendor-primary: #28a745;
            --vendor-dark: #1e7e34;
            --vendor-light: #d4edda;
            --vendor-orange: #fd7e14;
            --vendor-blue: #007bff;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            background-color: var(--vendor-light);
            color: var(--vendor-primary);
            border-left-color: var(--vendor-primary);
        }
        
        .sidebar .nav-link.active {
            background-color: var(--vendor-light);
            color: var(--vendor-primary);
            border-left-color: var(--vendor-primary);
            font-weight: 600;
        }
        
        .main-content {
            padding: 2rem;
        }
        
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: #666;
            font-size: 1.1rem;
        }
        
        .form-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 2rem;
        }
        
        .form-control, .form-select, .form-control-file {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--vendor-primary);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        
        .btn-vendor {
            background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-dark) 100%);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-vendor:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            color: white;
        }
        
        .btn-outline-vendor {
            border: 2px solid var(--vendor-primary);
            color: var(--vendor-primary);
            background: transparent;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-outline-vendor:hover {
            background: var(--vendor-primary);
            color: white;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .required {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/vendor">
                <i class="bi bi-shop me-2"></i>Satıcı Paneli
            </a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i><?= $_SESSION['vendor_store_name'] ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/vendor/profile"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><a class="dropdown-item" href="/vendor/settings"><i class="bi bi-gear me-2"></i>Ayarlar</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/vendor/logout"><i class="bi bi-box-arrow-right me-2"></i>Çıkış Yap</a></li>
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
                        <a class="nav-link" href="/vendor">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a class="nav-link active" href="/vendor/products">
                            <i class="bi bi-box me-2"></i>Ürünlerim
                        </a>
                        <a class="nav-link" href="/vendor/orders">
                            <i class="bi bi-cart-check me-2"></i>Siparişler
                        </a>
                        <a class="nav-link" href="/vendor/revenue">
                            <i class="bi bi-graph-up me-2"></i>Gelir Raporları
                        </a>
                        <a class="nav-link" href="/vendor/customers">
                            <i class="bi bi-people me-2"></i>Müşteriler
                        </a>
                        <a class="nav-link" href="/vendor/analytics">
                            <i class="bi bi-bar-chart me-2"></i>Analitik
                        </a>
                        <a class="nav-link" href="/vendor/settings">
                            <i class="bi bi-gear me-2"></i>Ayarlar
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Page Header -->
                    <div class="page-header">
                        <h1 class="page-title">Yeni Ürün Ekle</h1>
                        <p class="page-subtitle">Mağazanıza yeni ürün ekleyin ve satışa başlayın.</p>
                        <div class="d-flex gap-2 mt-3">
                            <a href="/vendor/products" class="btn-outline-vendor">
                                <i class="bi bi-arrow-left me-2"></i>Ürünlere Dön
                            </a>
                        </div>
                    </div>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            <?php if ($_GET['error'] === 'required'): ?>
                                <i class="bi bi-exclamation-triangle me-2"></i>Lütfen tüm zorunlu alanları doldurun.
                            <?php elseif ($_GET['error'] === 'missing_attributes'): ?>
                                <i class="bi bi-exclamation-triangle me-2"></i>Lütfen kategori özelliklerini eksiksiz doldurun.
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Product Form -->
                    <form method="POST" action="/vendor/products/add" enctype="multipart/form-data">
                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-info-circle me-2"></i>Temel Bilgiler</h5>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Ürün Adı <span class="required">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" required 
                                               placeholder="Örn: Samsung Galaxy S24 Ultra 256GB">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="sku" class="form-label">SKU Kodu</label>
                                        <input type="text" class="form-control" id="sku" name="sku" 
                                               placeholder="Örn: SAMSUNG-S24U-256">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Ürün Açıklaması</label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                          placeholder="Ürününüzün detaylı açıklamasını yazın..."></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="main_category" class="form-label">Ana Kategori <span class="required">*</span></label>
                                        <select class="form-select" id="main_category" name="main_category" required>
                                            <option value="">Ana Kategori Seçin</option>
                                            <option value="elektronik">Elektronik</option>
                                            <option value="giyim">Giyim</option>
                                            <option value="ayakkabi">Ayakkabı</option>
                                            <option value="ev_yasam">Ev & Yaşam</option>
                                            <option value="spor">Spor</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="sub_category" class="form-label">Alt Kategori <span class="required">*</span></label>
                                        <select class="form-select" id="sub_category" name="sub_category" required disabled>
                                            <option value="">Önce ana kategori seçin</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Dinamik Kategori Özellikleri -->
                            <div id="category-attributes" style="display: none;">
                                <h6 class="mb-3"><i class="bi bi-tags me-2"></i>Kategori Özellikleri</h6>
                                <div id="attributes-container"></div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-currency-dollar me-2"></i>Fiyat & Stok</h5>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="currency" class="form-label">Para Birimi <span class="required">*</span></label>
                                        <select class="form-select" id="currency" name="currency" required>
                                            <option value="TRY" selected>₺ Türk Lirası</option>
                                            <option value="USD">$ Amerikan Doları</option>
                                            <option value="EUR">€ Euro</option>
                                        </select>
                                        <small class="form-text text-muted">Kurlar TCMB'den otomatik güncellenir</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Satış Fiyatı <span class="required">*</span></label>
                                        <input type="number" class="form-control" id="price" name="price" required 
                                               placeholder="0.00" step="0.01" min="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="cost_price" class="form-label">Maliyet Fiyatı</label>
                                        <input type="number" class="form-control" id="cost_price" name="cost_price" 
                                               placeholder="0.00" step="0.01" min="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="stock" class="form-label">Stok Miktarı <span class="required">*</span></label>
                                        <input type="number" class="form-control" id="stock" name="stock" required 
                                               placeholder="0" min="0">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="weight" class="form-label">Ağırlık (kg)</label>
                                        <input type="number" class="form-control" id="weight" name="weight" 
                                               placeholder="0.00" step="0.01" min="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="dimensions" class="form-label">Boyutlar (cm)</label>
                                        <input type="text" class="form-control" id="dimensions" name="dimensions" 
                                               placeholder="Örn: 15x10x5">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-image me-2"></i>Ürün Görselleri</h5>
                            
                            <div class="mb-3">
                                <label for="images" class="form-label">Ürün Fotoğrafları</label>
                                <input type="file" class="form-control" id="images" name="images[]" multiple 
                                       accept="image/*">
                                <div class="form-text">Birden fazla fotoğraf seçebilirsiniz. İlk fotoğraf ana görsel olacaktır.</div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-tags me-2"></i>SEO & Etiketler</h5>
                            
                            <div class="mb-3">
                                <label for="seo_title" class="form-label">SEO Başlığı</label>
                                <input type="text" class="form-control" id="seo_title" name="seo_title" 
                                       placeholder="Arama motorları için başlık">
                            </div>
                            
                            <div class="mb-3">
                                <label for="seo_description" class="form-label">SEO Açıklaması</label>
                                <textarea class="form-control" id="seo_description" name="seo_description" rows="2" 
                                          placeholder="Arama motorları için açıklama"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="tags" class="form-label">Etiketler</label>
                                <input type="text" class="form-control" id="tags" name="tags" 
                                       placeholder="etiket1, etiket2, etiket3">
                                <div class="form-text">Etiketleri virgül ile ayırın.</div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="/vendor/products" class="btn-outline-vendor">
                                <i class="bi bi-x-circle me-2"></i>İptal
                            </a>
                            <button type="submit" class="btn-vendor">
                                <i class="bi bi-plus-circle me-2"></i>Ürünü Ekle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Kategori verileri
        const categories = {
            elektronik: {
                name: 'Elektronik',
                subcategories: {
                    bilgisayar: {
                        name: 'Bilgisayar',
                        attributes: {
                            marka: {type: 'select', required: true, options: ['Apple', 'Dell', 'HP', 'Lenovo', 'Asus', 'MSI', 'Acer']},
                            islemci: {type: 'select', required: true, options: ['Intel i3', 'Intel i5', 'Intel i7', 'Intel i9', 'AMD Ryzen 3', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9']},
                            ram: {type: 'select', required: true, options: ['4GB', '8GB', '16GB', '32GB', '64GB']},
                            depolama: {type: 'select', required: true, options: ['128GB SSD', '256GB SSD', '512GB SSD', '1TB SSD', '2TB SSD', '1TB HDD', '2TB HDD']},
                            ekran_boyutu: {type: 'select', required: true, options: ['11"', '13"', '14"', '15"', '17"', '21"', '24"', '27"', '32"']},
                            isletim_sistemi: {type: 'select', required: true, options: ['Windows 11', 'Windows 10', 'macOS', 'Linux', 'Chrome OS']},
                            grafik_karti: {type: 'select', required: false, options: ['Entegre', 'NVIDIA GTX 1650', 'NVIDIA GTX 1660', 'NVIDIA RTX 3060', 'NVIDIA RTX 3070', 'NVIDIA RTX 3080', 'AMD Radeon RX 6600', 'AMD Radeon RX 6700']},
                            renk: {type: 'select', required: false, options: ['Siyah', 'Beyaz', 'Gümüş', 'Altın', 'Gri', 'Mavi', 'Kırmızı']}
                        }
                    },
                    telefon: {
                        name: 'Telefon',
                        attributes: {
                            marka: {type: 'select', required: true, options: ['Apple', 'Samsung', 'Huawei', 'Xiaomi', 'Oppo', 'Vivo', 'OnePlus', 'Google']},
                            model: {type: 'text', required: true, placeholder: 'Örn: iPhone 15 Pro Max'},
                            depolama: {type: 'select', required: true, options: ['64GB', '128GB', '256GB', '512GB', '1TB']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Gümüş', 'Altın', 'Mavi', 'Kırmızı', 'Mor', 'Yeşil']},
                            ekran_boyutu: {type: 'select', required: true, options: ['5.4"', '6.1"', '6.7"', '6.9"']},
                            kamera: {type: 'select', required: false, options: ['12MP', '48MP', '64MP', '108MP', '200MP']},
                            batarya: {type: 'text', required: false, placeholder: 'Örn: 4000mAh'},
                            isletim_sistemi: {type: 'select', required: true, options: ['iOS', 'Android']}
                        }
                    },
                    tablet: {
                        name: 'Tablet',
                        attributes: {
                            marka: {type: 'select', required: true, options: ['Apple', 'Samsung', 'Huawei', 'Lenovo', 'Microsoft', 'Amazon']},
                            model: {type: 'text', required: true, placeholder: 'Örn: iPad Air 5'},
                            ekran_boyutu: {type: 'select', required: true, options: ['7"', '8"', '9"', '10"', '11"', '12"', '13"']},
                            depolama: {type: 'select', required: true, options: ['32GB', '64GB', '128GB', '256GB', '512GB', '1TB']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Gümüş', 'Altın', 'Gri', 'Mavi', 'Pembe']},
                            wifi: {type: 'checkbox', required: false, label: 'WiFi Desteği'},
                            cellular: {type: 'checkbox', required: false, label: 'Cellular Desteği'}
                        }
                    },
                    kulaklik: {
                        name: 'Kulaklık',
                        attributes: {
                            marka: {type: 'select', required: true, options: ['Apple', 'Sony', 'Bose', 'Sennheiser', 'JBL', 'Beats', 'Samsung', 'Huawei']},
                            tip: {type: 'select', required: true, options: ['Kablolu', 'Kablosuz', 'True Wireless', 'Over-Ear', 'On-Ear', 'In-Ear']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Gümüş', 'Altın', 'Mavi', 'Kırmızı', 'Yeşil', 'Pembe']},
                            noise_cancelling: {type: 'checkbox', required: false, label: 'Gürültü Engelleme'},
                            mikrofon: {type: 'checkbox', required: false, label: 'Mikrofon'},
                            batarya_suresi: {type: 'text', required: false, placeholder: 'Örn: 30 saat'}
                        }
                    }
                }
            },
            giyim: {
                name: 'Giyim',
                subcategories: {
                    kadin_giyim: {
                        name: 'Kadın Giyim',
                        attributes: {
                            kategori: {type: 'select', required: true, options: ['Elbise', 'Gömlek', 'Tişört', 'Pantolon', 'Jean', 'Etek', 'Kazak', 'Hırka', 'Mont', 'Ceket']},
                            beden: {type: 'select', required: true, options: ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']},
                            malzeme: {type: 'select', required: false, options: ['Pamuk', 'Polyester', 'Yün', 'İpek', 'Keten', 'Denim', 'Deri', 'Suni Deri']},
                            sezon: {type: 'select', required: false, options: ['Yaz', 'Kış', 'İlkbahar', 'Sonbahar', 'Dört Mevsim']},
                            yas_grubu: {type: 'select', required: false, options: ['18-25', '26-35', '36-45', '46-55', '55+']}
                        }
                    },
                    erkek_giyim: {
                        name: 'Erkek Giyim',
                        attributes: {
                            kategori: {type: 'select', required: true, options: ['Gömlek', 'Tişört', 'Pantolon', 'Jean', 'Kazak', 'Hırka', 'Mont', 'Ceket', 'Şort', 'Takım Elbise']},
                            beden: {type: 'select', required: true, options: ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']},
                            malzeme: {type: 'select', required: false, options: ['Pamuk', 'Polyester', 'Yün', 'İpek', 'Keten', 'Denim', 'Deri', 'Suni Deri']},
                            sezon: {type: 'select', required: false, options: ['Yaz', 'Kış', 'İlkbahar', 'Sonbahar', 'Dört Mevsim']},
                            yas_grubu: {type: 'select', required: false, options: ['18-25', '26-35', '36-45', '46-55', '55+']}
                        }
                    },
                    cocuk_giyim: {
                        name: 'Çocuk Giyim',
                        attributes: {
                            kategori: {type: 'select', required: true, options: ['Elbise', 'Gömlek', 'Tişört', 'Pantolon', 'Jean', 'Etek', 'Kazak', 'Hırka', 'Mont', 'Ceket']},
                            yas_grubu: {type: 'select', required: true, options: ['0-2 Yaş', '3-5 Yaş', '6-8 Yaş', '9-11 Yaş', '12-14 Yaş', '15-17 Yaş']},
                            cinsiyet: {type: 'select', required: true, options: ['Kız', 'Erkek', 'Unisex']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']},
                            malzeme: {type: 'select', required: false, options: ['Pamuk', 'Polyester', 'Yün', 'İpek', 'Keten', 'Denim', 'Deri', 'Suni Deri']}
                        }
                    }
                }
            },
            ayakkabi: {
                name: 'Ayakkabı',
                subcategories: {
                    kadin_ayakkabi: {
                        name: 'Kadın Ayakkabı',
                        attributes: {
                            tip: {type: 'select', required: true, options: ['Spor Ayakkabı', 'Topuklu', 'Babet', 'Sandalet', 'Bot', 'Çizme', 'Terlik', 'Sneaker']},
                            numara: {type: 'select', required: true, options: ['35', '36', '37', '38', '39', '40', '41', '42', '43', '44']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']},
                            malzeme: {type: 'select', required: false, options: ['Deri', 'Suni Deri', 'Kumaş', 'Sentetik', 'Kauçuk', 'Kösele']},
                            topuk_yuksekligi: {type: 'select', required: false, options: ['Düz', '1-3 cm', '4-6 cm', '7-9 cm', '10+ cm']},
                            sezon: {type: 'select', required: false, options: ['Yaz', 'Kış', 'İlkbahar', 'Sonbahar', 'Dört Mevsim']}
                        }
                    },
                    erkek_ayakkabi: {
                        name: 'Erkek Ayakkabı',
                        attributes: {
                            tip: {type: 'select', required: true, options: ['Spor Ayakkabı', 'Klasik', 'Bot', 'Sandalet', 'Terlik', 'Sneaker', 'Loafer', 'Oxford']},
                            numara: {type: 'select', required: true, options: ['38', '39', '40', '41', '42', '43', '44', '45', '46', '47', '48']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Lacivert', 'Kırmızı', 'Mavi', 'Yeşil']},
                            malzeme: {type: 'select', required: false, options: ['Deri', 'Suni Deri', 'Kumaş', 'Sentetik', 'Kauçuk', 'Kösele']},
                            sezon: {type: 'select', required: false, options: ['Yaz', 'Kış', 'İlkbahar', 'Sonbahar', 'Dört Mevsim']}
                        }
                    },
                    cocuk_ayakkabi: {
                        name: 'Çocuk Ayakkabı',
                        attributes: {
                            tip: {type: 'select', required: true, options: ['Spor Ayakkabı', 'Sandalet', 'Bot', 'Terlik', 'Sneaker', 'Klasik']},
                            yas_grubu: {type: 'select', required: true, options: ['0-2 Yaş', '3-5 Yaş', '6-8 Yaş', '9-11 Yaş', '12-14 Yaş']},
                            cinsiyet: {type: 'select', required: true, options: ['Kız', 'Erkek', 'Unisex']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']},
                            malzeme: {type: 'select', required: false, options: ['Deri', 'Suni Deri', 'Kumaş', 'Sentetik', 'Kauçuk']}
                        }
                    }
                }
            },
            ev_yasam: {
                name: 'Ev & Yaşam',
                subcategories: {
                    mobilya: {
                        name: 'Mobilya',
                        attributes: {
                            kategori: {type: 'select', required: true, options: ['Koltuk', 'Kanepe', 'Yatak', 'Dolap', 'Masa', 'Sandalye', 'Sehpa', 'Kitaplık', 'TV Ünitesi']},
                            malzeme: {type: 'select', required: true, options: ['Ahşap', 'MDF', 'Cam', 'Metal', 'Deri', 'Kumaş', 'Plastik', 'Rattan']},
                            renk: {type: 'select', required: true, options: ['Kahverengi', 'Siyah', 'Beyaz', 'Gri', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor']},
                            boyut: {type: 'text', required: false, placeholder: 'Örn: 200x100x80 cm'},
                            stil: {type: 'select', required: false, options: ['Modern', 'Klasik', 'Vintage', 'Minimalist', 'Rustik', 'Endüstriyel']}
                        }
                    },
                    mutfak: {
                        name: 'Mutfak',
                        attributes: {
                            kategori: {type: 'select', required: true, options: ['Tencere', 'Tava', 'Tabak', 'Bardak', 'Çatal', 'Kaşık', 'Bıçak', 'Mikser', 'Blender', 'Kahve Makinesi']},
                            malzeme: {type: 'select', required: true, options: ['Çelik', 'Alüminyum', 'Seramik', 'Cam', 'Plastik', 'Bambu', 'Ahşap']},
                            renk: {type: 'select', required: false, options: ['Beyaz', 'Siyah', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe']},
                            kapasite: {type: 'text', required: false, placeholder: 'Örn: 2 Litre'},
                            enerji_sinifi: {type: 'select', required: false, options: ['A+++', 'A++', 'A+', 'A', 'B', 'C', 'D']}
                        }
                    },
                    dekorasyon: {
                        name: 'Dekorasyon',
                        attributes: {
                            kategori: {type: 'select', required: true, options: ['Tablo', 'Vazo', 'Mum', 'Ayna', 'Saat', 'Halı', 'Perde', 'Yastık', 'Çiçek', 'Hediyelik']},
                            malzeme: {type: 'select', required: false, options: ['Ahşap', 'Metal', 'Cam', 'Seramik', 'Tekstil', 'Plastik', 'Kağıt']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Kahverengi', 'Gri', 'Lacivert']},
                            boyut: {type: 'text', required: false, placeholder: 'Örn: 30x20 cm'},
                            stil: {type: 'select', required: false, options: ['Modern', 'Klasik', 'Vintage', 'Minimalist', 'Rustik', 'Bohem']}
                        }
                    }
                }
            },
            spor: {
                name: 'Spor',
                subcategories: {
                    fitness: {
                        name: 'Fitness',
                        attributes: {
                            kategori: {type: 'select', required: true, options: ['Dambıl', 'Halter', 'Koşu Bandı', 'Bisiklet', 'Eliptik', 'Ağırlık', 'Mat', 'Yoga Bloğu']},
                            agirlik: {type: 'text', required: false, placeholder: 'Örn: 10 kg'},
                            malzeme: {type: 'select', required: false, options: ['Çelik', 'Alüminyum', 'Kauçuk', 'Plastik', 'Ahşap', 'Kumaş']},
                            renk: {type: 'select', required: false, options: ['Siyah', 'Beyaz', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe']},
                            yas_grubu: {type: 'select', required: false, options: ['Çocuk', 'Genç', 'Yetişkin', 'Yaşlı']}
                        }
                    },
                    outdoor: {
                        name: 'Outdoor',
                        attributes: {
                            kategori: {type: 'select', required: true, options: ['Çadır', 'Uyku Tulumu', 'Sırt Çantası', 'Ayakkabı', 'Giyim', 'Kamp Malzemeleri', 'Trekking']},
                            malzeme: {type: 'select', required: false, options: ['Naylon', 'Polyester', 'Gore-Tex', 'Deri', 'Kumaş', 'Alüminyum', 'Çelik']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Gri', 'Mavi', 'Yeşil', 'Kahverengi', 'Turuncu', 'Kırmızı']},
                            kapasite: {type: 'text', required: false, placeholder: 'Örn: 4 Kişilik'},
                            su_gecirmez: {type: 'checkbox', required: false, label: 'Su Geçirmez'}
                        }
                    },
                    takim_sporlari: {
                        name: 'Takım Sporları',
                        attributes: {
                            spor: {type: 'select', required: true, options: ['Futbol', 'Basketbol', 'Voleybol', 'Tenis', 'Badminton', 'Hokey', 'Rugby']},
                            kategori: {type: 'select', required: true, options: ['Top', 'Forma', 'Ayakkabı', 'Ekipman', 'Aksesuar']},
                            beden: {type: 'select', required: false, options: ['XS', 'S', 'M', 'L', 'XL', 'XXL']},
                            renk: {type: 'select', required: true, options: ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil', 'Sarı', 'Turuncu', 'Mor']},
                            yas_grubu: {type: 'select', required: false, options: ['Çocuk', 'Genç', 'Yetişkin']}
                        }
                    }
                }
            }
        };

        // Ana kategori değiştiğinde alt kategorileri güncelle
        document.getElementById('main_category').addEventListener('change', function() {
            const mainCategory = this.value;
            const subCategorySelect = document.getElementById('sub_category');
            const attributesContainer = document.getElementById('category-attributes');
            const attributesDiv = document.getElementById('attributes-container');
            
            // Alt kategori seçeneklerini temizle
            subCategorySelect.innerHTML = '<option value="">Alt Kategori Seçin</option>';
            subCategorySelect.disabled = true;
            attributesContainer.style.display = 'none';
            attributesDiv.innerHTML = '';
            
            if (mainCategory && categories[mainCategory]) {
                subCategorySelect.disabled = false;
                
                // Alt kategorileri ekle
                Object.keys(categories[mainCategory].subcategories).forEach(key => {
                    const option = document.createElement('option');
                    option.value = key;
                    option.textContent = categories[mainCategory].subcategories[key].name;
                    subCategorySelect.appendChild(option);
                });
            }
        });

        // Alt kategori değiştiğinde özellikleri güncelle
        document.getElementById('sub_category').addEventListener('change', function() {
            const mainCategory = document.getElementById('main_category').value;
            const subCategory = this.value;
            const attributesContainer = document.getElementById('category-attributes');
            const attributesDiv = document.getElementById('attributes-container');
            
            attributesDiv.innerHTML = '';
            attributesContainer.style.display = 'none';
            
            if (mainCategory && subCategory && categories[mainCategory] && categories[mainCategory].subcategories[subCategory]) {
                attributesContainer.style.display = 'block';
                
                const attributes = categories[mainCategory].subcategories[subCategory].attributes;
                
                Object.keys(attributes).forEach(key => {
                    const attribute = attributes[key];
                    const div = document.createElement('div');
                    div.className = 'mb-3';
                    
                    let html = `<label for="attr_${key}" class="form-label">${key.replace(/_/g, ' ').toUpperCase()}`;
                    if (attribute.required) {
                        html += ' <span class="required">*</span>';
                    }
                    html += '</label>';
                    
                    if (attribute.type === 'select') {
                        html += `<select class="form-select" id="attr_${key}" name="attributes[${key}]"`;
                        if (attribute.required) html += ' required';
                        html += '><option value="">Seçiniz</option>';
                        attribute.options.forEach(option => {
                            html += `<option value="${option}">${option}</option>`;
                        });
                        html += '</select>';
                    } else if (attribute.type === 'text') {
                        html += `<input type="text" class="form-control" id="attr_${key}" name="attributes[${key}]"`;
                        if (attribute.placeholder) html += ` placeholder="${attribute.placeholder}"`;
                        if (attribute.required) html += ' required';
                        html += '>';
                    } else if (attribute.type === 'checkbox') {
                        html += `<div class="form-check">
                            <input class="form-check-input" type="checkbox" id="attr_${key}" name="attributes[${key}]" value="1">
                            <label class="form-check-label" for="attr_${key}">${attribute.label}</label>
                        </div>`;
                    }
                    
                    div.innerHTML = html;
                    attributesDiv.appendChild(div);
                });
            }
        });

        // Form validasyonu
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value;
            const price = document.getElementById('price').value;
            const stock = document.getElementById('stock').value;
            const mainCategory = document.getElementById('main_category').value;
            const subCategory = document.getElementById('sub_category').value;
            
            if (!name || !price || !stock || !mainCategory || !subCategory) {
                e.preventDefault();
                alert('Lütfen tüm zorunlu alanları doldurun!');
                return false;
            }
            
            if (parseFloat(price) <= 0) {
                e.preventDefault();
                alert('Fiyat 0\'dan büyük olmalıdır!');
                return false;
            }
            
            if (parseInt(stock) < 0) {
                e.preventDefault();
                alert('Stok miktarı negatif olamaz!');
                return false;
            }
        });
        
        // SKU otomatik oluşturma
        document.getElementById('name').addEventListener('input', function() {
            const name = this.value;
            const sku = name.toUpperCase()
                .replace(/[^A-Z0-9\s]/g, '')
                .replace(/\s+/g, '-')
                .substring(0, 20);
            document.getElementById('sku').value = sku;
        });
    </script>
</body>
</html>
