

<?php $__env->startSection('title', 'Gelişmiş XML İçe Aktarma'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">XML İçe Aktarma</h2>
                    <p class="text-muted mb-0">Kapsamlı seçeneklerle XML dosyası ile ürün ve kategori içe aktarın</p>
                </div>
                <div>
                    <a href="<?php echo e(route('vendor.xml-import.history')); ?>" class="btn btn-outline-primary">
                        <i class="bi bi-clock-history me-2"></i>Geçmiş
                    </a>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="step-number active" id="step1">1</div>
                                <div class="ms-3">
                                    <h6 class="mb-0">Dosya Seçimi</h6>
                                    <small class="text-muted">XML dosyasını seçin</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="step-number" id="step2">2</div>
                                <div class="ms-3">
                                    <h6 class="mb-0">Kategori Eşleştirme</h6>
                                    <small class="text-muted">Kategorileri eşleştirin</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="step-number" id="step3">3</div>
                                <div class="ms-3">
                                    <h6 class="mb-0">Ürün Karşılaştırma</h6>
                                    <small class="text-muted">Mevcut ürünleri kontrol edin</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="step-number" id="step4">4</div>
                                <div class="ms-3">
                                    <h6 class="mb-0">Import Ayarları</h6>
                                    <small class="text-muted">Son ayarları yapın</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 1: File Selection -->
            <div class="card mb-4" id="step1-content">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>1. XML Dosyası Seçimi
                    </h5>
                </div>
                <div class="card-body">
                    <form id="xmlUploadForm" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="xml_file" class="form-label">XML Dosyası <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="xml_file" name="xml_file" accept=".xml" required>
                                    <small class="form-text text-muted">Maksimum 50MB, sadece XML dosyaları</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="import_type" class="form-label">İçe Aktarma Türü <span class="text-danger">*</span></label>
                                    <select class="form-select" id="import_type" name="import_type" required>
                                        <option value="">Tür Seçin</option>
                                        <option value="products" selected>Sadece Ürünler</option>
                                        <option value="categories">Sadece Kategoriler</option>
                                        <option value="full">Tam İçe Aktarma (Ürün + Kategori)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="xml_source" class="form-label">XML Kaynağı</label>
                                    <select class="form-select" id="xml_source" name="xml_source">
                                        <option value="custom">Özel Format</option>
                                        <option value="trendyol">Trendyol</option>
                                        <option value="hepsiburada">Hepsiburada</option>
                                        <option value="n11">N11</option>
                                        <option value="gitti-gidiyor">GittiGidiyor</option>
                                        <option value="amazon">Amazon</option>
                                        <option value="ciceksepeti">Çiçeksepeti</option>
                                    </select>
                                    <small class="form-text text-muted">XML formatını belirtin (otomatik mapping için)</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="encoding" class="form-label">Karakter Kodlaması</label>
                                    <select class="form-select" id="encoding" name="encoding">
                                        <option value="UTF-8">UTF-8</option>
                                        <option value="ISO-8859-9">ISO-8859-9 (Türkçe)</option>
                                        <option value="Windows-1254">Windows-1254</option>
                                        <option value="auto">Otomatik Tespit</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="button" class="btn btn-primary" onclick="analyzeXML()">
                                <i class="bi bi-search me-2"></i>XML'i Analiz Et
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Step 2: Category Mapping -->
            <div class="card mb-4 d-none" id="step2-content">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-diagram-3 me-2"></i>2. Kategori Eşleştirme
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        XML'deki kategorileri sistem kategorilerinizle eşleştirin. Eşleştirilmeyen kategoriler otomatik oluşturulacaktır.
                    </div>
                    
                    <!-- Kategori Özeti -->
                    <div id="category-summary" class="alert alert-warning mb-4" style="display: none;">
                        <h6><i class="bi bi-list-ul me-2"></i>XML'de Bulunan Kategoriler:</h6>
                        <div id="category-list"></div>
                        <small class="text-muted">Bu kategoriler için eşleştirme yapmanız gerekiyor.</small>
                    </div>
                    
                    <!-- Onay Butonu -->
                    <div id="category-confirmation" class="text-center mb-4" style="display: none;">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="confirm-category-mapping">
                            <label class="form-check-label" for="confirm-category-mapping">
                                Kategori eşleştirmelerini onaylıyorum ve devam etmek istiyorum
                            </label>
                        </div>
                    </div>
                    
                    <div id="category-mapping-container">
                        <!-- Kategori eşleştirme tablosu buraya gelecek -->
                    </div>
                    
                    <div class="text-end mt-3">
                        <button type="button" class="btn btn-outline-secondary me-2" onclick="goToStep(1)">
                            <i class="bi bi-arrow-left me-2"></i>Geri
                        </button>
                        <button type="button" class="btn btn-primary" onclick="proceedFromCategoryMapping()" id="proceed-category-btn" disabled>
                            <i class="bi bi-arrow-right me-2"></i>İleri
                        </button>
                    </div>
                </div>
            </div>

            <!-- Step 3: Product Comparison -->
            <div class="card mb-4 d-none" id="step3-content">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-arrow-left-right me-2"></i>3. Ürün Karşılaştırma
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Aynı SKU'ya sahip ürünler bulundu. Bu ürünlerin nasıl işleneceğini belirleyin.
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="duplicate_action" id="update_existing" value="update" checked>
                                <label class="form-check-label" for="update_existing">
                                    <strong>Mevcut ürünleri güncelle</strong>
                                    <br><small class="text-muted">Aynı SKU'ya sahip ürünlerin bilgilerini güncelle</small>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="duplicate_action" id="skip_existing" value="skip">
                                <label class="form-check-label" for="skip_existing">
                                    <strong>Mevcut ürünleri atla</strong>
                                    <br><small class="text-muted">Aynı SKU'ya sahip ürünleri import etme</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="duplicate_action" id="create_new" value="create">
                                <label class="form-check-label" for="create_new">
                                    <strong>Yeni ürün olarak ekle</strong>
                                    <br><small class="text-muted">SKU'ya sonek ekleyerek yeni ürün oluştur</small>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="duplicate_action" id="manual_review" value="manual">
                                <label class="form-check-label" for="manual_review">
                                    <strong>Manuel inceleme</strong>
                                    <br><small class="text-muted">Her çakışma için ayrı ayrı karar ver</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div id="duplicate-products-container">
                        <!-- Çakışan ürünler tablosu buraya gelecek -->
                    </div>
                    
                    <div class="text-end mt-3">
                        <button type="button" class="btn btn-outline-secondary me-2" onclick="previousStep(2)">
                            <i class="bi bi-arrow-left me-2"></i>Geri
                        </button>
                        <button type="button" class="btn btn-primary" onclick="proceedFromProductComparison()">
                            <i class="bi bi-arrow-right me-2"></i>İleri
                        </button>
                    </div>
                </div>
            </div>

            <!-- Step 4: Import Settings -->
            <div class="card mb-4 d-none" id="step4-content">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-gear me-2"></i>4. Import Ayarları
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3">Ürün Ayarları</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="auto_activate" name="auto_activate" checked>
                                <label class="form-check-label" for="auto_activate">
                                    İçe aktarılan ürünleri otomatik aktif et
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="auto_featured" name="auto_featured">
                                <label class="form-check-label" for="auto_featured">
                                    Tüm ürünleri öne çıkan yap
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="update_images" name="update_images" checked>
                                <label class="form-check-label" for="update_images">
                                    Mevcut ürün resimlerini güncelle
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="update_prices" name="update_prices" checked>
                                <label class="form-check-label" for="update_prices">
                                    Fiyatları güncelle
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3">Kategori Ayarları</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="create_categories" name="create_categories" checked>
                                <label class="form-check-label" for="create_categories">
                                    Eksik kategorileri otomatik oluştur
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="update_category_descriptions" name="update_category_descriptions">
                                <label class="form-check-label" for="update_category_descriptions">
                                    Kategori açıklamalarını güncelle
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="create_category_hierarchy" name="create_category_hierarchy" checked>
                                <label class="form-check-label" for="create_category_hierarchy">
                                    Kategori hiyerarşisini koru
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h6 class="mb-3">Resim Ayarları</h6>
                            <div class="mb-3">
                                <label for="image_quality" class="form-label">Resim Kalitesi</label>
                                <select class="form-select" id="image_quality" name="image_quality">
                                    <option value="high">Yüksek (Orijinal)</option>
                                    <option value="medium" selected>Orta (Optimize)</option>
                                    <option value="low">Düşük (Hızlı)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="max_image_size" class="form-label">Maksimum Resim Boyutu (MB)</label>
                                <input type="number" class="form-control" id="max_image_size" name="max_image_size" value="5" min="1" max="20">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3">Fiyat Ayarları</h6>
                            <div class="mb-3">
                                <label for="price_markup" class="form-label">Fiyat Marjı (%)</label>
                                <input type="number" class="form-control" id="price_markup" name="price_markup" value="0" min="0" max="1000" step="0.01">
                                <small class="form-text text-muted">Tüm fiyatlara uygulanacak marj</small>
                            </div>
                            <div class="mb-3">
                                <label for="currency" class="form-label">Para Birimi</label>
                                <select class="form-select" id="currency" name="currency">
                                    <option value="TRY" selected>TRY (Türk Lirası)</option>
                                    <option value="USD">USD (Amerikan Doları)</option>
                                    <option value="EUR">EUR (Euro)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end mt-4">
                        <button type="button" class="btn btn-outline-secondary me-2" onclick="previousStep(3)">
                            <i class="bi bi-arrow-left me-2"></i>Geri
                        </button>
                        <button type="button" class="btn btn-success btn-lg" onclick="startImport()">
                            <i class="bi bi-play-circle me-2"></i>Import'u Başlat
                        </button>
                    </div>
                </div>
            </div>

            <!-- Import Progress -->
            <div class="card mb-4 d-none" id="import-progress">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-hourglass-split me-2"></i>Import İlerlemesi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="progress mb-3" style="height: 25px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             id="import-progress-bar" role="progressbar" style="width: 0%">
                            <span id="progress-text">0%</span>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-primary" id="total-items">0</h4>
                                <small class="text-muted">Toplam Öğe</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-success" id="processed-items">0</h4>
                                <small class="text-muted">İşlenen</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-info" id="successful-items">0</h4>
                                <small class="text-muted">Başarılı</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-danger" id="failed-items">0</h4>
                                <small class="text-muted">Başarısız</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <div id="import-log" class="bg-dark text-light p-3 rounded" style="height: 200px; overflow-y: auto;">
                            <!-- Import logları buraya gelecek -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 15px;
}

