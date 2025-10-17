<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toplu Ürün Ekleme - <?= $_SESSION['vendor_store_name'] ?></title>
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
        
        .upload-area {
            border: 2px dashed #e9ecef;
            border-radius: 15px;
            padding: 3rem 2rem;
            text-align: center;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .upload-area:hover {
            border-color: var(--vendor-primary);
            background: var(--vendor-light);
        }
        
        .upload-area.dragover {
            border-color: var(--vendor-primary);
            background: var(--vendor-light);
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        
        .step {
            display: flex;
            align-items: center;
            margin: 0 1rem;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 0.5rem;
        }
        
        .step.active .step-number {
            background: var(--vendor-primary);
            color: white;
        }
        
        .step.completed .step-number {
            background: var(--vendor-primary);
            color: white;
        }
        
        .step.completed .step-number::before {
            content: "✓";
        }
        
        .template-download {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            padding: 1.5rem;
            border: 1px solid #dee2e6;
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
                        <h1 class="page-title">Toplu Ürün Ekleme</h1>
                        <p class="page-subtitle">CSV dosyası ile birden fazla ürünü aynı anda ekleyin.</p>
                        <div class="d-flex gap-2 mt-3">
                            <a href="/vendor/products" class="btn-outline-vendor">
                                <i class="bi bi-arrow-left me-2"></i>Ürünlere Dön
                            </a>
                        </div>
                    </div>

                    <!-- Step Indicator -->
                    <div class="step-indicator">
                        <div class="step active">
                            <div class="step-number">1</div>
                            <span>Dosya Seç</span>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <span>Önizleme</span>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <span>İçe Aktar</span>
                        </div>
                    </div>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            <?php if ($_GET['error'] === 'file_upload'): ?>
                                <i class="bi bi-exclamation-triangle me-2"></i>Dosya yükleme hatası. Lütfen tekrar deneyin.
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Template Download -->
                    <div class="form-section">
                        <h5 class="mb-4"><i class="bi bi-download me-2"></i>CSV Şablonu</h5>
                        <div class="template-download">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h6>Ürün İçe Aktarma Şablonu</h6>
                                    <p class="text-muted mb-0">Doğru format için örnek CSV dosyasını indirin ve kendi ürün bilgilerinizle doldurun.</p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <a href="#" class="btn-vendor" onclick="downloadTemplate()">
                                        <i class="bi bi-download me-2"></i>Şablonu İndir
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Form -->
                    <form method="POST" action="/vendor/products/import" enctype="multipart/form-data" id="importForm">
                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-upload me-2"></i>CSV Dosyası Yükle</h5>
                            
                            <div class="upload-area" id="uploadArea">
                                <i class="bi bi-cloud-upload" style="font-size: 3rem; color: #6c757d; margin-bottom: 1rem;"></i>
                                <h5>CSV Dosyanızı Buraya Sürükleyin</h5>
                                <p class="text-muted mb-3">veya dosya seçmek için tıklayın</p>
                                <input type="file" class="form-control-file d-none" id="csvFile" name="csv_file" accept=".csv" required>
                                <button type="button" class="btn-outline-vendor" onclick="document.getElementById('csvFile').click()">
                                    <i class="bi bi-folder2-open me-2"></i>Dosya Seç
                                </button>
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Maksimum dosya boyutu: 10MB | Desteklenen format: CSV
                                    </small>
                                </div>
                            </div>
                            
                            <div id="fileInfo" class="mt-3" style="display: none;">
                                <div class="alert alert-success">
                                    <i class="bi bi-check-circle me-2"></i>
                                    <strong>Dosya seçildi:</strong> <span id="fileName"></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-gear me-2"></i>İçe Aktarma Ayarları</h5>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="delimiter" class="form-label">Ayırıcı Karakter</label>
                                        <select class="form-select" id="delimiter" name="delimiter">
                                            <option value="," selected>Virgül (,)</option>
                                            <option value=";">Noktalı Virgül (;)</option>
                                            <option value="\t">Tab</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="encoding" class="form-label">Kodlama</label>
                                        <select class="form-select" id="encoding" name="encoding">
                                            <option value="UTF-8" selected>UTF-8</option>
                                            <option value="ISO-8859-1">ISO-8859-1</option>
                                            <option value="Windows-1254">Windows-1254 (Türkçe)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="skipFirstRow" name="skip_first_row" checked>
                                    <label class="form-check-label" for="skipFirstRow">
                                        İlk satırı başlık olarak atla
                                    </label>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="updateExisting" name="update_existing">
                                    <label class="form-check-label" for="updateExisting">
                                        Mevcut ürünleri güncelle (SKU'ya göre)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="/vendor/products" class="btn-outline-vendor">
                                <i class="bi bi-x-circle me-2"></i>İptal
                            </a>
                            <button type="submit" class="btn-vendor" id="importBtn" disabled>
                                <i class="bi bi-upload me-2"></i>İçe Aktar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const uploadArea = document.getElementById('uploadArea');
        const csvFile = document.getElementById('csvFile');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const importBtn = document.getElementById('importBtn');
        
        // Drag & Drop functionality
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                csvFile.files = files;
                handleFileSelect();
            }
        });
        
        // File selection
        csvFile.addEventListener('change', handleFileSelect);
        
        function handleFileSelect() {
            const file = csvFile.files[0];
            if (file) {
                if (file.type !== 'text/csv' && !file.name.endsWith('.csv')) {
                    alert('Lütfen sadece CSV dosyası seçin.');
                    csvFile.value = '';
                    return;
                }
                
                if (file.size > 10 * 1024 * 1024) { // 10MB
                    alert('Dosya boyutu 10MB\'dan büyük olamaz.');
                    csvFile.value = '';
                    return;
                }
                
                fileName.textContent = file.name;
                fileInfo.style.display = 'block';
                importBtn.disabled = false;
            }
        }
        
        // Template download
        function downloadTemplate() {
            const csvContent = "Ürün Adı,SKU,Açıklama,Kategori,Marka,Fiyat,Maliyet,Stok,Ağırlık,Boyutlar,SEO Başlığı,SEO Açıklaması,Etiketler\n" +
                "Samsung Galaxy S24 Ultra,SAMSUNG-S24U,Samsung'un en gelişmiş telefonu,Elektronik,Samsung,45999,35000,15,0.232,16.2x7.9x0.8,Samsung Galaxy S24 Ultra - En İyi Android Telefon,AI özellikleri ve profesyonel kamera sistemi,samsung galaxy s24 ultra android telefon\n" +
                "Apple iPhone 15 Pro Max,APPLE-IP15PM,Apple'ın en güçlü iPhone'u,Elektronik,Apple,65999,50000,8,0.221,15.9x7.7x0.8,Apple iPhone 15 Pro Max - Premium iPhone,En gelişmiş iPhone deneyimi,apple iphone 15 pro max ios telefon";
            
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'urun_sablonu.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        // Form validation
        document.getElementById('importForm').addEventListener('submit', function(e) {
            if (!csvFile.files[0]) {
                e.preventDefault();
                alert('Lütfen bir CSV dosyası seçin.');
                return false;
            }
        });
    </script>
</body>
</html>
