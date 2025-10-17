<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Üye Ol - Ticaret Marketplace</title>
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
        
        .register-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 420px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            position: relative;
            z-index: 10;
        }
        
        .register-header {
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
        
        .register-body {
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
        
        /* İndirim Banner */
        .discount-banner {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            padding: 12px 20px;
            margin: 1rem 2rem;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }
        
        .discount-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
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
        .btn-register {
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
        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .btn-register:hover::before {
            left: 100%;
        }
        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .password-strength {
            font-size: 0.8rem;
            margin-top: 5px;
        }
        .strength-weak { color: #dc3545; }
        .strength-medium { color: #ffc107; }
        .strength-strong { color: #28a745; }
        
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
        
        /* CAPTCHA */
        .captcha-container {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e1e5e9;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.06);
        }
        .captcha-box {
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 15px;
            font-family: 'JetBrains Mono', 'Courier New', monospace;
            font-size: 20px;
            font-weight: 700;
            color: #667eea;
            letter-spacing: 4px;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
        }
        .captcha-box:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }
        
        /* Şifre Gereksinimleri */
        .password-requirements {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 16px;
            margin-top: 12px;
            border: 1px solid #e1e5e9;
        }
        .password-requirements li {
            font-size: 0.9rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 4px 0;
            display: flex;
            align-items: center;
        }
        .password-requirements li.valid {
            color: #10b981;
            transform: translateX(4px);
        }
        .password-requirements li.valid i {
            color: #10b981;
            transform: scale(1.1);
        }
        .password-requirements li.invalid {
            color: #ef4444;
        }
        .password-requirements li.invalid i {
            color: #ef4444;
        }
        
        /* Güvenlik İndikatörleri */
        .security-level {
            display: flex;
            gap: 5px;
            margin-top: 10px;
        }
        .security-bar {
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            flex: 1;
            transition: all 0.3s ease;
        }
        .security-bar.active {
            background: #28a745;
        }
        .security-bar.medium {
            background: #ffc107;
        }
        .security-bar.weak {
            background: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="register-card">
                    <!-- Hoş Geldin Bölümü -->
                    <div class="welcome-section">
                        <div class="position-relative">
                            <h2 class="mb-2 fw-bold">Merhaba! 👋</h2>
                            <p class="mb-0 opacity-90">Üyelere özel kupon ve fırsatlar seni bekliyor</p>
                        </div>
                    </div>
                    
                    <!-- Tab Sistemi -->
                    <div class="tab-container">
                        <button class="tab-button" onclick="switchTab('login')">
                            Giriş Yap
                        </button>
                        <button class="tab-button active" onclick="switchTab('register')">
                            Üye Ol
                            <span class="discount-tag">Fırsatları Kaçırma</span>
                        </button>
                    </div>
                    
                    <div class="register-body">
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                <?php if ($_GET['error'] === 'required'): ?>
                                    <i class="bi bi-exclamation-triangle me-2"></i>Tüm alanları doldurunuz.
                                <?php elseif ($_GET['error'] === 'password_mismatch'): ?>
                                    <i class="bi bi-shield-exclamation me-2"></i>Şifreler eşleşmiyor.
                                <?php elseif ($_GET['error'] === 'invalid_email'): ?>
                                    <i class="bi bi-envelope-exclamation me-2"></i>Geçerli bir e-posta adresi giriniz.
                                <?php elseif ($_GET['error'] === 'weak_password'): ?>
                                    <i class="bi bi-shield-x me-2"></i>Şifre çok zayıf. En az 3 gereksinimi karşılamalıdır.
                                <?php elseif ($_GET['error'] === 'invalid_captcha'): ?>
                                    <i class="bi bi-robot me-2"></i>CAPTCHA kodu hatalı. Lütfen tekrar deneyiniz.
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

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

                        <form method="POST" action="/register" id="registerForm">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Ad Soyad *</label>
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Adınız ve soyadınız">
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">E-Posta *</label>
                                <input type="email" class="form-control" id="email" name="email" required placeholder="ornek@email.com">
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Şifre *</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required placeholder="En az 6 karakter">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                        <i class="bi bi-eye" id="passwordToggle"></i>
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

                            <button type="submit" class="btn btn-primary btn-register w-100">
                                <i class="bi bi-person-plus me-2"></i>Üye Ol
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0 text-muted">Zaten hesabınız var mı? 
                                <a href="/login" class="text-decoration-none fw-semibold" style="color: #667eea;">
                                    Giriş Yap
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Global değişkenler
        let currentCaptcha = '';
        let passwordRequirements = {
            length: false,
            uppercase: false,
            lowercase: false,
            number: false,
            special: false
        };

        // Sayfa yüklendiğinde
        document.addEventListener('DOMContentLoaded', function() {
            setupPasswordValidation();
            setupFormValidation();
        });
        
        // Tab değiştirme
        function switchTab(tab) {
            if (tab === 'login') {
                window.location.href = '/login';
            }
            // Register tab zaten aktif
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

        // Şifre validasyonu kurulumu
        function setupPasswordValidation() {
            const passwordField = document.getElementById('password');
            passwordField.addEventListener('input', validatePassword);
        }

        // Şifre validasyonu
        function validatePassword() {
            // Şifre eşleşme kontrolü
            checkPasswordMatch();
        }

        // Şifre eşleşme kontrolü
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const matchDiv = document.getElementById('passwordMatch');
            
            if (confirmPassword.length === 0) {
                matchDiv.innerHTML = '';
                return;
            }
            
            if (password === confirmPassword) {
                matchDiv.innerHTML = '<span class="strength-strong">Şifreler eşleşiyor</span>';
            } else {
                matchDiv.innerHTML = '<span class="strength-weak">Şifreler eşleşmiyor</span>';
            }
        }

        // Form validasyonu kurulumu
        function setupFormValidation() {
            const form = document.getElementById('registerForm');
            form.addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                }
            });

            // Şifre tekrar alanı için event listener
            document.getElementById('confirm_password').addEventListener('input', checkPasswordMatch);
        }

        // Form validasyonu
        function validateForm() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const terms = document.getElementById('terms').checked;

            if (password.length < 6) {
                alert('Şifre en az 6 karakter olmalıdır!');
                return false;
            }

            if (password !== confirmPassword) {
                alert('Şifreler eşleşmiyor!');
                return false;
            }

            if (!terms) {
                alert('Kullanım şartlarını kabul etmelisiniz!');
                return false;
            }

            return true;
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

    </script>
</body>
</html>
