@extends('layouts.admin')

@section('title', 'Elite Üyelik Ayarları')
@section('page-title', 'Elite Üyelik Ayarları')
@section('page-description', 'Elite üyelik sistemini yapılandırın')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Üyelik Ayarları</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.elite.update-settings') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <h6 class="text-primary">Fiyatlandırma</h6>
                            <hr>

                            <div class="mb-3">
                                <label for="annual_fee" class="form-label">Yıllık Üyelik Ücreti (₺)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="annual_fee" name="annual_fee" 
                                       value="499.00" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-primary">İndirim ve Avantajlar</h6>
                            <hr>

                            <div class="mb-3">
                                <label for="discount_percentage" class="form-label">Genel İndirim Oranı (%)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="discount_percentage" name="discount_percentage" 
                                       value="10.00" min="0" max="100" required>
                            </div>

                            <div class="mb-3">
                                <label for="free_shipping_threshold" class="form-label">Ücretsiz Kargo Limiti (₺)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="free_shipping_threshold" name="free_shipping_threshold" 
                                       value="0.00" required>
                                <small class="text-muted">0 = Her zaman ücretsiz kargo</small>
                            </div>

                            <div class="mb-3">
                                <label for="points_multiplier" class="form-label">Puan Çarpanı</label>
                                <input type="number" step="0.1" class="form-control" 
                                       id="points_multiplier" name="points_multiplier" 
                                       value="2.0" min="1" required>
                                <small class="text-muted">2.0 = Normal puanın 2 katı kazanır</small>
                            </div>

                            <div class="mb-3">
                                <label for="early_access_hours" class="form-label">Erken Erişim Süresi (Saat)</label>
                                <input type="number" class="form-control" 
                                       id="early_access_hours" name="early_access_hours" 
                                       value="24" min="0" required>
                                <small class="text-muted">Kampanyalar ve yeni ürünlere erken erişim süresi</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-primary">Özel Avantajlar</h6>
                            <hr>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="priority_support" name="priority_support" checked>
                                <label class="form-check-label" for="priority_support">
                                    Öncelikli Müşteri Desteği
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="birthday_gift" name="birthday_gift" checked>
                                <label class="form-check-label" for="birthday_gift">
                                    Doğum Günü Hediyesi
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="exclusive_products" name="exclusive_products" checked>
                                <label class="form-check-label" for="exclusive_products">
                                    Özel Ürünlere Erişim
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="free_returns" name="free_returns" checked>
                                <label class="form-check-label" for="free_returns">
                                    Ücretsiz İade
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.elite.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Geri Dön
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Ayarları Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

