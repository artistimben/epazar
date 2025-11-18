@extends('layouts.admin')

@section('title', 'Puan Sistemi Ayarları')
@section('page-title', 'Puan Sistemi Ayarları')
@section('page-description', 'Puan sistemi ayarlarını yapılandırın')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Genel Ayarlar</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.points.update-settings') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <h6 class="text-primary">Puan Kazanma Kuralları</h6>
                            <hr>

                            <div class="mb-3">
                                <label for="points_per_purchase" class="form-label">Her ₺100 Alışverişte Kazanılan Puan</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="points_per_purchase" name="points_per_purchase" 
                                       value="10" required>
                                <small class="text-muted">Örn: 10 puan = Her 100 TL'de 10 puan kazanılır</small>
                            </div>

                            <div class="mb-3">
                                <label for="min_purchase_for_points" class="form-label">Puan Kazanmak İçin Minimum Alışveriş (₺)</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="min_purchase_for_points" name="min_purchase_for_points" 
                                       value="50" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-primary">Puan Kullanma Kuralları</h6>
                            <hr>

                            <div class="mb-3">
                                <label for="points_value" class="form-label">1 Puan = Kaç ₺</label>
                                <input type="number" step="0.01" class="form-control" 
                                       id="points_value" name="points_value" 
                                       value="0.10" required>
                                <small class="text-muted">Örn: 0.10 = 100 puan = 10 TL indirim</small>
                            </div>

                            <div class="mb-3">
                                <label for="points_expiry_days" class="form-label">Puan Geçerlilik Süresi (Gün)</label>
                                <input type="number" class="form-control" 
                                       id="points_expiry_days" name="points_expiry_days" 
                                       value="365" required>
                                <small class="text-muted">0 = Süresiz geçerli</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-primary">Bonus Puan Kuralları</h6>
                            <hr>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="birthday_bonus" name="birthday_bonus" checked>
                                <label class="form-check-label" for="birthday_bonus">
                                    Doğum Günü Bonusu (100 Puan)
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="review_bonus" name="review_bonus" checked>
                                <label class="form-check-label" for="review_bonus">
                                    Ürün Yorumu Bonusu (25 Puan)
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="referral_bonus" name="referral_bonus" checked>
                                <label class="form-check-label" for="referral_bonus">
                                    Arkadaş Tavsiye Bonusu (50 Puan)
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="signup_bonus" name="signup_bonus" checked>
                                <label class="form-check-label" for="signup_bonus">
                                    Kayıt Bonusu (20 Puan)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.points.index') }}" class="btn btn-secondary">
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

