@extends('customer.layout')

@section('title', 'Profilim')

@section('customer_content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>Kişisel Bilgiler</h5>
                </div>
                <div class="card-body p-4">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Ad Soyad</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">E-posta</label>
                                <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Telefon</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->phone }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Şehir</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->city }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Adres</label>
                            <textarea class="form-control" rows="3">{{ Auth::user()->address }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Posta Kodu</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->postal_code }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Değişiklikleri Kaydet
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Şifre Değiştir</h5>
                </div>
                <div class="card-body p-4">
                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mevcut Şifre</label>
                            <input type="password" class="form-control">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Yeni Şifre</label>
                                <input type="password" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Yeni Şifre (Tekrar)</label>
                                <input type="password" class="form-control">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-key me-2"></i>Şifreyi Güncelle
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Hesap Bilgileri</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <small class="text-muted">Üyelik Tarihi</small>
                        <div class="fw-bold">{{ Auth::user()->created_at->format('d.m.Y') }}</div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Hesap Durumu</small>
                        <div>
                            @if(Auth::user()->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Pasif</span>
                            @endif
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">E-posta Doğrulama</small>
                        <div>
                            @if(Auth::user()->email_verified_at)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Doğrulanmış
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Doğrulanmamış
                                </span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <small class="text-muted">Hesap Türü</small>
                        <div class="fw-bold text-capitalize">{{ Auth::user()->user_type ?? 'customer' }}</div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-bell me-2"></i>Bildirim Tercihleri</h5>
                </div>
                <div class="card-body p-4">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="emailNotif" checked>
                        <label class="form-check-label" for="emailNotif">
                            E-posta Bildirimleri
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="smsNotif">
                        <label class="form-check-label" for="smsNotif">
                            SMS Bildirimleri
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="orderNotif" checked>
                        <label class="form-check-label" for="orderNotif">
                            Sipariş Bildirimleri
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="promoNotif" checked>
                        <label class="form-check-label" for="promoNotif">
                            Kampanya Bildirimleri
                        </label>
                    </div>
                    <button class="btn btn-sm btn-outline-primary w-100 mt-3">
                        Tercihleri Kaydet
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

