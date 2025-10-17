<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satıcı Kayıt - Ticaret Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            min-height: 100vh;
            padding: 2rem 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 700px;
            width: 100%;
            margin: 0 auto;
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .register-header {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .register-header h3 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
        }
        .register-body {
            padding: 2rem;
        }
        .form-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .form-section-title {
            font-weight: 700;
            color: #f97316;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        .form-control {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 0.2rem rgba(249, 115, 22, 0.15);
        }
        .btn-register {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(249, 115, 22, 0.4);
            color: white;
        }
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.25rem;
        }
        .account-type-switch {
            background: #fff7ed;
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .home-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        .home-link a {
            color: #f97316;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-11 col-lg-10">
                <div class="register-card">
                    <div class="register-header">
                        <h3><i class="bi bi-shop me-2"></i>Satıcı Kayıt</h3>
                        <p class="mb-0 mt-2">Ticaret Marketplace'de satış yapmaya başlayın</p>
                    </div>
                    <div class="register-body">
                        <div class="account-type-switch">
                            <p class="mb-0">Sadece alışveriş yapmak ister misiniz? <a href="{{ route('customer.register') }}">Müşteri Kaydı</a></p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Hata!</strong> Lütfen aşağıdaki sorunları düzeltin:
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('vendor.register.submit') }}">
                            @csrf
                            
                            <!-- Kişisel Bilgiler -->
                            <div class="form-section">
                                <div class="form-section-title">
                                    <i class="bi bi-person me-2"></i>Kişisel Bilgiler
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Ad Soyad *</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name') }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">E-posta *</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email') }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="phone" class="form-label">Telefon *</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                               id="phone" name="phone" value="{{ old('phone') }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="password" class="form-label">Şifre *</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password" required>
                                        <small class="text-muted">En az 6 karakter</small>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="password_confirmation" class="form-label">Şifre Tekrar *</label>
                                        <input type="password" class="form-control" 
                                               id="password_confirmation" name="password_confirmation" required>
                                    </div>
                                </div>
                            </div>

                            <!-- İşletme Bilgileri -->
                            <div class="form-section">
                                <div class="form-section-title">
                                    <i class="bi bi-building me-2"></i>İşletme Bilgileri
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="business_name" class="form-label">İşletme Adı *</label>
                                        <input type="text" class="form-control @error('business_name') is-invalid @enderror" 
                                               id="business_name" name="business_name" value="{{ old('business_name') }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="tax_number" class="form-label">Vergi Numarası *</label>
                                        <input type="text" class="form-control @error('tax_number') is-invalid @enderror" 
                                               id="tax_number" name="tax_number" value="{{ old('tax_number') }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="business_email" class="form-label">İşletme E-posta *</label>
                                        <input type="email" class="form-control @error('business_email') is-invalid @enderror" 
                                               id="business_email" name="business_email" value="{{ old('business_email') }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="business_phone" class="form-label">İşletme Telefon *</label>
                                        <input type="text" class="form-control @error('business_phone') is-invalid @enderror" 
                                               id="business_phone" name="business_phone" value="{{ old('business_phone') }}" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="business_address" class="form-label">İşletme Adresi *</label>
                                    <textarea class="form-control @error('business_address') is-invalid @enderror" 
                                              id="business_address" name="business_address" rows="2" required>{{ old('business_address') }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">İşletme Açıklaması</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3" 
                                              placeholder="İşletmeniz hakkında kısa bir açıklama...">{{ old('description') }}</textarea>
                                </div>
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    <a href="#" class="text-decoration-none">Satıcı sözleşmesini</a>, 
                                    <a href="#" class="text-decoration-none">kullanım koşullarını</a> ve 
                                    <a href="#" class="text-decoration-none">gizlilik politikasını</a> kabul ediyorum
                                </label>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Bilgi:</strong> Başvurunuz admin tarafından incelenecek ve onaylandıktan sonra satış yapmaya başlayabileceksiniz.
                            </div>

                            <button type="submit" class="btn btn-register w-100">
                                <i class="bi bi-shop me-2"></i>Satıcı Hesabı Oluştur
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0">Zaten satıcı hesabınız var mı? 
                                <a href="{{ route('vendor.login') }}" class="text-decoration-none fw-bold" style="color: #f97316;">
                                    Giriş Yap
                                </a>
                            </p>
                        </div>

                        <div class="home-link">
                            <a href="{{ route('home') }}">
                                <i class="bi bi-house-door me-1"></i>Ana Sayfaya Dön
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

