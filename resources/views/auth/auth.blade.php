<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap / Üye Ol - Ticaret Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            position: relative;
            overflow: hidden;
        }
        
        /* Dekoratif arka plan elemanları */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 40%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 0, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }
        
        body::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 30%;
            height: 150%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(180deg); }
        }
        
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            position: relative;
            z-index: 10;
        }
        
        .auth-header {
            background: white;
            padding: 0;
            text-align: center;
            position: relative;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem 1.5rem 1rem 1.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        
        .auth-body {
            padding: 1.5rem;
        }
        
        /* Tab Sistemi */
        .tab-container {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 4px;
            margin: 0 2rem;
            display: flex;
            position: relative;
            z-index: 5;
        }
        
        .tab-button {
            flex: 1;
            padding: 12px 20px;
            border: none;
            background: transparent;
            color: #6c757d;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        
        .tab-button.active {
            background: white;
            color: #667eea;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .tab-button:hover:not(.active) {
            color: #495057;
            background: rgba(255, 255, 255, 0.5);
        }
        
        .discount-tag {
            background: #ff6b6b;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-left: 8px;
            display: inline-block;
        }
        
        .form-control {
            border-radius: 12px;
            border: 1px solid #e1e5e9;
            padding: 14px 18px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 15px;
            background: #fafbfc;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
            transform: translateY(-1px);
        }
        
        .form-control:hover {
            border-color: #c3cfe2;
            background: white;
        }
        
        .btn-auth {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 16px 24px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-auth::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-auth:hover::before {
            left: 100%;
        }
        
        .btn-auth:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        /* Sosyal Medya Butonları */
        .social-btn {
            border-radius: 12px;
            padding: 14px 20px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid;
            position: relative;
            overflow: hidden;
        }
        
        .social-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }
        
        .social-btn:hover::before {
            left: 100%;
        }
        
        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        
        .social-btn.btn-outline-danger {
            border-color: #ea4335;
            color: #ea4335;
        }
        
        .social-btn.btn-outline-danger:hover {
            background: #ea4335;
            color: white;
        }
        
        .social-btn.btn-outline-primary {
            border-color: #1877f2;
            color: #1877f2;
        }
        
        .social-btn.btn-outline-primary:hover {
            background: #1877f2;
            color: white;
        }
        
        /* Demo Credentials */
        .demo-credentials {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            font-size: 0.9rem;
        }
        
        .demo-credentials h6 {
            color: #667eea;
            font-weight: 600;
        }
        
        /* Ana Sayfa Butonu */
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-link .btn {
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid #667eea;
            color: #667eea;
            background: transparent;
        }
        
        .back-link .btn:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        /* Form Gizleme/Gösterme */
        .form-section {
            display: none;
        }
        
        .form-section.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="auth-card">
                    <!-- Hoş Geldin Bölümü -->
                    <div class="welcome-section">
                        <div class="position-relative">
                            <h2 class="mb-2 fw-bold">Merhaba! 👋</h2>
                            <p class="mb-0 opacity-90">Hesabınıza giriş yapın veya yeni hesap oluşturun</p>
                        </div>
                    </div>
                    
                    <!-- Tab Sistemi -->
                    <div class="tab-container">
                        <button class="tab-button active" onclick="switchTab('login')">
                            Giriş Yap
                        </button>
                        <button class="tab-button" onclick="switchTab('register')">
                            Üye Ol
                            <span class="discount-tag">Fırsatları Kaçırma</span>
                        </button>
                    </div>
                    
                    <div class="auth-body">
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                <?php if ($_GET['error'] === 'required'): ?>
                                    <i class="bi bi-exclamation-triangle me-2"></i>Tüm alanları doldurunuz.
                                <?php elseif ($_GET['error'] === 'password_mismatch'): ?>
                                    <i class="bi bi-shield-exclamation me-2"></i>Şifreler eşleşmiyor.
                                <?php elseif ($_GET['error'] === 'invalid_email'): ?>
                                    <i class="bi bi-envelope-exclamation me-2"></i>Geçerli bir e-posta adresi giriniz.
                                <?php elseif ($_GET['error'] === 'weak_password'): ?>
                                    <i class="bi bi-shield-x me-2"></i>Şifre çok zayıf. En az 6 karakter olmalıdır.
                                <?php elseif ($_GET['error'] === 'invalid'): ?>
                                    <i class="bi bi-x-circle me-2"></i>E-posta veya şifre hatalı.
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Giriş Formu -->
                        <div id="loginForm" class="form-section active">
                            <form method="POST" action="/auth">
                                <input type="hidden" name="action" value="login">
                                <div class="mb-3">
                                    <label for="login_email" class="form-label fw-semibold">E-posta</label>
                                    <input type="email" class="form-control" id="login_email" name="email" required placeholder="ornek@email.com">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="login_password" class="form-label fw-semibold">Şifre</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="login_password" name="password" required placeholder="Şifrenizi girin">
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('login_password')">
                                            <i class="bi bi-eye" id="loginPasswordToggle"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">
                                        Beni hatırla
                                    </label>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-auth w-100">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap
                                </button>
                            </form>

                            <div class="demo-credentials">
                                <h6><i class="bi bi-info-circle me-2"></i>Demo Hesaplar:</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <strong>user@example.com</strong><br>
                                        <small>Şifre: password123</small>
                                    </div>
                                    <div class="col-6">
                                        <strong>test@test.com</strong><br>
                                        <small>Şifre: test123</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kayıt Formu -->
                        <div id="registerForm" class="form-section">
                            <!-- Sosyal Medya ile Kayıt -->
                            <div class="social-register mb-4">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <button type="button" class="btn btn-outline-danger w-100 social-btn" onclick="socialRegister('google')">
                                            <i class="bi bi-google me-2"></i>Google
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button type="button" class="btn btn-outline-primary w-100 social-btn" onclick="socialRegister('facebook')">
                                            <i class="bi bi-facebook me-2"></i>Facebook
                                        </button>
                                    </div>
                                </div>
                                <div class="text-center mt-4 mb-3">
                                    <div class="d-flex align-items-center">
                                        <hr class="flex-grow-1">
                                        <span class="px-3 text-muted small">veya</span>
                                        <hr class="flex-grow-1">
                                    </div>
                                </div>
                            </div>

                            <form method="POST" action="/auth">
                                <input type="hidden" name="action" value="register">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold">Ad Soyad *</label>
                                    <input type="text" class="form-control" id="name" name="name" required placeholder="Adınız ve soyadınız">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="register_email" class="form-label fw-semibold">E-Posta *</label>
                                    <input type="email" class="form-control" id="register_email" name="email" required placeholder="ornek@email.com">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="register_password" class="form-label fw-semibold">Şifre *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="register_password" name="password" required placeholder="En az 6 karakter">
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('register_password')">
                                            <i class="bi bi-eye" id="registerPasswordToggle"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label fw-semibold">Şifre Tekrar *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="Şifrenizi tekrar giriniz">
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password')">
                                            <i class="bi bi-eye" id="confirmPasswordToggle"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="mb-4 form-check">
                                    <input type="checkbox" class="form-check-input" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        <a href="#" class="text-decoration-none" style="color: #667eea;">Kullanım Şartları</a> ve 
                                        <a href="#" class="text-decoration-none" style="color: #667eea;">Gizlilik Politikası</a>'nı kabul ediyorum.
                                    </label>
                                </div>

                                <button type="submit" class="btn btn-primary btn-auth w-100">
                                    <i class="bi bi-person-plus me-2"></i>Üye Ol
                                </button>
                            </form>
                        </div>

                        <!-- Ana Sayfa Butonu -->
                        <div class="back-link">
                            <a href="/" class="btn btn-outline-primary">
                                <i class="bi bi-house me-2"></i>Ana Sayfaya Dön
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tab değiştirme
        function switchTab(tab) {
            // Tab butonlarını güncelle
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Formları güncelle
            document.querySelectorAll('.form-section').forEach(section => section.classList.remove('active'));
            
            if (tab === 'login') {
                document.getElementById('loginForm').classList.add('active');
            } else if (tab === 'register') {
                document.getElementById('registerForm').classList.add('active');
            }
        }
        
        // Şifre göster/gizle
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggle = document.getElementById(fieldId + 'Toggle');
            
            if (field.type === 'password') {
                field.type = 'text';
                toggle.className = 'bi bi-eye-slash';
            } else {
                field.type = 'password';
                toggle.className = 'bi bi-eye';
            }
        }

        // Sosyal medya ile kayıt
        function socialRegister(provider) {
            // Gerçek uygulamada burada OAuth entegrasyonu yapılır
            alert(`${provider} ile kayıt özelliği yakında aktif olacak!`);
            
            // Demo için basit yönlendirme
            if (provider === 'google') {
                // Google OAuth URL'i
                window.location.href = 'https://accounts.google.com/oauth/authorize?client_id=demo&redirect_uri=' + encodeURIComponent(window.location.origin + '/auth/google/callback') + '&response_type=code&scope=email profile';
            } else if (provider === 'facebook') {
                // Facebook OAuth URL'i
                window.location.href = 'https://www.facebook.com/v18.0/dialog/oauth?client_id=demo&redirect_uri=' + encodeURIComponent(window.location.origin + '/auth/facebook/callback') + '&response_type=code&scope=email';
            }
        }

        // Sayfa yüklendiğinde URL parametrelerine göre tab seçimi
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const action = urlParams.get('action');
            
            if (action === 'register') {
                switchTab('register');
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
                document.querySelector('.tab-button[onclick="switchTab(\'register\')"]').classList.add('active');
            }
        });
    </script>
    
    <!-- Footer - Cached for Performance -->
    <div id="footer-container">
        <!-- Footer will be loaded via AJAX -->
    </div>
    
    <script>
        // Load footer via AJAX for better performance
        function loadFooter() {
            fetch('/footer-cache.php')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('footer-container').innerHTML = html;
                })
                .catch(error => {
                    console.log('Footer loading failed:', error);
                });
        }
        
        // Load footer when page is ready
        document.addEventListener('DOMContentLoaded', function() {
            loadFooter();
        });
    </script>
</body>
</html>
