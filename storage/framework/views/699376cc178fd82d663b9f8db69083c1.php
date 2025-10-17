

<?php $__env->startSection('title', 'Sipariş Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-cart-check me-2"></i>Sipariş Yönetimi
    </h2>
    <div class="btn-group">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-download me-1"></i>Dışa Aktar
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Excel</a></li>
            <li><a class="dropdown-item" href="#">PDF</a></li>
        </ul>
    </div>
</div>

<!-- Order Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Sipariş</h6>
                        <h4 class="mb-0"><?php echo e($orders->total()); ?></h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cart3 fs-1"></i>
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
                        <h6 class="card-title">Bekleyen</h6>
                        <h4 class="mb-0"><?php echo e($orders->where('status', 'pending')->count()); ?></h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-clock fs-1"></i>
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
                        <h6 class="card-title">Tamamlanan</h6>
                        <h4 class="mb-0"><?php echo e($orders->where('status', 'completed')->count()); ?></h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">İptal Edilen</h6>
                        <h4 class="mb-0"><?php echo e($orders->where('status', 'cancelled')->count()); ?></h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-x-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('vendor.orders')); ?>" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Sipariş Ara</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="<?php echo e(request('search')); ?>" placeholder="Sipariş no, müşteri...">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Durum</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tümü</option>
                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Bekleyen</option>
                    <option value="processing" <?php echo e(request('status') == 'processing' ? 'selected' : ''); ?>>İşleniyor</option>
                    <option value="shipped" <?php echo e(request('status') == 'shipped' ? 'selected' : ''); ?>>Kargoda</option>
                    <option value="delivered" <?php echo e(request('status') == 'delivered' ? 'selected' : ''); ?>>Teslim Edildi</option>
                    <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>İptal Edildi</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label">Başlangıç Tarihi</label>
                <input type="date" class="form-control" id="date_from" name="date_from" 
                       value="<?php echo e(request('date_from')); ?>">
            </div>
            <div class="col-md-2">
                <label for="date_to" class="form-label">Bitiş Tarihi</label>
                <input type="date" class="form-control" id="date_to" name="date_to" 
                       value="<?php echo e(request('date_to')); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="<?php echo e(route('vendor.orders')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Siparişler (<?php echo e($orders->total()); ?> sipariş)</h5>
    </div>
    <div class="card-body p-0">
        <?php if($orders->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Sipariş No</th>
                            <th>Müşteri</th>
                            <th>Ürünler</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th width="120">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <strong>#<?php echo e($order->order_number ?? $order->id); ?></strong>
                            </td>
                            <td>
                                <div>
                                    <strong><?php echo e($order->customer_name ?? 'Bilinmiyor'); ?></strong>
                                    <?php if(isset($order->customer_email)): ?>
                                        <br><small class="text-muted"><?php echo e($order->customer_email); ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?php echo e($order->product_name ?? 'Ürün Bulunamadı'); ?></strong>
                                    <br><small class="text-muted">Miktar: <?php echo e($order->quantity ?? 1); ?></small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?php echo e(number_format($order->item_price * ($order->quantity ?? 1), 0, ',', '.')); ?> ₺</strong>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?php echo e($order->status == 'pending' ? 'bg-warning' : 
                                                     ($order->status == 'completed' ? 'bg-success' : 
                                                     ($order->status == 'cancelled' ? 'bg-danger' : 'bg-info'))); ?>">
                                    <?php switch($order->status):
                                        case ('pending'): ?> Bekleyen <?php break; ?>
                                        <?php case ('processing'): ?> İşleniyor <?php break; ?>
                                        <?php case ('shipped'): ?> Kargoda <?php break; ?>
                                        <?php case ('delivered'): ?> Teslim Edildi <?php break; ?>
                                        <?php case ('cancelled'): ?> İptal Edildi <?php break; ?>
                                        <?php default: ?> <?php echo e(ucfirst($order->status)); ?>

                                    <?php endswitch; ?>
                                </span>
                            </td>
                            <td>
                                <small><?php echo e($order->created_at ? $order->created_at->format('d.m.Y H:i') : 'Bilinmiyor'); ?></small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary" 
                                            data-bs-toggle="modal" data-bs-target="#orderModal<?php echo e($order->id); ?>" title="Detay">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <?php if($order->status == 'pending'): ?>
                                        <button type="button" class="btn btn-outline-success" 
                                                onclick="updateOrderStatus(<?php echo e($order->id); ?>, 'processing')" title="Onayla">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if(in_array($order->status, ['pending', 'processing'])): ?>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="updateOrderStatus(<?php echo e($order->id); ?>, 'cancelled')" title="İptal Et">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>

                        <!-- Order Detail Modal -->
                        <div class="modal fade" id="orderModal<?php echo e($order->id); ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Sipariş Detayı #<?php echo e($order->order_number ?? $order->id); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Müşteri Bilgileri</h6>
                                                <p><strong>Ad:</strong> <?php echo e($order->customer_name ?? 'Bilinmiyor'); ?></p>
                                                <?php if(isset($order->customer_email)): ?>
                                                    <p><strong>E-posta:</strong> <?php echo e($order->customer_email); ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Sipariş Bilgileri</h6>
                                                <p><strong>Durum:</strong> 
                                                    <span class="badge <?php echo e($order->status == 'pending' ? 'bg-warning' : 
                                                                         ($order->status == 'completed' ? 'bg-success' : 
                                                                         ($order->status == 'cancelled' ? 'bg-danger' : 'bg-info'))); ?>">
                                                        <?php switch($order->status):
                                                            case ('pending'): ?> Bekleyen <?php break; ?>
                                                            <?php case ('processing'): ?> İşleniyor <?php break; ?>
                                                            <?php case ('shipped'): ?> Kargoda <?php break; ?>
                                                            <?php case ('delivered'): ?> Teslim Edildi <?php break; ?>
                                                            <?php case ('cancelled'): ?> İptal Edildi <?php break; ?>
                                                            <?php default: ?> <?php echo e(ucfirst($order->status)); ?>

                                                        <?php endswitch; ?>
                                                    </span>
                                                </p>
                                                <p><strong>Tarih:</strong> <?php echo e($order->created_at ? $order->created_at->format('d.m.Y H:i') : 'Bilinmiyor'); ?></p>
                                            </div>
                                        </div>
                                        <hr>
                                        <h6>Ürün Bilgileri</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Ürün</th>
                                                        <th>Miktar</th>
                                                        <th>Birim Fiyat</th>
                                                        <th>Toplam</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><?php echo e($order->product_name ?? 'Ürün Bulunamadı'); ?></td>
                                                        <td><?php echo e($order->quantity ?? 1); ?></td>
                                                        <td><?php echo e(number_format($order->item_price, 0, ',', '.')); ?> ₺</td>
                                                        <td><?php echo e(number_format($order->item_price * ($order->quantity ?? 1), 0, ',', '.')); ?> ₺</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                                        <?php if($order->status == 'pending'): ?>
                                            <button type="button" class="btn btn-success" 
                                                    onclick="updateOrderStatus(<?php echo e($order->id); ?>, 'processing')">
                                                Siparişi Onayla
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="card-footer">
                <?php echo e($orders->links()); ?>

            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">Henüz sipariş bulunmuyor</h4>
                <p class="text-muted">Müşterileriniz ürünlerinizi satın aldığında siparişler burada görünecek.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function updateOrderStatus(orderId, status) {
    if (confirm('Sipariş durumunu güncellemek istediğinizden emin misiniz?')) {
        fetch(`/satici/orders/${orderId}/status`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Hata: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu');
        });
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/orders/index.blade.php ENDPATH**/ ?>