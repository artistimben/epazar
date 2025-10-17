<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erişim Reddedildi - <?php echo e(config('app.name')); ?></title>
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
            color: #dc3545;
            margin-bottom: 30px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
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
        
        .error-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
            text-align: left;
        }
        
        .error-details h6 {
            color: var(--text-color);
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .error-details p {
            color: #666;
            font-size: 0.9rem;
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
                <i class="bi bi-shield-exclamation"></i>
            </div>
            
            <h1 class="error-title">Erişim Reddedildi</h1>
            
            <p class="error-message">
                <?php if(isset($error_message)): ?>
                    <?php echo e($error_message); ?>

                <?php else: ?>
                    Bu sayfaya erişim yetkiniz bulunmuyor. Lütfen yetkili bir hesap ile giriş yapın veya ana sayfaya dönün.
                <?php endif; ?>
            </p>
            
            <div class="error-actions">
                <a href="<?php echo e(url('/')); ?>" class="btn btn-custom btn-primary-custom">
                    <i class="bi bi-house-door me-2"></i>Ana Sayfa
                </a>
                
                <?php if(auth()->check()): ?>
                    <?php if(auth()->user()->role === 'admin'): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-custom btn-secondary-custom">
                            <i class="bi bi-speedometer2 me-2"></i>Admin Panel
                        </a>
                    <?php elseif(auth()->user()->role === 'vendor'): ?>
                        <a href="<?php echo e(route('vendor.dashboard')); ?>" class="btn btn-custom btn-secondary-custom">
                            <i class="bi bi-shop me-2"></i>Satıcı Panel
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(url('/musteri')); ?>" class="btn btn-custom btn-secondary-custom">
                            <i class="bi bi-person me-2"></i>Müşteri Panel
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('customer.login')); ?>" class="btn btn-custom btn-secondary-custom">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="error-details">
                <h6><i class="bi bi-info-circle me-2"></i>Hata Detayları</h6>
                <p><strong>Hata Kodu:</strong> 403 - Forbidden</p>
                <p><strong>Zaman:</strong> <?php echo e(now()->format('d.m.Y H:i:s')); ?></p>
                <p><strong>IP Adresi:</strong> <?php echo e(request()->ip()); ?></p>
                <?php if(auth()->check()): ?>
                    <p><strong>Kullanıcı:</strong> <?php echo e(auth()->user()->email); ?></p>
                    <p><strong>Rol:</strong> <?php echo e(auth()->user()->role); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ticaret\resources\views/errors/403.blade.php ENDPATH**/ ?>