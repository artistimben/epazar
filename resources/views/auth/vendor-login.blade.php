<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satıcı Girişi - Ticaret Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --vendor-primary: #28a745;
            --vendor-dark: #1e7e34;
            --vendor-light: #d4edda;
            --vendor-orange: #fd7e14;
            --vendor-blue: #007bff;
        }
        
        body {
            background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-dark) 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            position: relative;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-dark) 100%);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .login-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            position: relative;
            z-index: 2;
        }
        
        .login-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        
        .vendor-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .login-body {
            padding: 2rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .input-group-text {
            background: var(--vendor-light);
            border-color: #e9ecef;
            color: var(--vendor-primary);
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--vendor-primary);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-dark) 100%);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(40, 167, 69, 0.3);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .security-features {
            background: var(--vendor-light);
            border-radius: 10px;
            padding: 1rem;
            margin-top: 1rem;
            border-left: 4px solid var(--vendor-primary);
        }
        
        .security-features h6 {
            color: var(--vendor-primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .security-features ul {
            margin: 0;
            padding-left: 1.2rem;
        }
        
        .security-features li {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.3rem;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            padding: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-link .btn {
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid var(--vendor-primary);
            color: var(--vendor-primary);
            background: transparent;
        }
        
        .back-link .btn:hover {
            background: var(--vendor-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 1rem 0;
        }
        
        .form-check-input:checked {
            background-color: var(--vendor-primary);
            border-color: var(--vendor-primary);
        }
        
        .forgot-password {
            color: var(--vendor-primary);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password:hover {
            color: var(--vendor-dark);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="vendor-icon">
                    <i class="bi bi-shop"></i>
                </div>
                <h1>Satıcı Girişi</h1>
                <p>Mağazanızı yönetmek için giriş yapın</p>
            </div>
            
            <div class="login-body">
                <?php if (isset($_GET['error'])): ?>
                    <div class="error-message">
                        <?php
                        $error = $_GET['error'];
                        switch($error) {
                            case 'required':
                                echo 'E-posta ve şifre alanları zorunludur.';
                                break;
                            case 'invalid_email':
                                echo 'Geçerli bir e-posta adresi giriniz.';
                                break;
                            case 'weak_password':
                                echo 'Şifre en az 8 karakter olmalıdır.';
                                break;
                            case 'too_many_attempts':
                                echo 'Çok fazla başarısız deneme. 15 dakika sonra tekrar deneyin.';
                                break;
                            case 'invalid_2fa':
                                echo 'Geçersiz 2FA kodu.';
                                break;
                            case '2fa_required':
                                echo '2FA kodu gereklidir.';
                                break;
                            case 'invalid':
                                echo 'E-posta veya şifre hatalı.';
                                break;
                            default:
                                echo 'Giriş yapılamadı. Lütfen tekrar deneyin.';
                        }
                        ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['success'])): ?>
                    <div class="success-message">
                        <?php
                        $success = $_GET['success'];
                        switch($success) {
                            case 'registered':
                                echo 'Satıcı hesabınız başarıyla oluşturuldu. Giriş yapabilirsiniz.';
                                break;
                            case 'logout':
                                echo 'Başarıyla çıkış yaptınız.';
                                break;
                        }
                        ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="/vendor/login" id="vendorLoginForm">
                    <div class="mb-3">
                        <label for="email" class="form-label">E-posta Adresi *</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="satici@magaza.com" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Şifre *</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Güçlü şifrenizi girin" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                                <i class="bi bi-eye" id="passwordToggle"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="two_factor" class="form-label">2FA Kodu (İsteğe Bağlı)</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-shield-check"></i>
                            </span>
                            <input type="text" class="form-control" id="two_factor" name="two_factor" 
                                   placeholder="6 haneli doğrulama kodu" maxlength="6">
                        </div>
                        <small class="form-text text-muted">2FA aktifse 6 haneli kodu girin</small>
                    </div>
                    
                    <div class="remember-me">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Beni hatırla (30 gün)
                            </label>
                        </div>
                        <a href="#" class="forgot-password">Şifremi Unuttum</a>
                    </div>
                    
                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Satıcı Paneline Giriş
                    </button>
                </form>
                
                <div class="security-features">
                    <h6><i class="bi bi-info-circle me-2"></i>Test Satıcı Bilgileri:</h6>
                    <div class="mb-2">
                        <strong>E-posta:</strong> vendor@test.com<br>
                        <strong>Şifre:</strong> vendor123
                    </div>
                </div>
                
                <div class="security-features">
                    <h6><i class="bi bi-shield-check me-2"></i>Güvenlik Özellikleri</h6>
                    <ul>
                        <li>E-posta doğrulama zorunlu</li>
                        <li>Güçlü şifre politikası</li>
                        <li>2FA desteği</li>
                        <li>Rate limiting koruması</li>
                        <li>Güvenlik logları</li>
                    </ul>
                </div>
                
                <div class="back-link">
                    <a href="/" class="btn btn-outline-primary">
                        <i class="bi bi-house me-2"></i>Ana Sayfaya Dön
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('passwordToggle');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.className = 'bi bi-eye-slash';
            } else {
                passwordField.type = 'password';
                toggleIcon.className = 'bi bi-eye';
            }
        }
        
        // Form validation
        document.getElementById('vendorLoginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const twoFactor = document.getElementById('two_factor').value;
            
            // Email validation
            if (!email || !email.includes('@')) {
                e.preventDefault();
                alert('Geçerli bir e-posta adresi giriniz.');
                return;
            }
            
            // Password validation
            if (!password || password.length < 8) {
                e.preventDefault();
                alert('Şifre en az 8 karakter olmalıdır.');
                return;
            }
            
            // 2FA validation (if provided)
            if (twoFactor && (!/^\d{6}$/.test(twoFactor))) {
                e.preventDefault();
                alert('2FA kodu 6 haneli olmalıdır.');
                return;
            }
        });
    </script>
</body>
</html>
