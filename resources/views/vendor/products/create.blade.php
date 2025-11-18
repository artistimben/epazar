@extends('vendor.layout')

@section('title', 'Yeni Ürün Ekle')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-plus-circle me-2"></i>Yeni Ürün Ekle
    </h2>
    <a href="{{ route('vendor.products') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Geri Dön
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('vendor.products.store') }}" enctype="multipart/form-data">
            @csrf
            
            <!-- Basic Information -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Temel Bilgiler</h5>
                </div>
                <div class="col-md-6">
                    <label for="name" class="form-label">Ürün Adı <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <div class="category-search-wrapper">
                        <input type="text" 
                               class="form-control category-search-input" 
                               id="category_search" 
                               placeholder="🔍 Kategori adı yazın... (örn: modem, bebek bisiklet)"
                               autocomplete="off">
                        <select class="form-select @error('category_id') is-invalid @enderror" 
                                id="category_id" 
                                name="category_id" 
                                required 
                                size="8"
                                style="margin-top: 5px;">
                            <option value="">-- Yukarıdaki kutudan arama yapın --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        data-search="{{ strtolower($category->full_path) }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->full_path }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">
                            <i class="bi bi-info-circle"></i> Yukarıdaki kutuya yazarak kategorileri filtreleyebilirsiniz
                        </small>
                    </div>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="sku" class="form-label">SKU</label>
                    <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                           id="sku" name="sku" value="{{ old('sku') }}">
                    @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="barcode" class="form-label">Barkod <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('barcode') is-invalid @enderror" 
                           id="barcode" name="barcode" value="{{ old('barcode') }}" 
                           placeholder="Örn: 8690123456789" required
                           pattern="^[0-9]{8}$|^[0-9]{12,13}$|^[0-9]{14}$"
                           maxlength="14">
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> EAN-8 (8 haneli), EAN-13/UPC-A (12-13 haneli) veya ITF-14 (14 haneli)
                    </small>
                    @error('barcode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="short_description" class="form-label">Kısa Açıklama <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('short_description') is-invalid @enderror" 
                              id="short_description" name="short_description" rows="3" required>{{ old('short_description') }}</textarea>
                    @error('short_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="long_description" class="form-label">Detaylı Açıklama <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('long_description') is-invalid @enderror" 
                              id="long_description" name="long_description" rows="3" required>{{ old('long_description') }}</textarea>
                    @error('long_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Category Attributes -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Kategori Özellikleri</h5>
                    @if($errors->has('category_attributes'))
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first('category_attributes') }}
                        </div>
                    @endif
                    <div id="category-attributes-container">
                        <p class="text-muted">Önce bir kategori seçin, kategori özellikleri burada görünecektir.</p>
                    </div>
                </div>
            </div>

            <!-- Pricing -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Fiyat Bilgileri</h5>
                </div>
                <div class="col-md-3">
                    <label for="currency" class="form-label">Para Birimi <span class="text-danger">*</span></label>
                    <select class="form-select @error('currency') is-invalid @enderror" 
                            id="currency" name="currency" required>
                        <option value="TRY" {{ old('currency', 'TRY') == 'TRY' ? 'selected' : '' }}>₺ Türk Lirası</option>
                        <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>$ Amerikan Doları</option>
                        <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>€ Euro</option>
                    </select>
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Kurlar TCMB'den otomatik güncellenir
                    </small>
                    @error('currency')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Satış Fiyatı <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                           id="price" name="price" value="{{ old('price') }}" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="compare_price" class="form-label">Karşılaştırma Fiyatı</label>
                    <input type="number" step="0.01" class="form-control @error('compare_price') is-invalid @enderror" 
                           id="compare_price" name="compare_price" value="{{ old('compare_price') }}">
                    @error('compare_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="cost_price" class="form-label">Maliyet Fiyatı</label>
                    <input type="number" step="0.01" class="form-control @error('cost_price') is-invalid @enderror" 
                           id="cost_price" name="cost_price" value="{{ old('cost_price') }}">
                    @error('cost_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Inventory -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Stok Bilgileri</h5>
                </div>
                <div class="col-md-4">
                    <label for="stock_quantity" class="form-label">Stok Miktarı</label>
                    <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" 
                           id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', 0) }}">
                    @error('stock_quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="min_stock_level" class="form-label">Minimum Stok Seviyesi</label>
                    <input type="number" class="form-control @error('min_stock_level') is-invalid @enderror" 
                           id="min_stock_level" name="min_stock_level" value="{{ old('min_stock_level', 0) }}">
                    @error('min_stock_level')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="weight" class="form-label">Ağırlık (kg)</label>
                    <input type="number" step="0.01" class="form-control @error('weight') is-invalid @enderror" 
                           id="weight" name="weight" value="{{ old('weight') }}">
                    @error('weight')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Kargo Bilgileri</h5>
                </div>
                <div class="col-md-4">
                    <label for="carrier_id" class="form-label">Kargo Şirketi</label>
                    <select class="form-select @error('carrier_id') is-invalid @enderror" 
                            id="carrier_id" name="carrier_id">
                        <option value="">Kargo Şirketi Seçin</option>
                        @foreach($carriers as $carrier)
                            <option value="{{ $carrier->id }}" {{ old('carrier_id') == $carrier->id ? 'selected' : '' }}>
                                {{ $carrier->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('carrier_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="shipping_weight" class="form-label">Kargo Ağırlığı (kg)</label>
                    <input type="number" step="0.01" min="0" class="form-control @error('shipping_weight') is-invalid @enderror" 
                           id="shipping_weight" name="shipping_weight" value="{{ old('shipping_weight') }}">
                    @error('shipping_weight')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="shipping_desi" class="form-label">Kargo Desi</label>
                    <input type="number" step="0.01" min="0" class="form-control @error('shipping_desi') is-invalid @enderror" 
                           id="shipping_desi" name="shipping_desi" value="{{ old('shipping_desi') }}">
                    @error('shipping_desi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12 mt-3">
                    <label for="shipping_cost" class="form-label">Kargo Ücreti (₺)</label>
                    <input type="number" step="0.01" min="0" class="form-control @error('shipping_cost') is-invalid @enderror" 
                           id="shipping_cost" name="shipping_cost" value="{{ old('shipping_cost') }}">
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Kargo şirketi seçildiğinde otomatik hesaplanabilir veya manuel girilebilir.
                    </small>
                    @error('shipping_cost')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Images -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Ürün Resimleri</h5>
                </div>
                <div class="col-12">
                    <label for="images" class="form-label">Ürün Resimleri</label>
                    <input type="file" class="form-control @error('images') is-invalid @enderror" 
                           id="images" name="images[]" accept="image/*" multiple>
                    <small class="form-text text-muted">Birden fazla resim seçebilirsiniz. İlk resim ana resim olarak kullanılacaktır.</small>
                    @error('images')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Durum Ayarları</h5>
                </div>
                <div class="col-md-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                               value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Ürün Aktif
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Not: "Öne Çıkan Ürün" ayarı sadece yönetici tarafından yapılabilir.
                    </small>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>Ürünü Kaydet
                </button>
                <a href="{{ route('vendor.products') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>İptal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Kategori arama fonksiyonu
    const searchInput = document.getElementById('category_search');
    const categorySelect = document.getElementById('category_id');
    const allOptions = Array.from(categorySelect.options);
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        
        // Tüm seçenekleri temizle
        categorySelect.innerHTML = '';
        
        if (searchTerm === '') {
            // Arama boşsa ilk mesajı göster
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = '-- Yukarıdaki kutudan arama yapın --';
            categorySelect.appendChild(defaultOption);
            return;
        }
        
        // Arama terimine uyan kategorileri bul
        let foundCount = 0;
        allOptions.forEach(function(option) {
            if (option.value === '') return; // İlk boş option'ı atla
            
            const searchData = option.getAttribute('data-search') || '';
            const searchWords = searchTerm.split(' ');
            
            // Tüm kelimelerin kategoride olup olmadığını kontrol et
            const allWordsFound = searchWords.every(word => 
                searchData.includes(word.toLowerCase())
            );
            
            if (allWordsFound) {
                const newOption = option.cloneNode(true);
                categorySelect.appendChild(newOption);
                foundCount++;
            }
        });
        
        // Hiç sonuç bulunamadıysa
        if (foundCount === 0) {
            const noResultOption = document.createElement('option');
            noResultOption.value = '';
            noResultOption.textContent = '❌ Sonuç bulunamadı. Farklı kelimeler deneyin.';
            noResultOption.style.color = '#dc3545';
            categorySelect.appendChild(noResultOption);
        } else {
            // Sonuç sayısını göster
            const infoOption = document.createElement('option');
            infoOption.value = '';
            infoOption.textContent = `✅ ${foundCount} kategori bulundu - Aşağıdan seçin`;
            infoOption.style.fontWeight = 'bold';
            infoOption.style.color = '#28a745';
            infoOption.disabled = true;
            categorySelect.insertBefore(infoOption, categorySelect.firstChild);
        }
    });
    
    // Kategori seçildiğinde arama kutusunu güncelle ve özellikleri yükle
    categorySelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption && selectedOption.value) {
            // Seçilen kategoriyi arama kutusuna yaz
            const parts = selectedOption.textContent.split(' > ');
            searchInput.value = parts[parts.length - 1]; // Son kısmı göster
            searchInput.style.borderColor = '#28a745';
            searchInput.style.backgroundColor = '#f0f9ff';
            
            // Kategori özelliklerini yükle
            loadCategoryAttributes(selectedOption.value);
        } else {
            attributesContainer.innerHTML = '<p class="text-muted">Önce bir kategori seçin, kategori özellikleri burada görünecektir.</p>';
        }
    });

    // Kategori özelliklerini yükle
    function loadCategoryAttributes(categoryId) {
        if (!categoryId) {
            attributesContainer.innerHTML = '<p class="text-muted">Önce bir kategori seçin, kategori özellikleri burada görünecektir.</p>';
            return;
        }

        // Loading göster
        attributesContainer.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Yükleniyor...</span></div><p class="mt-2">Kategori özellikleri yükleniyor...</p></div>';

        // AJAX isteği gönder
        fetch(`/satici/category-attributes?category_id=${categoryId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.attributes.length > 0) {
                let html = '<div class="row">';
                
                data.attributes.forEach(function(attribute, index) {
                    const colClass = data.attributes.length > 4 ? 'col-md-6' : 'col-md-4';
                    
                    html += `<div class="${colClass} mb-3">`;
                    html += `<label for="attribute_${attribute.id}" class="form-label">`;
                    html += attribute.name;
                    if (attribute.is_required) {
                        html += ' <span class="text-danger">*</span>';
                    }
                    html += '</label>';

                    const requiredAttr = attribute.is_required ? 'required' : '';
                    const requiredClass = attribute.is_required ? 'is-required' : '';

                    switch (attribute.type) {
                        case 'text':
                            html += `<input type="text" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                            break;
                        
                        case 'number':
                            html += `<input type="number" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                            if (attribute.unit) {
                                html += `<small class="form-text text-muted">Birim: ${attribute.unit}</small>`;
                            }
                            break;
                        
                        case 'select':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Seçiniz...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'multiselect':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}][]" multiple ${requiredAttr}>`;
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            html += '<small class="form-text text-muted">Birden fazla seçim yapabilirsiniz (Ctrl/Cmd tuşu ile)</small>';
                            break;
                        
                        case 'color':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Renk Seçin...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}" style="background-color: ${getColorValue(option)}; color: ${getTextColor(option)}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'size':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Beden Seçin...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'boolean':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Seçiniz...</option>';
                            html += '<option value="1">Evet</option>';
                            html += '<option value="0">Hayır</option>';
                            html += '</select>';
                            break;
                        
                        default:
                            html += `<input type="text" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                    }

                    if (attribute.unit && attribute.type !== 'number') {
                        html += `<small class="form-text text-muted">Birim: ${attribute.unit}</small>`;
                    }

                    html += '</div>';
                });
                
                html += '</div>';
                attributesContainer.innerHTML = html;
            } else {
                attributesContainer.innerHTML = '<p class="text-muted">Bu kategori için özellik bulunmuyor.</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            attributesContainer.innerHTML = '<div class="alert alert-danger">Kategori özellikleri yüklenirken bir hata oluştu.</div>';
        });
    }

    // Renk değerlerini döndüren fonksiyon
    function getColorValue(colorName) {
        const colorMap = {
            'Siyah': '#000000',
            'Beyaz': '#FFFFFF',
            'Kahverengi': '#8B4513',
            'Gri': '#808080',
            'Mavi': '#0000FF',
            'Kırmızı': '#FF0000',
            'Yeşil': '#008000',
            'Sarı': '#FFFF00',
            'Pembe': '#FFC0CB',
            'Mor': '#800080',
            'Turuncu': '#FFA500',
            'Lacivert': '#000080',
            'Bej': '#F5F5DC',
            'Krem': '#FFF8DC',
            'Füme': '#696969',
            'Bordo': '#800020',
            'Haki': '#556B2F',
            'Turkuaz': '#40E0D0',
            'Altın': '#FFD700',
            'Gümüş': '#C0C0C0',
            'Bronz': '#CD7F32'
        };
        return colorMap[colorName] || '#FFFFFF';
    }

    // Metin rengini belirleyen fonksiyon
    function getTextColor(colorName) {
        const lightColors = ['Beyaz', 'Sarı', 'Krem', 'Bej', 'Turkuaz', 'Altın', 'Gümüş'];
        return lightColors.includes(colorName) ? '#000000' : '#FFFFFF';
    }

    const attributesContainer = document.getElementById('category-attributes-container');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const barcodeInput = document.getElementById('barcode');

    // Barkod validasyonu
    barcodeInput.addEventListener('input', function(e) {
        // Sadece rakam girişine izin ver
        this.value = this.value.replace(/[^0-9]/g, '');
        
        const value = this.value;
        const length = value.length;
        
        // Geçerli uzunluklar: 8, 12, 13, 14
        if (length > 0 && length !== 8 && length !== 12 && length !== 13 && length !== 14) {
            if (length < 8 || length > 14) {
                this.setCustomValidity('Barkod 8, 12, 13 veya 14 haneli olmalıdır');
            }
        } else if (length === 8 || length === 12 || length === 13 || length === 14) {
            // Checksum kontrolü
            if (validateBarcode(value)) {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.setCustomValidity('Geçersiz barkod (kontrol hanesi hatalı)');
                this.classList.remove('is-valid');
            }
        } else {
            this.setCustomValidity('');
            this.classList.remove('is-valid', 'is-invalid');
        }
    });

    // Barkod doğrulama fonksiyonu (EAN/UPC checksum)
    function validateBarcode(barcode) {
        if (!barcode || barcode.length < 8) return false;
        
        const digits = barcode.split('').map(Number);
        const checkDigit = digits.pop();
        
        // EAN-13, UPC-A, EAN-8, ITF-14 için checksum hesaplama
        let sum = 0;
        digits.reverse().forEach((digit, index) => {
            sum += index % 2 === 0 ? digit * 3 : digit;
        });
        
        const calculatedCheck = (10 - (sum % 10)) % 10;
        return calculatedCheck === checkDigit;
    }

    // Select2 için change event listener
    $('.select2-category').on('change', function() {
        const categoryId = this.value;
        
        if (!categoryId) {
            attributesContainer.innerHTML = '<p class="text-muted">Önce bir kategori seçin, kategori özellikleri burada görünecektir.</p>';
            return;
        }

        // Loading göster
        attributesContainer.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Yükleniyor...</span></div><p class="mt-2">Kategori özellikleri yükleniyor...</p></div>';

        // AJAX isteği gönder
        fetch(`/satici/category-attributes?category_id=${categoryId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.attributes.length > 0) {
                let html = '<div class="row">';
                
                data.attributes.forEach(function(attribute, index) {
                    const colClass = data.attributes.length > 4 ? 'col-md-6' : 'col-md-4';
                    
                    html += `<div class="${colClass} mb-3">`;
                    html += `<label for="attribute_${attribute.id}" class="form-label">`;
                    html += attribute.name;
                    if (attribute.is_required) {
                        html += ' <span class="text-danger">*</span>';
                    }
                    html += '</label>';

                    const requiredAttr = attribute.is_required ? 'required' : '';
                    const requiredClass = attribute.is_required ? 'is-required' : '';

                    switch (attribute.type) {
                        case 'text':
                            html += `<input type="text" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                            break;
                        
                        case 'number':
                            html += `<input type="number" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                            if (attribute.unit) {
                                html += `<small class="form-text text-muted">Birim: ${attribute.unit}</small>`;
                            }
                            break;
                        
                        case 'select':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Seçiniz...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'multiselect':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}][]" multiple ${requiredAttr}>`;
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            html += '<small class="form-text text-muted">Birden fazla seçim yapabilirsiniz (Ctrl/Cmd tuşu ile)</small>';
                            break;
                        
                        case 'color':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Renk Seçin...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}" style="background-color: ${getColorValue(option)}; color: ${getTextColor(option)}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'size':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Beden Seçin...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'boolean':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Seçiniz...</option>';
                            html += '<option value="1">Evet</option>';
                            html += '<option value="0">Hayır</option>';
                            html += '</select>';
                            break;
                        
                        default:
                            html += `<input type="text" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                    }

                    if (attribute.unit) {
                        html += `<small class="form-text text-muted">Birim: ${attribute.unit}</small>`;
                    }

                    html += '</div>';
                });
                
                html += '</div>';
                attributesContainer.innerHTML = html;
            } else {
                attributesContainer.innerHTML = '<p class="text-muted">Bu kategori için özellik bulunmuyor.</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            attributesContainer.innerHTML = '<div class="alert alert-danger">Kategori özellikleri yüklenirken bir hata oluştu.</div>';
        });
    });

    // Renk değerlerini döndüren fonksiyon
    function getColorValue(colorName) {
        const colorMap = {
            'Siyah': '#000000',
            'Beyaz': '#FFFFFF',
            'Kahverengi': '#8B4513',
            'Gri': '#808080',
            'Mavi': '#0000FF',
            'Kırmızı': '#FF0000',
            'Yeşil': '#008000',
            'Sarı': '#FFFF00',
            'Pembe': '#FFC0CB',
            'Mor': '#800080',
            'Turuncu': '#FFA500',
            'Lacivert': '#000080',
            'Bej': '#F5F5DC',
            'Krem': '#FFF8DC',
            'Füme': '#696969',
            'Bordo': '#800020',
            'Haki': '#556B2F',
            'Turkuaz': '#40E0D0',
            'Altın': '#FFD700',
            'Gümüş': '#C0C0C0',
            'Bronz': '#CD7F32'
        };
        return colorMap[colorName] || '#FFFFFF';
    }

    // Metin rengini belirleyen fonksiyon
    function getTextColor(colorName) {
        const lightColors = ['Beyaz', 'Sarı', 'Krem', 'Bej', 'Turkuaz', 'Altın', 'Gümüş'];
        return lightColors.includes(colorName) ? '#000000' : '#FFFFFF';
    }
    
    // Form submission validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let hasErrors = false;
        let firstError = null;
        
        requiredFields.forEach(function(field) {
            if (!field.value || (field.multiple && field.selectedOptions.length === 0)) {
                field.classList.add('is-invalid');
                hasErrors = true;
                if (!firstError) firstError = field;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (hasErrors) {
            e.preventDefault();
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
            alert('Lütfen tüm zorunlu alanları doldurunuz!');
        }
    });
});
</script>

<style>
.is-required:invalid {
    border-color: #dc3545;
}

.is-required:focus:invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
}

.is-invalid {
    border-color: #dc3545 !important;
}

.alert-danger {
    animation: shake 0.5s;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

/* Category Search Styling */
.category-search-wrapper {
    position: relative;
}

.category-search-input {
    border: 2px solid #f27a1a;
    font-weight: 500;
    transition: all 0.3s;
}

.category-search-input:focus {
    border-color: #e55a00;
    box-shadow: 0 0 0 0.25rem rgba(242, 122, 26, 0.25);
}

#category_id {
    max-height: 300px;
    overflow-y: auto;
}

#category_id option {
    padding: 8px;
    font-size: 14px;
}

#category_id option:hover {
    background-color: #fff8f3;
}
</style>
@endsection
