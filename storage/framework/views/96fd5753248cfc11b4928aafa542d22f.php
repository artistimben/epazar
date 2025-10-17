<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oturum Süresi Doldu - <?php echo e(config('app.name')); ?></title>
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
            color: #fd7e14;
            margin-bottom: 30px;
            animation: rotate 2s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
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
        
        .session-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
            text-align: left;
        }
        
        .session-info h6 {
            color: #856404;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .session-info p {
            color: #856404;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        
        .session-info ul {
            color: #856404;
            font-size: 0.9rem;
            margin-bottom: 0;
            padding-left: 20px;
        }
        
        .session-info li {
            margin-bottom: 5px;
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
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-card">
            <div class="error-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            
            <h1 class="error-title">Oturum Süresi Doldu</h1>
            
            <p class="error-message">
                Güvenlik nedeniyle oturumunuzun süresi dolmuştur. Lütfen tekrar giriş yapın.
            </p>
            
            <div class="error-actions">
                <a href="<?php echo e(url('/')); ?>" class="btn btn-custom btn-primary-custom">
                    <i class="bi bi-house-door me-2"></i>Ana Sayfa
                </a>
                
                <button onclick="location.reload()" class="btn btn-custom btn-secondary-custom">
                    <i class="bi bi-arrow-clockwise me-2"></i>Sayfayı Yenile
                </button>
            </div>
            
            <div class="session-info">
                <h6><i class="bi bi-exclamation-triangle me-2"></i>Oturum Bilgileri</h6>
                <p><strong>Hata Kodu:</strong> 419 - Page Expired</p>
                <p><strong>Zaman:</strong> <?php echo e(now()->format('d.m.Y H:i:s')); ?></p>
                <p><strong>IP Adresi:</strong> <?php echo e(request()->ip()); ?></p>
                <p><strong>Neden:</strong> CSRF token süresi doldu veya geçersiz</p>
                
                <h6 class="mt-3">Çözüm Önerileri:</h6>
                <ul>
                    <li>Sayfayı yenileyin ve tekrar deneyin</li>
                    <li>Uzun süre beklediyseniz tekrar giriş yapın</li>
                    <li>Tarayıcınızın çerezlerini temizleyin</li>
                    <li>Farklı bir tarayıcı deneyin</li>
                </ul>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto refresh after 30 seconds
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ticaret\resources\views/errors/419.blade.php ENDPATH**/ ?>