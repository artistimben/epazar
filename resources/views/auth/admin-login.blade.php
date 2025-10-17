<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Girişi - Ticaret Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --alibaba-orange: #FF6A00;
            --alibaba-dark-orange: #E55A00;
            --alibaba-blue: #1890FF;
            --alibaba-dark-blue: #096DD9;
            --alibaba-gray: #F5F5F5;
            --alibaba-dark-gray: #262626;
            --alibaba-text: #333333;
            --alibaba-light-gray: #FAFAFA;
            --alibaba-border: #E8E8E8;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .login-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .login-header p {
            opacity: 0.9;
            margin: 0;
        }
        
        .login-body {
            padding: 2rem;
        }
        
        .form-control {
            border: 2px solid var(--alibaba-border);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--alibaba-orange);
            box-shadow: 0 0 0 0.2rem rgba(255, 106, 0, 0.25);
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            background: linear-gradient(135deg, var(--alibaba-dark-orange) 0%, #CC4A00 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 106, 0, 0.3);
        }
        
        .input-group-text {
            background: var(--alibaba-gray);
            border: 2px solid var(--alibaba-border);
            border-right: none;
            color: var(--alibaba-orange);
        }
        
        .input-group .form-control {
            border-left: none;
        }
        
        .input-group:focus-within .input-group-text {
            border-color: var(--alibaba-orange);
        }
        
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-link a {
            color: var(--alibaba-orange);
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="bi bi-shield-lock" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h1>Admin Girişi</h1>
            <p>Ticaret Marketplace Yönetim Paneli</p>
        </div>
        
        <div class="login-body">
            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif
            
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?php 
                    switch($_GET['error']) {
                        case 'invalid':
                            echo 'E-posta veya şifre hatalı!';
                            break;
                        case 'required':
                            echo 'E-posta ve şifre gereklidir!';
                            break;
                        case 'invalid_email':
                            echo 'Geçerli bir e-posta adresi girin!';
                            break;
                        case 'weak_password':
                            echo 'Şifre en az 8 karakter olmalıdır!';
                            break;
                        case 'too_many_attempts':
                            echo 'Çok fazla başarısız giriş denemesi! 15 dakika bekleyin.';
                            break;
                        case 'invalid_2fa':
                            echo '2FA kodu hatalı!';
                            break;
                        case '2fa_required':
                            echo '2FA kodu gereklidir!';
                            break;
                        default:
                            echo 'Giriş yapılamadı!';
                    }
                    ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="/admin/login" id="adminLoginForm">
                <div class="mb-3">
                    <label for="email" class="form-label">E-posta Adresi *</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="admin@ticaret.com" required>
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
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">
                        Beni hatırla (30 gün)
                    </label>
                </div>
                
                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap
                </button>
            </form>
            
            <div class="alert alert-info mt-3">
                <h6><i class="bi bi-info-circle me-2"></i>Test Admin Bilgileri:</h6>
                <strong>E-posta:</strong> admin@test.com<br>
                <strong>Şifre:</strong> admin123
            </div>
            
            <div class="back-link">
                <a href="/">
                    <i class="bi bi-arrow-left me-1"></i>Ana Sayfaya Dön
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Şifre göster/gizle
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
        
        // Form validasyonu
        document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            // E-posta format kontrolü
            if (!email.includes('@') || !email.includes('.')) {
                e.preventDefault();
                alert('Geçerli bir e-posta adresi girin!');
                return;
            }
            
            // Şifre gücü kontrolü
            if (password.length < 8) {
                e.preventDefault();
                alert('Şifre en az 8 karakter olmalıdır!');
                return;
            }
            
            // 2FA kodu kontrolü
            const twoFactor = document.getElementById('two_factor').value;
            if (twoFactor && (twoFactor.length !== 6 || !/^\d+$/.test(twoFactor))) {
                e.preventDefault();
                alert('2FA kodu 6 haneli sayı olmalıdır!');
                return;
            }
        });
        
        // Rate limiting simülasyonu
        let loginAttempts = 0;
        const maxAttempts = 5;
        
        document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
            loginAttempts++;
            
            if (loginAttempts > maxAttempts) {
                e.preventDefault();
                alert('Çok fazla başarısız giriş denemesi! 15 dakika bekleyin.');
                return;
            }
        });
        
        // Güvenlik uyarısı
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🔒 Admin Panel - Güvenlik Protokolleri Aktif');
            console.log('⚠️ Tüm giriş denemeleri loglanmaktadır');
        });
    </script>
</body>
</html>
