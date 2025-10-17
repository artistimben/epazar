

<?php $__env->startSection('title', 'Stok Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Stok Yönetimi</h2>
            <p class="text-muted">Ürün stoklarınızı takip edin ve güncelleyin</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bulkUpdateModal">
                <i class="bi bi-arrow-clockwise me-2"></i>Toplu Güncelle
            </button>
            <button type="button" class="btn btn-primary" onclick="exportInventory()">
                <i class="bi bi-download me-2"></i>Excel'e Aktar
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Ürün</h6>
                            <h4 class="mb-0"><?php echo e($products->count()); ?></h4>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-box fs-1 opacity-50"></i>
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
                            <h6 class="card-title">Aktif Ürün</h6>
                            <h4 class="mb-0"><?php echo e($products->where('is_active', 1)->count()); ?></h4>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle fs-1 opacity-50"></i>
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
                            <h6 class="card-title">Düşük Stok</h6>
                            <h4 class="mb-0"><?php echo e($products->where('stock_quantity', '<=', 10)->count()); ?></h4>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-exclamation-triangle fs-1 opacity-50"></i>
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
                            <h6 class="card-title">Stokta Yok</h6>
                            <h4 class="mb-0"><?php echo e($products->where('stock_quantity', 0)->count()); ?></h4>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-x-circle fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label for="statusFilter" class="form-label">Durum</label>
                    <select class="form-select" id="statusFilter" onchange="filterTable()">
                        <option value="">Tümü</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Pasif</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="stockFilter" class="form-label">Stok Durumu</label>
                    <select class="form-select" id="stockFilter" onchange="filterTable()">
                        <option value="">Tümü</option>
                        <option value="low">Düşük Stok (≤10)</option>
                        <option value="out">Stokta Yok</option>
                        <option value="good">İyi Stok (>10)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="searchInput" class="form-label">Arama</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Ürün adı veya SKU..." onkeyup="filterTable()">
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Ürün Stokları</h5>
        </div>
        <div class="card-body">
            <form id="inventoryForm" action="<?php echo e(route('vendor.inventory.update')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="table-responsive">
                    <table class="table table-hover" id="inventoryTable">
                        <thead>
                            <tr>
                                <th>Ürün Adı</th>
                                <th>SKU</th>
                                <th>Mevcut Stok</th>
                                <th>Yeni Stok</th>
                                <th>Fiyat</th>
                                <th>Durum</th>
                                <th>Stok Durumu</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr data-status="<?php echo e($product->is_active ? 'active' : 'inactive'); ?>" 
                                    data-stock="<?php echo e($product->stock_quantity <= 10 ? ($product->stock_quantity == 0 ? 'out' : 'low') : 'good'); ?>">
                                    <td>
                                        <strong><?php echo e($product->name); ?></strong>
                                    </td>
                                    <td>
                                        <code><?php echo e($product->sku); ?></code>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo e($product->stock_quantity == 0 ? 'danger' : ($product->stock_quantity <= 10 ? 'warning' : 'success')); ?>">
                                            <?php echo e($product->stock_quantity); ?> adet
                                        </span>
                                    </td>
                                    <td>
                                        <input type="number" 
                                               class="form-control form-control-sm stock-input" 
                                               name="products[<?php echo e($product->id); ?>][stock_quantity]" 
                                               value="<?php echo e($product->stock_quantity); ?>" 
                                               min="0" 
                                               style="width: 100px;">
                                        <input type="hidden" name="products[<?php echo e($product->id); ?>][id]" value="<?php echo e($product->id); ?>">
                                    </td>
                                    <td>
                                        <strong>₺<?php echo e(number_format($product->price, 2)); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo e($product->is_active ? 'success' : 'secondary'); ?>">
                                            <?php echo e($product->is_active ? 'Aktif' : 'Pasif'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <?php if($product->stock_quantity == 0): ?>
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle me-1"></i>Stokta Yok
                                            </span>
                                        <?php elseif($product->stock_quantity <= 10): ?>
                                            <span class="badge bg-warning">
                                                <i class="bi bi-exclamation-triangle me-1"></i>Düşük Stok
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i>İyi Stok
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" onclick="quickUpdate(<?php echo e($product->id); ?>, '<?php echo e($product->name); ?>')">
                                                <i class="bi bi-arrow-clockwise"></i>
                                            </button>
                                            <a href="<?php echo e(route('vendor.products')); ?>" class="btn btn-outline-info">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>Seçili Stokları Güncelle
                    </button>
                    <button type="button" class="btn btn-secondary ms-2" onclick="resetForm()">
                        <i class="bi bi-arrow-clockwise me-2"></i>Sıfırla
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Update Modal -->
<div class="modal fade" id="bulkUpdateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Toplu Stok Güncelleme</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="bulkUpdateForm">
                    <div class="mb-3">
                        <label class="form-label">Güncelleme Türü</label>
                        <select class="form-select" id="updateType" onchange="toggleBulkOptions()">
                            <option value="set">Belirli Değere Ayarla</option>
                            <option value="add">Mevcut Stoka Ekle</option>
                            <option value="subtract">Mevcut Stoktan Çıkar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" id="bulkLabel">Yeni Stok Miktarı</label>
                        <input type="number" class="form-control" id="bulkValue" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hedef Ürünler</label>
                        <select class="form-select" id="targetProducts">
                            <option value="all">Tüm Ürünler</option>
                            <option value="low">Düşük Stoklu Ürünler</option>
                            <option value="out">Stokta Olmayan Ürünler</option>
                            <option value="active">Sadece Aktif Ürünler</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-success" onclick="applyBulkUpdate()">Güncelle</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize table
    filterTable();
});

