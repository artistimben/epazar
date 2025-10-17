

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('page-description', 'Sistem genelinde önemli metrikleri ve istatistikleri görüntüleyin'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- İstatistik Kartları -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Toplam Kullanıcı
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e(number_format($stats['total_users'] ?? 0)); ?></div>
                            <div class="text-success text-xs">
                                <i class="bi bi-arrow-up"></i> +12.5%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Toplam Ürün
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e(number_format($stats['total_products'] ?? 0)); ?></div>
                            <div class="text-success text-xs">
                                <i class="bi bi-arrow-up"></i> +8.3%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-box text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Bu Ay Sipariş
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e(number_format($stats['total_orders'] ?? 0)); ?></div>
                            <div class="text-success text-xs">
                                <i class="bi bi-arrow-up"></i> +15.2%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cart-check text-info" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Bu Ay Gelir
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₺<?php echo e(number_format($stats['total_revenue'] ?? 0, 0)); ?></div>
                            <div class="text-success text-xs">
                                <i class="bi bi-arrow-up"></i> +22.1%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-currency-dollar text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik ve Tablolar -->
    <div class="row">
        <!-- Satış Grafiği -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Satış Grafiği (Son 7 Gün)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <div class="text-center py-5">
                            <i class="bi bi-graph-up text-primary" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">Grafik verileri burada görüntülenecek</p>
                            <small class="text-muted">Chart.js veya başka bir grafik kütüphanesi entegre edilebilir</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Son Siparişler -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Son Siparişler</h6>
                    <a href="#" class="btn btn-sm btn-primary">Tümü →</a>
                </div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $recentOrders->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-grow-1">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    #ORD-<?php echo e(str_pad($order->id, 3, '0', STR_PAD_LEFT)); ?>

                                </div>
                                <div class="h6 mb-0 font-weight-bold text-gray-800"><?php echo e($order->user_name); ?></div>
                                <div class="text-xs text-muted">₺<?php echo e(number_format($order->total_amount, 2)); ?></div>
                            </div>
                            <div class="text-right">
                                <?php switch($order->status):
                                    case ('pending'): ?>
                                        <span class="badge bg-warning">İşleniyor</span>
                                        <?php break; ?>
                                    <?php case ('processing'): ?>
                                        <span class="badge bg-info">Hazırlanıyor</span>
                                        <?php break; ?>
                                    <?php case ('shipped'): ?>
                                        <span class="badge bg-primary">Kargoda</span>
                                        <?php break; ?>
                                    <?php case ('delivered'): ?>
                                        <span class="badge bg-success">Teslim Edildi</span>
                                        <?php break; ?>
                                    <?php case ('cancelled'): ?>
                                        <span class="badge bg-danger">İptal Edildi</span>
                                        <?php break; ?>
                                    <?php default: ?>
                                        <span class="badge bg-secondary"><?php echo e($order->status); ?></span>
                                <?php endswitch; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-3">
                            <i class="bi bi-cart-x text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">Henüz sipariş bulunmuyor</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Detaylı İstatistikler -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ürün İstatistikleri</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-success"><?php echo e($stats['active_products'] ?? 0); ?></div>
                                <div class="text-xs text-muted">Aktif Ürün</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-warning"><?php echo e($stats['featured_products'] ?? 0); ?></div>
                                <div class="text-xs text-muted">Öne Çıkan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kategori İstatistikleri</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-info"><?php echo e($stats['total_categories'] ?? 0); ?></div>
                                <div class="text-xs text-muted">Toplam Kategori</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-success"><?php echo e($stats['active_categories'] ?? 0); ?></div>
                                <div class="text-xs text-muted">Aktif Kategori</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.text-xs {
    font-size: 0.7rem;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.font-weight-bold {
    font-weight: 700 !important;
}

.font-weight-bolder {
    font-weight: 800 !important;
}

.text-uppercase {
    text-transform: uppercase !important;
}

.chart-area {
    position: relative;
    height: 10rem;
    width: 100%;
}
</style>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>