@extends('vendor.layout')

@section('page-title', 'Adım 5: İçe Aktarma İşlemi')
@section('page-subtitle', 'İçe aktarma devam ediyor...')

@section('content')
<div class="container-fluid">
    <!-- Wizard Progress -->
    <div class="wizard-progress mb-4">
        <div class="step completed">✓ 1. XML Yükle</div>
        <div class="step completed">✓ 2. Alan Tanımlama</div>
        <div class="step completed">✓ 3. Kategori Eşleştir</div>
        <div class="step completed">✓ 4. Ayarlar</div>
        <div class="step active">5. İçe Aktar</div>
        <div class="step">6. Sonuç</div>
    </div>

    <div class="card">
        <div class="card-body text-center py-5">
            <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Yükleniyor...</span>
            </div>
            <h4>İçe aktarma işlemi devam ediyor...</h4>
            <p class="text-muted">Bu işlem birkaç dakika sürebilir</p>
            
            <div class="progress mt-4" style="height: 30px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" id="progress-bar" role="progressbar" style="width: 0%">0%</div>
            </div>
            
            <div class="mt-4">
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <h5 id="total-products">0</h5>
                        <small class="text-muted">Toplam Ürün</small>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <h5 id="processed-products" class="text-primary">0</h5>
                        <small class="text-muted">İşlenen</small>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <h5 id="successful-products" class="text-success">0</h5>
                        <small class="text-muted">Başarılı</small>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <h5 id="skipped-products" class="text-warning">0</h5>
                        <small class="text-muted">Atlanan</small>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <h5 id="failed-products" class="text-danger">0</h5>
                        <small class="text-muted">Hatalı</small>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary mt-4" onclick="window.location.href='{{ route('vendor.xml-import.wizard.import-results', $sessionId) }}'">
                Sonuçları Görüntüle
            </button>
        </div>
    </div>
</div>

<style>
.wizard-progress {
    display: flex;
    justify-content-between;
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

@endsection

@section('scripts')
<script>
// Polling for progress updates
setInterval(function() {
    fetch('{{ route("vendor.xml-import.wizard.get-import-progress", $sessionId) }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const progress = (data.data.processed_products / data.data.total_products) * 100;
                document.getElementById('progress-bar').style.width = progress + '%';
                document.getElementById('progress-bar').textContent = Math.round(progress) + '%';
                
                document.getElementById('total-products').textContent = data.data.total_products;
                document.getElementById('processed-products').textContent = data.data.processed_products;
                document.getElementById('successful-products').textContent = data.data.successful_products;
                document.getElementById('skipped-products').textContent = data.data.skipped_products || 0;
                document.getElementById('failed-products').textContent = data.data.failed_products;
                
                if (data.data.status === 'completed') {
                    setTimeout(() => {
                        window.location.href = '{{ route("vendor.xml-import.wizard.import-results", $sessionId) }}';
                    }, 2000);
                }
            }
        });
}, 2000); // Every 2 seconds
</script>
@endsection