function filterTable() {
    const statusFilter = document.getElementById('statusFilter').value;
    const stockFilter = document.getElementById('stockFilter').value;
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    
    const rows = document.querySelectorAll('#inventoryTable tbody tr');
    
    rows.forEach(row => {
        const status = row.getAttribute('data-status');
        const stock = row.getAttribute('data-stock');
        const productName = row.cells[0].textContent.toLowerCase();
        const sku = row.cells[1].textContent.toLowerCase();
        
        let showRow = true;
        
        // Status filter
        if (statusFilter && status !== statusFilter) {
            showRow = false;
        }
        
        // Stock filter
        if (stockFilter && stock !== stockFilter) {
            showRow = false;
        }
        
        // Search filter
        if (searchInput && !productName.includes(searchInput) && !sku.includes(searchInput)) {
            showRow = false;
        }
        
        row.style.display = showRow ? '' : 'none';
    });
}

function toggleBulkOptions() {
    const updateType = document.getElementById('updateType').value;
    const label = document.getElementById('bulkLabel');
    
    switch(updateType) {
        case 'set':
            label.textContent = 'Yeni Stok Miktarı';
            break;
        case 'add':
            label.textContent = 'Eklenecek Miktar';
            break;
        case 'subtract':
            label.textContent = 'Çıkarılacak Miktar';
            break;
    }
}

function applyBulkUpdate() {
    const updateType = document.getElementById('updateType').value;
    const bulkValue = parseInt(document.getElementById('bulkValue').value);
    const targetProducts = document.getElementById('targetProducts').value;
    
    if (!bulkValue || bulkValue < 0) {
        alert('Geçerli bir değer girin!');
        return;
    }
    
    const rows = document.querySelectorAll('#inventoryTable tbody tr');
    let updatedCount = 0;
    
    rows.forEach(row => {
        if (row.style.display === 'none') return;
        
        const status = row.getAttribute('data-status');
        const stock = row.getAttribute('data-stock');
        const currentStock = parseInt(row.cells[2].textContent.match(/\d+/)[0]);
        
        let shouldUpdate = false;
        
        // Check if row matches target criteria
        switch(targetProducts) {
            case 'all':
                shouldUpdate = true;
                break;
            case 'low':
                shouldUpdate = stock === 'low';
                break;
            case 'out':
                shouldUpdate = stock === 'out';
                break;
            case 'active':
                shouldUpdate = status === 'active';
                break;
        }
        
        if (shouldUpdate) {
            const input = row.querySelector('.stock-input');
            let newValue;
            
            switch(updateType) {
                case 'set':
                    newValue = bulkValue;
                    break;
                case 'add':
                    newValue = currentStock + bulkValue;
                    break;
                case 'subtract':
                    newValue = Math.max(0, currentStock - bulkValue);
                    break;
            }
            
            input.value = newValue;
            updatedCount++;
        }
    });
    
    alert(`${updatedCount} ürün güncellendi. Değişiklikleri kaydetmek için "Seçili Stokları Güncelle" butonuna tıklayın.`);
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('bulkUpdateModal'));
    modal.hide();
}

function quickUpdate(productId, productName) {
    const row = document.querySelector(`input[name="products[${productId}][stock_quantity]"]`).closest('tr');
    const input = row.querySelector('.stock-input');
    
    const newValue = prompt(`${productName} için yeni stok miktarını girin:`, input.value);
    
    if (newValue !== null && !isNaN(newValue) && newValue >= 0) {
        input.value = parseInt(newValue);
    }
}

function resetForm() {
    if (confirm('Tüm değişiklikleri sıfırlamak istediğinizden emin misiniz?')) {
        location.reload();
    }
}

function exportInventory() {
    // Simple CSV export
    const rows = document.querySelectorAll('#inventoryTable tbody tr');
    let csvContent = "Ürün Adı,SKU,Mevcut Stok,Fiyat,Durum,Stok Durumu\n";
    
    rows.forEach(row => {
        if (row.style.display === 'none') return;
        
        const name = row.cells[0].textContent.trim();
        const sku = row.cells[1].textContent.trim();
        const stock = row.cells[2].textContent.trim();
        const price = row.cells[4].textContent.trim();
        const status = row.cells[5].textContent.trim();
        const stockStatus = row.cells[6].textContent.trim();
        
        csvContent += `"${name}","${sku}","${stock}","${price}","${status}","${stockStatus}"\n`;
    });
    
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'stok-raporu-' + new Date().toISOString().split('T')[0] + '.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/inventory.blade.php ENDPATH**/ ?>