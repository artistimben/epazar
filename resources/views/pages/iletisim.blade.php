@extends('pages.template')

@section('title', 'İletişim - Ticaret Marketplace')

@php
$pageTitle = 'İletişim';
$pageSubtitle = 'Bizimle iletişime geçin, size yardımcı olmaktan mutluluk duyarız';
$breadcrumbs = [
    ['title' => 'Kurumsal', 'url' => '#']
];
$pageContent = '
<div class="row">
    <div class="col-lg-8">
        <h2>İletişim Bilgileri</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary">
                            <i class="bi bi-telephone me-2"></i>Telefon
                        </h5>
                        <p class="card-text">
                            <strong>Müşteri Hizmetleri:</strong><br>
                            <a href="tel:08502524000" class="text-decoration-none">0850 252 40 00</a><br>
                            <small class="text-muted">Pazartesi - Cuma: 09:00 - 18:00</small>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-success">
                            <i class="bi bi-envelope me-2"></i>E-posta
                        </h5>
                        <p class="card-text">
                            <strong>Genel Bilgi:</strong><br>
                            <a href="mailto:info@ticaret.com">info@ticaret.com</a><br>
                            <strong>Destek:</strong><br>
                            <a href="mailto:destek@ticaret.com">destek@ticaret.com</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-warning">
                            <i class="bi bi-geo-alt me-2"></i>Adres
                        </h5>
                        <p class="card-text">
                            Ticaret Plaza<br>
                            Maslak Mahallesi, Büyükdere Caddesi<br>
                            No: 123, Kat: 15<br>
                            34485 Sarıyer/İstanbul
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-info">
                            <i class="bi bi-clock me-2"></i>Çalışma Saatleri
                        </h5>
                        <p class="card-text">
                            <strong>Pazartesi - Cuma:</strong> 09:00 - 18:00<br>
                            <strong>Cumartesi:</strong> 10:00 - 16:00<br>
                            <strong>Pazar:</strong> Kapalı<br>
                            <small class="text-muted">Resmi tatillerde kapalı</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <h2>Hızlı İletişim</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <a href="https://wa.me/908502524000" class="btn btn-success w-100" target="_blank">
                    <i class="bi bi-whatsapp me-2"></i>WhatsApp
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="mailto:info@ticaret.com" class="btn btn-primary w-100">
                    <i class="bi bi-envelope me-2"></i>E-posta Gönder
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="tel:08502524000" class="btn btn-warning w-100">
                    <i class="bi bi-telephone me-2"></i>Ara
                </a>
            </div>
        </div>
        
        <h2>İletişim Formu</h2>
        <form class="mt-4">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Ad Soyad *</label>
                    <input type="text" class="form-control" id="name" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">E-posta *</label>
                    <input type="email" class="form-control" id="email" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="subject" class="form-label">Konu *</label>
                <select class="form-select" id="subject" required>
                    <option value="">Konu seçiniz</option>
                    <option value="genel">Genel Bilgi</option>
                    <option value="satıcı">Satıcı Başvurusu</option>
                    <option value="teknik">Teknik Destek</option>
                    <option value="şikayet">Şikayet</option>
                    <option value="öneri">Öneri</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Mesaj *</label>
                <textarea class="form-control" id="message" rows="5" required></textarea>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="kvkk" required>
                <label class="form-check-label" for="kvkk">
                    <a href="/kvkk" target="_blank">Kişisel Verilerin Korunması</a> politikasını okudum ve kabul ediyorum. *
                </label>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-send me-2"></i>Mesaj Gönder
            </button>
        </form>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-map me-2"></i>Harita
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="bg-light p-4 text-center">
                    <i class="bi bi-geo-alt text-primary" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">Harita yükleniyor...</p>
                    <small class="text-muted">Ticaret Plaza, Maslak/İstanbul</small>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-headset me-2"></i>Canlı Destek
                </h5>
            </div>
            <div class="card-body">
                <p>Hızlı yardım için canlı destek hattımızı kullanabilirsiniz.</p>
                <a href="/cozum-merkezi" class="btn btn-success w-100">
                    <i class="bi bi-chat-dots me-2"></i>Canlı Destek Başlat
                </a>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>Acil Durum
                </h5>
            </div>
            <div class="card-body">
                <p>Güvenlik sorunları ve acil durumlar için:</p>
                <a href="/etik-ihbar" class="btn btn-warning w-100">
                    <i class="bi bi-shield-exclamation me-2"></i>Etik İhbar Hattı
                </a>
            </div>
        </div>
    </div>
</div>
';
$showContactInfo = false;
@endphp

@push('scripts')
<script>
document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Mesajınız alındı! En kısa sürede size dönüş yapacağız.');
});
</script>
@endpush
