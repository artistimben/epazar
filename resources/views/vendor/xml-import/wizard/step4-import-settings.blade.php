@extends('vendor.layout')

@section('page-title', 'Adım 4: İçe Aktarma Ayarları')
@section('page-subtitle', 'İçe aktarma ayarlarını yapılandırın')

@section('content')
<div class="container-fluid">
    <!-- Wizard Progress -->
    <div class="wizard-progress mb-4">
        <div class="step completed">✓ 1. XML Yükle</div>
        <div class="step completed">✓ 2. Alan Tanımlama</div>
        <div class="step completed">✓ 3. Kategori Eşleştir</div>
        <div class="step active">4. Ayarlar</div>
        <div class="step">5. İçe Aktar</div>
        <div class="step">6. Sonuç</div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="m-0">İçe Aktarma Ayarları</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('vendor.xml-import.wizard.start-import', $sessionId) }}" method="POST">
                @csrf
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="update_existing" id="update_existing" checked>
                    <label class="form-check-label" for="update_existing">
                        Mevcut ürünleri güncelle
                    </label>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="sync_stock" id="sync_stock" checked>
                    <label class="form-check-label" for="sync_stock">
                        Stok senkronizasyonu aktif
                    </label>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="sync_price" id="sync_price" checked>
                    <label class="form-check-label" for="sync_price">
                        Fiyat güncellemesi aktif
                    </label>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="download_images" id="download_images" checked>
                    <label class="form-check-label" for="download_images">
                        Resimleri indir ve kaydet
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Batch Size</label>
                    <select class="form-select" name="batch_size">
                        <option value="50">50 ürün</option>
                        <option value="100" selected>100 ürün</option>
                        <option value="200">200 ürün</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Varsayılan Para Birimi</label>
                    <select class="form-select" name="default_currency" id="default_currency">
                        <option value="TRY" selected>TRY - Türk Lirası</option>
                        <option value="USD">USD - Amerikan Doları</option>
                        <option value="EUR">EUR - Euro</option>
                    </select>
                    <small class="form-text text-muted">XML'de para birimi belirtilmemişse bu değer kullanılacak</small>
                    <div id="currency_info" class="alert alert-info mt-2 d-none">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Ürün Para Birimi:</strong> 
                        <span id="selected_currency_text">TRY</span> olarak kaydedilecek
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-lg float-end mt-3">
                    İçe Aktarmayı Başlat <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.wizard-progress {
    display: flex;
    justify-content: space-between;
    padding: 20px 0;
}
.wizard-progress .step {
    flex: 1;
    text-align: center;
    padding: 10px;
    background: #f0f0f0;
    margin: 0 5px;
    border-radius: 8px;
    font-weight: 500;
}
.wizard-progress .step.active {
    background: var(--brand-primary);
    color: white;
}
.wizard-progress .step.completed {
    background: #28a745;
    color: white;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const currencySelect = document.getElementById('default_currency');
    const currencyInfo = document.getElementById('currency_info');
    const currencyText = document.getElementById('selected_currency_text');
    
    // İlk yüklemede göster
    updateCurrencyInfo();
    
    // Değişiklik olduğunda güncelle
    currencySelect.addEventListener('change', function() {
        updateCurrencyInfo();
    });
    
    function updateCurrencyInfo() {
        const selectedValue = currencySelect.value;
        const selectedText = currencySelect.options[currencySelect.selectedIndex].text;
        
        // Para birimi kodunu al (TRY, USD, EUR)
        const currencyCode = selectedValue;
        
        // Bilgilendirme metnini güncelle
        currencyText.textContent = currencyCode;
        
        // Renk değiştir
        currencyInfo.classList.remove('alert-info', 'alert-warning', 'alert-success', 'd-none');
        
        if (currencyCode === 'USD') {
            currencyInfo.classList.add('alert-warning');
            currencyInfo.innerHTML = '<i class="bi bi-currency-dollar"></i> <strong>Ürün Para Birimi:</strong> <span class="fw-bold">USD (Dolar)</span> olarak kaydedilecek';
        } else if (currencyCode === 'EUR') {
            currencyInfo.classList.add('alert-success');
            currencyInfo.innerHTML = '<i class="bi bi-currency-euro"></i> <strong>Ürün Para Birimi:</strong> <span class="fw-bold">EUR (Euro)</span> olarak kaydedilecek';
        } else {
            currencyInfo.classList.add('alert-info');
            currencyInfo.innerHTML = '<i class="bi bi-currency-exchange"></i> <strong>Ürün Para Birimi:</strong> <span class="fw-bold">TRY (Türk Lirası)</span> olarak kaydedilecek';
        }
    }
});
</script>

@endsection

