@extends('vendor.layout')

@section('title', 'Yeni Kampanya')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Yeni Kampanya Oluştur</h2>
        <a href="{{ route('vendor.promotions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Geri
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('vendor.promotions.store') }}">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kampanya Adı <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kampanya Kodu</label>
                        <input type="text" name="code" class="form-control" placeholder="Boş bırakılırsa otomatik oluşturulur">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Açıklama</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">İndirim Türü <span class="text-danger">*</span></label>
                        <select name="type" class="form-control" id="promotionType" required>
                            <option value="">Seçin</option>
                            <option value="percentage">Yüzde İndirim</option>
                            <option value="fixed_amount">Sabit Tutar</option>
                            <option value="buy_x_get_y">X Al Y Öde</option>
                            <option value="free_shipping">Ücretsiz Kargo</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3" id="discountValueDiv">
                        <label class="form-label">İndirim Değeri</label>
                        <input type="number" name="discount_value" class="form-control" step="0.01" min="0">
                        <small class="text-muted">Yüzde için: 10, Tutar için: 100</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Minimum Alışveriş Tutarı</label>
                        <input type="number" name="min_purchase_amount" class="form-control" step="0.01" min="0">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Maksimum İndirim Tutarı</label>
                        <input type="number" name="max_discount_amount" class="form-control" step="0.01" min="0">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kullanım Limiti</label>
                        <input type="number" name="usage_limit" class="form-control" min="1" placeholder="Sınırsız">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kişi Başı Kullanım <span class="text-danger">*</span></label>
                        <input type="number" name="usage_per_customer" class="form-control" min="1" value="1" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Başlangıç Tarihi</label>
                        <input type="datetime-local" name="starts_at" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bitiş Tarihi</label>
                        <input type="datetime-local" name="expires_at" class="form-control">
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Not:</strong> Kampanya oluşturulduktan sonra otomatik olarak aktif hale gelecektir.
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Oluştur
                    </button>
                    <a href="{{ route('vendor.promotions.index') }}" class="btn btn-secondary">
                        İptal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('promotionType').addEventListener('change', function() {
        const discountDiv = document.getElementById('discountValueDiv');
        if (this.value === 'free_shipping') {
            discountDiv.style.display = 'none';
        } else {
            discountDiv.style.display = 'block';
        }
    });
</script>
@endsection

