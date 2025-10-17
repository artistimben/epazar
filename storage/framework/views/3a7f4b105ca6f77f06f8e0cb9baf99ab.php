

<?php $__env->startSection('title', 'Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Analytics Dashboard</h2>
            <p class="text-muted">Satış performansınızı ve trendlerinizi takip edin</p>
        </div>
        <div class="d-flex gap-2">
            <select class="form-select" style="width: auto;">
                <option value="7">Son 7 Gün</option>
                <option value="30" selected>Son 30 Gün</option>
                <option value="90">Son 3 Ay</option>
                <option value="365">Son 1 Yıl</option>
            </select>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Satış</h6>
                            <h4 class="mb-0">
                                ₺<?php echo e(number_format($analytics['salesData']->sum('total'), 2)); ?>

                            </h4>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-currency-dollar fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Sipariş</h6>
                            <h4 class="mb-0"><?php echo e($analytics['salesData']->count()); ?></h4>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-cart-check fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">En Çok Satan Ürün</h6>
                            <h5 class="mb-0">
                                <?php echo e($analytics['topProducts']->first()->name ?? 'N/A'); ?>

                            </h5>
                            <small><?php echo e($analytics['topProducts']->first()->total_sold ?? 0); ?> adet</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-trophy fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Ortalama Sipariş</h6>
                            <h4 class="mb-0">
                                ₺<?php echo e($analytics['salesData']->count() > 0 ? number_format($analytics['salesData']->avg('total'), 2) : '0.00'); ?>

                            </h4>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-graph-up fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Sales Chart -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Günlük Satış Trendi</h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Revenue Chart -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Aylık Gelir</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products Table -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">En Çok Satan Ürünler</h5>
                </div>
                <div class="card-body">
                    <?php if($analytics['topProducts']->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Ürün Adı</th>
                                        <th>Satılan Miktar</th>
                                        <th>Toplam Gelir</th>
                                        <th>Ortalama Fiyat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $analytics['topProducts']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e($product->name); ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary"><?php echo e($product->total_sold); ?> adet</span>
                                            </td>
                                            <td>
                                                <strong>₺<?php echo e(number_format($product->total_revenue, 2)); ?></strong>
                                            </td>
                                            <td>
                                                ₺<?php echo e($product->total_sold > 0 ? number_format($product->total_revenue / $product->total_sold, 2) : '0.00'); ?>

                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-graph-down fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Henüz satış verisi bulunmuyor</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Monthly Revenue -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Son 12 Ay Gelir</h5>
                </div>
                <div class="card-body">
                    <?php if($analytics['monthlyRevenue']->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Ay/Yıl</th>
                                        <th>Gelir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $analytics['monthlyRevenue']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($month->year); ?>/<?php echo e(str_pad($month->month, 2, '0', STR_PAD_LEFT)); ?></td>
                                            <td><strong>₺<?php echo e(number_format($month->total, 2)); ?></strong></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Henüz aylık veri bulunmuyor</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart
    const salesData = <?php echo json_encode($analytics['salesData'], 15, 512) ?>;
    const salesLabels = salesData.map(item => item.date);
    const salesValues = salesData.map(item => parseFloat(item.total));

    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: salesLabels,
            datasets: [{
                label: 'Günlük Satış (₺)',
                data: salesValues,
                borderColor: '#f97316',
                backgroundColor: 'rgba(249, 115, 22, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₺' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Revenue Chart
    const monthlyData = <?php echo json_encode($analytics['monthlyRevenue'], 15, 512) ?>;
    const revenueLabels = monthlyData.map(item => item.year + '/' + String(item.month).padStart(2, '0'));
    const revenueValues = monthlyData.map(item => parseFloat(item.total));

    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: revenueLabels,
            datasets: [{
                label: 'Aylık Gelir (₺)',
                data: revenueValues,
                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                borderColor: '#10b981',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₺' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/analytics.blade.php ENDPATH**/ ?>