.step-number.active {
    background-color: #007bff;
    color: white;
}

.step-number.completed {
    background-color: #28a745;
    color: white;
}

.import-log-entry {
    padding: 2px 0;
    font-family: monospace;
    font-size: 12px;
}

.import-log-entry.success {
    color: #28a745;
}

.import-log-entry.error {
    color: #dc3545;
}

.import-log-entry.warning {
    color: #ffc107;
}

.import-log-entry.info {
    color: #17a2b8;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
let currentStep = 1;
let xmlData = null;
let categoryMappings = {};
let duplicateProducts = [];

// Alert function
function showAlert(message, type = 'info') {
    const alertClass = {
        'success': 'alert-success',
        'warning': 'alert-warning', 
        'error': 'alert-danger',
        'info': 'alert-info'
    }[type] || 'alert-info';
    
    const icon = {
        'success': 'bi-check-circle',
        'warning': 'bi-exclamation-triangle',
        'error': 'bi-x-circle',
        'info': 'bi-info-circle'
    }[type] || 'bi-info-circle';
    
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="bi ${icon} me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Remove existing alerts
    document.querySelectorAll('.alert').forEach(alert => alert.remove());
    
    // Add new alert at the top of the form
    const form = document.getElementById('xmlUploadForm');
    form.insertAdjacentHTML('afterbegin', alertHtml);
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}

// Step navigation
function nextStep(step) {
    document.getElementById(`step${currentStep}-content`).classList.add('d-none');
    document.getElementById(`step${currentStep}`).classList.remove('active');
    document.getElementById(`step${currentStep}`).classList.add('completed');
    
    currentStep = step;
    document.getElementById(`step${step}-content`).classList.remove('d-none');
    document.getElementById(`step${step}`).classList.add('active');
}

function previousStep(step) {
    document.getElementById(`step${currentStep}-content`).classList.add('d-none');
    document.getElementById(`step${currentStep}`).classList.remove('active');
    
    currentStep = step;
    document.getElementById(`step${step}-content`).classList.remove('d-none');
    document.getElementById(`step${step}`).classList.add('active');
}

function goToStep(step) {
    // Hide all steps
    document.querySelectorAll('.step-content').forEach(content => {
        content.classList.add('d-none');
    });
    
    // Remove active class from all step indicators
    document.querySelectorAll('.step-indicator').forEach(indicator => {
        indicator.classList.remove('active');
    });
    
    // Show target step
    document.getElementById(`step${step}-content`).classList.remove('d-none');
    document.getElementById(`step${step}`).classList.add('active');
    
    currentStep = step;
}

        function proceedFromCategoryMapping() {
            // Check if confirmation is checked
            const isConfirmed = document.getElementById('confirm-category-mapping').checked;
            
            if (!isConfirmed) {
                showAlert('Lütfen kategori eşleştirmelerini onaylayın!', 'warning');
                return;
            }
            
            // Check if category mappings are set
            const categoryMappings = getCategoryMappings();
            const hasMappings = Object.keys(categoryMappings).length > 0;
            
            if (!hasMappings) {
                showAlert('Lütfen en az bir kategori eşleştirmesi yapın!', 'warning');
                return;
            }
            
            // Check if products exist and setup product comparison
            if (xmlData && xmlData.products && Array.isArray(xmlData.products) && xmlData.products.length > 0) {
                checkDuplicateProducts(xmlData.products);
                nextStep(3); // Go to product comparison
            } else {
                nextStep(4); // Go directly to import settings
            }
        }

function proceedFromProductComparison() {
    nextStep(4); // Go to import settings
}

// XML Analysis
function analyzeXML() {
    const formData = new FormData(document.getElementById('xmlUploadForm'));
    
    // Validate required fields
    const importType = document.getElementById('import_type').value;
    if (!importType) {
        showAlert('Lütfen İçe Aktarma Türü seçin!', 'warning');
        document.getElementById('import_type').focus();
        return;
    }
    
    const xmlFile = document.getElementById('xml_file').files[0];
    if (!xmlFile) {
        showAlert('Lütfen XML dosyası seçin!', 'warning');
        document.getElementById('xml_file').focus();
        return;
    }
    
    // Check file size (50MB limit)
    if (xmlFile.size > 50 * 1024 * 1024) {
        showAlert('Dosya boyutu 50MB\'dan büyük olamaz!', 'error');
        return;
    }
    
    // Check file type
    if (!xmlFile.name.toLowerCase().endsWith('.xml')) {
        showAlert('Lütfen sadece XML dosyası seçin!', 'error');
        return;
    }
    
    // Show loading
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="spinner-border spinner-border-sm me-2"></i>Analiz ediliyor...';
    btn.disabled = true;
    
    fetch('<?php echo e(route("vendor.xml-import.analyze")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            xmlData = data.data;
            
            // Check if data exists and has required properties
            if (!data.data) {
                showAlert('XML analizi başarısız: Veri bulunamadı', 'error');
                return;
            }
            
            // Extract categories from products if no separate categories exist
            let categories = [];
            if (data.data.categories && Array.isArray(data.data.categories) && data.data.categories.length > 0) {
                categories = data.data.categories;
            } else if (data.data.products && Array.isArray(data.data.products) && data.data.products.length > 0) {
                // Extract unique categories from products
                const categoryMap = new Map();
                data.data.products.forEach(product => {
                    if (product.category_id && product.category_id !== 'null' && product.category_id !== '') {
                        categoryMap.set(product.category_id, {
                            id: product.category_id,
                            name: product.category_id, // Use category_id as name for now
                            parent: null
                        });
                    }
                });
                categories = Array.from(categoryMap.values());
            }
            
            setupCategoryMapping(categories);
            
            // Always go to category mapping step (step 2)
            nextStep(2);
        } else {
            console.error('Analysis Error:', data);
            let errorMsg = data.message;
            if (data.details) {
                errorMsg += '\n\nDetaylar:\n';
                errorMsg += 'Dosya: ' + data.details.file + '\n';
                errorMsg += 'Hata Türü: ' + data.details.error_type + '\n';
                errorMsg += 'Satır: ' + data.details.line;
            }
            showAlert(errorMsg, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('XML analizi sırasında hata oluştu: ' + error.message, 'error');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// Category Mapping Setup
function setupCategoryMapping(categories) {
    const container = document.getElementById('category-mapping-container');
    const categorySummary = document.getElementById('category-summary');
    const categoryList = document.getElementById('category-list');
    const categoryConfirmation = document.getElementById('category-confirmation');
    const proceedBtn = document.getElementById('proceed-category-btn');
    
    // Check if categories is valid array
    if (!categories || !Array.isArray(categories)) {
        container.innerHTML = '<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>XML\'de kategori bulunamadı.</div>';
        return;
    }
    
    if (categories.length === 0) {
        container.innerHTML = '<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>XML\'de kategori bulunamadı.</div>';
        return;
    }
    
    // Show category summary
    const uniqueCategories = [...new Set(categories.map(cat => cat.name || 'İsimsiz Kategori'))];
    let categoryListHtml = '<div class="row">';
    uniqueCategories.forEach((catName, index) => {
        const count = categories.filter(cat => (cat.name || 'İsimsiz Kategori') === catName).length;
        categoryListHtml += `
            <div class="col-md-4 mb-2">
                <span class="badge bg-primary me-2">${catName}</span>
                <small class="text-muted">(${count} ürün)</small>
            </div>
        `;
    });
    categoryListHtml += '</div>';
    
    categoryList.innerHTML = categoryListHtml;
    categorySummary.style.display = 'block';
    categoryConfirmation.style.display = 'block';
    
    // If no categories found, show a message
    if (uniqueCategories.length === 0) {
        categoryList.innerHTML = '<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>XML\'de kategori bilgisi bulunamadı. Tüm ürünler varsayılan kategoriye eklenecek.</div>';
    }
    
    // Setup confirmation checkbox listener
    document.getElementById('confirm-category-mapping').addEventListener('change', function() {
        proceedBtn.disabled = !this.checked;
    });
    
    let html = '<div class="table-responsive"><table class="table table-striped">';
    html += '<thead><tr><th>XML Kategorisi</th><th>Eşleştir</th><th>Eylem</th></tr></thead><tbody>';
    
    categories.forEach(category => {
        html += `
            <tr>
                <td>
                    <strong>${category.name || 'İsimsiz Kategori'}</strong>
                    ${category.parent ? `<br><small class="text-muted">Üst Kategori: ${category.parent}</small>` : ''}
                </td>
                <td>
                    <select class="form-select category-mapping" data-category-id="${category.id || ''}">
                        <option value="">Kategori Seçin</option>
                        <option value="create">Yeni Kategori Oluştur</option>
                        <!-- Mevcut kategoriler buraya gelecek -->
                    </select>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="previewCategory('${category.id || ''}')">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    container.innerHTML = html;
    
    // Load existing categories
    loadExistingCategories();
}

// Load existing categories for mapping
function loadExistingCategories() {
    fetch('<?php echo e(route("vendor.xml-import.categories")); ?>', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const selects = document.querySelectorAll('.category-mapping');
            selects.forEach(select => {
                data.categories.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.id;
                    option.textContent = category.name;
                    select.appendChild(option);
                });
                
                // Auto-select first category as default
                if (data.categories.length > 0) {
                    select.value = data.categories[0].id;
                }
            });
        }
    });
}

// Check for duplicate products
function checkDuplicateProducts(products) {
    // Check if products is valid array
    if (!products || !Array.isArray(products)) {
        console.log('No products to check for duplicates');
        return;
    }
    
    const skus = products.map(p => p.sku).filter(sku => sku);
    
    if (skus.length === 0) {
        console.log('No valid SKUs found in products');
        return;
    }
    
    fetch('<?php echo e(route("vendor.xml-import.check-duplicates")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ skus: skus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            duplicateProducts = data.duplicates || [];
            if (duplicateProducts.length > 0) {
                setupDuplicateProductsTable();
            } else {
                console.log('No duplicate products found');
            }
        }
    })
    .catch(error => {
        console.error('Error checking duplicates:', error);
    });
}

// Setup duplicate products table
function setupDuplicateProductsTable() {
    const container = document.getElementById('duplicate-products-container');
    
    // Check if duplicateProducts is valid array
    if (!duplicateProducts || !Array.isArray(duplicateProducts) || duplicateProducts.length === 0) {
        container.innerHTML = '<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Çakışan ürün bulunamadı.</div>';
        return;
    }
    
    let html = '<div class="table-responsive"><table class="table table-striped">';
    html += '<thead><tr><th>SKU</th><th>XML Ürünü</th><th>Mevcut Ürün</th><th>Eylem</th></tr></thead><tbody>';
    
    duplicateProducts.forEach(duplicate => {
        html += `
            <tr>
                <td><code>${duplicate.sku || 'N/A'}</code></td>
                <td>
                    <strong>${duplicate.xml_product?.name || 'İsimsiz Ürün'}</strong><br>
                    <small class="text-muted">${duplicate.xml_product?.price || 0} ₺</small>
                </td>
                <td>
                    <strong>${duplicate.existing_product?.name || 'İsimsiz Ürün'}</strong><br>
                    <small class="text-muted">${duplicate.existing_product?.price || 0} ₺</small>
                </td>
                <td>
                    <select class="form-select duplicate-action" data-sku="${duplicate.sku || ''}">
                        <option value="update">Güncelle</option>
                        <option value="skip">Atla</option>
                        <option value="create">Yeni Oluştur</option>
                    </select>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    container.innerHTML = html;
}

// Start import process
function startImport() {
    const formData = new FormData(document.getElementById('xmlUploadForm'));
    
    // Add all settings
    const settings = {
        category_mappings: getCategoryMappings(),
        duplicate_actions: getDuplicateActions(),
        product_settings: getProductSettings(),
        category_settings: getCategorySettings(),
        image_settings: getImageSettings(),
        price_settings: getPriceSettings()
    };
    
    formData.append('settings', JSON.stringify(settings));
    
    // Show progress
    document.getElementById('step4-content').classList.add('d-none');
    document.getElementById('import-progress').classList.remove('d-none');
    
    // Start import
    fetch('<?php echo e(route("vendor.xml-import.upload")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            startProgressTracking(data.import_id);
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Import başlatılırken hata oluştu');
    });
}

// Helper functions
function getCategoryMappings() {
    const mappings = {};
    document.querySelectorAll('.category-mapping').forEach(select => {
        const categoryId = select.dataset.categoryId;
        const action = select.value;
        mappings[categoryId] = action;
    });
    return mappings;
}

function getDuplicateActions() {
    const actions = {};
    document.querySelectorAll('.duplicate-action').forEach(select => {
        const sku = select.dataset.sku;
        const action = select.value;
        actions[sku] = action;
    });
    return actions;
}

function getProductSettings() {
    return {
        auto_activate: document.getElementById('auto_activate').checked,
        auto_featured: document.getElementById('auto_featured').checked,
        update_images: document.getElementById('update_images').checked,
        update_prices: document.getElementById('update_prices').checked
    };
}

function getCategorySettings() {
    return {
        create_categories: document.getElementById('create_categories').checked,
        update_category_descriptions: document.getElementById('update_category_descriptions').checked,
        create_category_hierarchy: document.getElementById('create_category_hierarchy').checked
    };
}

function getImageSettings() {
    return {
        quality: document.getElementById('image_quality').value,
        max_size: document.getElementById('max_image_size').value
    };
}

function getPriceSettings() {
    return {
        markup: document.getElementById('price_markup').value,
        currency: document.getElementById('currency').value
    };
}

// Progress tracking
function startProgressTracking(importId) {
    const interval = setInterval(() => {
        fetch(`<?php echo e(url('satici/xml-import/progress')); ?>/${importId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateProgress(data.progress);
                addLogEntry(data.log_entry);
                
                if (data.progress.status === 'completed' || data.progress.status === 'failed') {
                    clearInterval(interval);
                    if (data.progress.status === 'completed') {
                        showCompletionMessage(data.progress);
                    }
                }
            }
        })
        .catch(error => {
            console.error('Progress tracking error:', error);
        });
    }, 2000);
}

function updateProgress(progress) {
    const percentage = Math.round((progress.processed_items / progress.total_items) * 100);
    document.getElementById('import-progress-bar').style.width = percentage + '%';
    document.getElementById('progress-text').textContent = percentage + '%';
    
    document.getElementById('total-items').textContent = progress.total_items;
    document.getElementById('processed-items').textContent = progress.processed_items;
    document.getElementById('successful-items').textContent = progress.successful_items;
    document.getElementById('failed-items').textContent = progress.failed_items;
}

function addLogEntry(entry) {
    if (!entry) return;
    
    const logContainer = document.getElementById('import-log');
    const logEntry = document.createElement('div');
    logEntry.className = `import-log-entry ${entry.type}`;
    logEntry.textContent = `[${entry.time}] ${entry.message}`;
    
    logContainer.appendChild(logEntry);
    logContainer.scrollTop = logContainer.scrollHeight;
}

function showCompletionMessage(progress) {
    const message = `
        <div class="alert alert-success">
            <h5><i class="bi bi-check-circle me-2"></i>Import Tamamlandı!</h5>
            <p>Toplam ${progress.total_items} öğe işlendi. ${progress.successful_items} başarılı, ${progress.failed_items} başarısız.</p>
            <a href="<?php echo e(route('vendor.xml-import.history')); ?>" class="btn btn-primary">Geçmişe Git</a>
        </div>
    `;
    
    document.getElementById('import-progress').innerHTML = message;
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/xml-import/advanced.blade.php ENDPATH**/ ?>