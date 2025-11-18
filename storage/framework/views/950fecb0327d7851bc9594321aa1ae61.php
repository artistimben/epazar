

<?php $__env->startSection('title', 'Site Ayarları'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Site Ayarları</h2>
            <p class="text-muted mb-0">Platform genel ayarlarını yönetin</p>
        </div>
    </div>

    <form id="settingsForm" action="<?php echo e(route('admin.updateSettings')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        
        <!-- Debug: Current route -->
        <input type="hidden" name="debug_route" value="<?php echo e(route('admin.updateSettings')); ?>">
        <input type="hidden" name="test_field" value="test_value">

        <!-- General Settings -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Genel Ayarlar</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="site_name" class="form-label">Site Adı</label>
                                    <input type="text" class="form-control" id="site_name" name="site_name" 
                                           value="<?php echo e($site_name ?? 'Boztech Epazar'); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="site_url" class="form-label">Site URL</label>
                                    <input type="url" class="form-control" id="site_url" name="site_url" 
                                           value="<?php echo e($site_url ?? 'http://localhost:8000'); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="admin_email" class="form-label">Admin E-posta</label>
                            <input type="email" class="form-control" id="admin_email" name="admin_email" 
                                   value="<?php echo e($admin_email ?? 'admin@ticaret.com'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="site_description" class="form-label">Site Açıklaması</label>
                            <textarea class="form-control" id="site_description" name="site_description" rows="3"><?php echo e($site_description ?? 'Modern e-ticaret platformu'); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Financial Settings -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Finansal Ayarlar</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="currency" class="form-label">Para Birimi</label>
                                    <select class="form-select" id="currency" name="currency">
                                        <option value="TRY" <?php echo e(($currency ?? 'TRY') == 'TRY' ? 'selected' : ''); ?>>Türk Lirası (₺)</option>
                                        <option value="USD" <?php echo e(($currency ?? 'TRY') == 'USD' ? 'selected' : ''); ?>>Amerikan Doları ($)</option>
                                        <option value="EUR" <?php echo e(($currency ?? 'TRY') == 'EUR' ? 'selected' : ''); ?>>Euro (€)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tax_rate" class="form-label">KDV Oranı (%)</label>
                                    <input type="number" class="form-control" id="tax_rate" name="tax_rate" 
                                           value="<?php echo e($tax_rate ?? '18'); ?>" step="0.01" min="0" max="100">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="shipping_cost" class="form-label">Kargo Ücreti (₺)</label>
                                    <input type="number" class="form-control" id="shipping_cost" name="shipping_cost" 
                                           value="<?php echo e($shipping_cost ?? '25'); ?>" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="free_shipping_limit" class="form-label">Ücretsiz Kargo Limiti (₺)</label>
                                    <input type="number" class="form-control" id="free_shipping_limit" name="free_shipping_limit" 
                                           value="<?php echo e($free_shipping_limit ?? '150'); ?>" step="0.01" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="commission_rate" class="form-label">Platform Komisyon Oranı (%)</label>
                            <input type="number" class="form-control" id="commission_rate" name="commission_rate" 
                                   value="<?php echo e($commission_rate ?? '5'); ?>" step="0.01" min="0" max="50">
                            <div class="form-text">Satıcılardan alınan komisyon oranı</div>
                        </div>
                    </div>
                </div>

                <!-- File Upload Settings -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Dosya Yükleme Ayarları</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="max_upload_size" class="form-label">Maksimum Dosya Boyutu (MB)</label>
                                    <input type="number" class="form-control" id="max_upload_size" name="max_upload_size" 
                                           value="<?php echo e($max_upload_size ?? '10'); ?>" min="1" max="100">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="allowed_file_types" class="form-label">İzin Verilen Dosya Türleri</label>
                                    <input type="text" class="form-control" id="allowed_file_types" name="allowed_file_types" 
                                           value="<?php echo e($allowed_file_types ?? 'jpg,jpeg,png,gif,pdf'); ?>">
                                    <div class="form-text">Virgülle ayırın: jpg,png,pdf</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Settings -->
            <div class="col-md-4">
                <!-- System Status -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Sistem Durumu</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Veritabanı</span>
                            <span class="badge bg-success">Çalışıyor</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Cache</span>
                            <span class="badge bg-success">Aktif</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Storage</span>
                            <span class="badge bg-success">Yazılabilir</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>SSL</span>
                            <span class="badge bg-warning">HTTP</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Hızlı İşlemler</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="clearCache()">
                                <i class="bi bi-trash"></i> Cache Temizle
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-sm" onclick="backupDatabase()">
                                <i class="bi bi-download"></i> Veritabanı Yedekle
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm" onclick="viewLogs()">
                                <i class="bi bi-file-text"></i> Log Dosyaları
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="systemInfo()">
                                <i class="bi bi-info-circle"></i> Sistem Bilgisi
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Security Settings -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Güvenlik Ayarları</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" 
                                   <?php echo e(($maintenance_mode ?? false) ? 'checked' : ''); ?>>
                            <label class="form-check-label" for="maintenance_mode">
                                Bakım Modu
                            </label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="registration_enabled" name="registration_enabled" 
                                   <?php echo e(($registration_enabled ?? true) ? 'checked' : ''); ?>>
                            <label class="form-check-label" for="registration_enabled">
                                Yeni Kayıt
                            </label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="email_verification" name="email_verification" 
                                   <?php echo e(($email_verification ?? true) ? 'checked' : ''); ?>>
                            <label class="form-check-label" for="email_verification">
                                E-posta Doğrulama
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Submit Button -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-end">
                    <a href="javascript:void(0)" class="btn btn-success btn-lg" onclick="saveSettingsManually()">
                        <i class="bi bi-check-lg"></i> Ayarları Kaydet
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function saveSettingsManually() {
        // Get all form data
        const formData = {
            site_name: document.getElementById('site_name').value,
            site_url: document.getElementById('site_url').value,
            admin_email: document.getElementById('admin_email').value,
            site_description: document.getElementById('site_description').value,
            currency: document.getElementById('currency').value,
            tax_rate: document.getElementById('tax_rate').value,
            shipping_cost: document.getElementById('shipping_cost').value,
            free_shipping_limit: document.getElementById('free_shipping_limit').value,
            commission_rate: document.getElementById('commission_rate').value,
            max_upload_size: document.getElementById('max_upload_size').value,
            allowed_file_types: document.getElementById('allowed_file_types').value,
            maintenance_mode: document.getElementById('maintenance_mode').checked ? 'on' : 'off',
            registration_enabled: document.getElementById('registration_enabled').checked ? 'on' : 'off',
            email_verification: document.getElementById('email_verification').checked ? 'on' : 'off',
            test_field: 'manual_save'
        };
        
        console.log('Saving all settings:', formData);
        
        // Send AJAX request
        fetch('<?php echo e(route("admin.testUpdate")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            console.log('Response:', data);
            alert('Ayarlar kaydedildi: ' + data.message);
            
            // Clear cache
            fetch('/admin/clear-cache', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            }).then(() => {
                console.log('Cache cleared');
                location.reload();
            });
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Hata oluştu: ' + error);
        });
    }

    function clearCache() {
        if (confirm('Cache temizlenecek. Devam etmek istiyor musunuz?')) {
            fetch('/admin/clear-cache', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message || 'Cache temizlendi!');
                location.reload();
            })
            .catch(error => {
                alert('Cache temizlenirken hata oluştu!');
            });
        }
    }

    function backupDatabase() {
        alert('Veritabanı yedekleme özelliği yakında eklenecek.');
    }

    function viewLogs() {
        window.open('/admin/logs', '_blank');
    }

    function systemInfo() {
        alert('Sistem bilgisi özelliği yakında eklenecek.');
    }

    // Auto-save draft every 30 seconds
    setInterval(function() {
        const formData = new FormData(document.getElementById('settingsForm'));
        // Could implement auto-save functionality here
    }, 30000);
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/settings.blade.php ENDPATH**/ ?>