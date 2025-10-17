<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yetkilendirme Gerekli - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #8b5cf6;
            --secondary-color: #f8f9fa;
            --text-color: #333;
            --border-color: #e9ecef;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .error-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .error-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 60px 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        
        .error-icon {
            font-size: 120px;
            color: #ffc107;
            margin-bottom: 30px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        
        .error-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 20px;
        }
        
        .error-message {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .error-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-custom {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary-custom {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary-custom:hover {
            background: #7c3aed;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);
        }
        
        .btn-secondary-custom {
            background: var(--secondary-color);
            color: var(--text-color);
            border: 2px solid var(--border-color);
        }
        
        .btn-secondary-custom:hover {
            background: #e9ecef;
            color: var(--text-color);
            transform: translateY(-2px);
        }
        
        .login-options {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
        }
        
        .login-options h6 {
            color: var(--text-color);
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .login-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .login-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            text-decoration: none;
            color: var(--text-color);
            transition: all 0.3s ease;
        }
        
        .login-btn:hover {
            border-color: var(--primary-color);
            background: #f8f5ff;
            color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .login-btn i {
            font-size: 1.5rem;
            margin-right: 10px;
        }
        
        @media (max-width: 768px) {
            .error-card {
                padding: 40px 20px;
            }
            
            .error-title {
                font-size: 2rem;
            }
            
            .error-icon {
                font-size: 80px;
            }
            
            .error-actions {
                flex-direction: column;
            }
            
            .login-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-card">
            <div class="error-icon">
                <i class="bi bi-key"></i>
            </div>
            
            <h1 class="error-title">Giriş Gerekli</h1>
            
            <p class="error-message">
                Bu sayfaya erişmek için giriş yapmanız gerekiyor. Lütfen hesabınızla giriş yapın.
            </p>
            
            <div class="error-actions">
                <a href="{{ url('/') }}" class="btn btn-custom btn-primary-custom">
                    <i class="bi bi-house-door me-2"></i>Ana Sayfa
                </a>
            </div>
            
            <div class="login-options">
                <h6><i class="bi bi-box-arrow-in-right me-2"></i>Giriş Seçenekleri</h6>
                <div class="login-buttons">
                    <a href="{{ route('customer.login') }}" class="login-btn">
                        <i class="bi bi-person"></i>
                        <div>
                            <div class="fw-bold">Müşteri Girişi</div>
                            <small class="text-muted">Alışveriş yapmak için</small>
                        </div>
                    </a>
                    
                    <a href="{{ route('vendor.login') }}" class="login-btn">
                        <i class="bi bi-shop"></i>
                        <div>
                            <div class="fw-bold">Satıcı Girişi</div>
                            <small class="text-muted">Ürün satmak için</small>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.login') }}" class="login-btn">
                        <i class="bi bi-speedometer2"></i>
                        <div>
                            <div class="fw-bold">Admin Girişi</div>
                            <small class="text-muted">Yönetim için</small>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="error-details mt-4">
                <h6><i class="bi bi-info-circle me-2"></i>Hata Detayları</h6>
                <p><strong>Hata Kodu:</strong> 401 - Unauthorized</p>
                <p><strong>Zaman:</strong> {{ now()->format('d.m.Y H:i:s') }}</p>
                <p><strong>IP Adresi:</strong> {{ request()->ip() }}</p>
                <p><strong>Sayfa:</strong> {{ request()->url() }}</p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
