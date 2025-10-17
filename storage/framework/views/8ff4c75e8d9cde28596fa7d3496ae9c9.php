

<?php $__env->startSection('title', 'Satıcı Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Satıcı Yönetimi</h2>
            <p class="text-muted mb-0">Satıcıları düzenleyin ve yönetin</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Satıcı</h6>
                            <h3 class="mb-0"><?php echo e($vendors->total()); ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-building fs-1"></i>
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
                            <h6 class="card-title">Aktif Satıcı</h6>
                            <h3 class="mb-0"><?php echo e($vendors->where('status', 'active')->count()); ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle fs-1"></i>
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
                            <h6 class="card-title">Bekleyen Onay</h6>
                            <h3 class="mb-0">0</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-clock fs-1"></i>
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
                            <h6 class="card-title">Premium Satıcı</h6>
                            <h3 class="mb-0">0</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-star fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.vendors')); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Arama</label>
                        <input type="text" name="search" class="form-control" placeholder="İşletme adı, email..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Durum</label>
                        <select name="status" class="form-select">
                            <option value="">Tümü</option>
                            <option value="1" <?php echo e(request('status') == '1' ? 'selected' : ''); ?>>Aktif</option>
                            <option value="0" <?php echo e(request('status') == '0' ? 'selected' : ''); ?>>Pasif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="">Tümü</option>
                            <option value="electronics" <?php echo e(request('category') == 'electronics' ? 'selected' : ''); ?>>Elektronik</option>
                            <option value="fashion" <?php echo e(request('category') == 'fashion' ? 'selected' : ''); ?>>Moda</option>
                            <option value="home" <?php echo e(request('category') == 'home' ? 'selected' : ''); ?>>Ev & Yaşam</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Filtrele
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Vendors Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Satıcı Listesi</h5>
            <button type="button" class="btn btn-primary" onclick="addVendor()">
                <i class="bi bi-plus"></i> Yeni Satıcı
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>İşletme</th>
                            <th>İletişim</th>
                            <th>Kategori</th>
                            <th>Kayıt Tarihi</th>
                            <th>Durum</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($vendor->id); ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <div>
                                        <strong><?php echo e($vendor->business_name ?? 'İşletme Adı Yok'); ?></strong>
                                        <br><small class="text-muted"><?php echo e($vendor->user->name ?? 'Sahip Adı Yok'); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?php echo e($vendor->business_email ?? '-'); ?></strong>
                                    <br><small class="text-muted"><?php echo e($vendor->business_phone ?? '-'); ?></small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info"><?php echo e($vendor->category ?? 'Genel'); ?></span>
                            </td>
                            <td><?php echo e($vendor->created_at ? \Carbon\Carbon::parse($vendor->created_at)->format('d.m.Y H:i') : '-'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($vendor->status == 'active' ? 'success' : 'danger'); ?>">
                                    <?php echo e($vendor->status == 'active' ? 'Aktif' : 'Pasif'); ?>

                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewVendor(<?php echo e($vendor->id); ?>)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="editVendor(<?php echo e($vendor->id); ?>)">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteVendor(<?php echo e($vendor->id); ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Satıcı bulunamadı</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if($vendors->hasPages()): ?>
                <div class="d-flex justify-content-center mt-4">
                    <?php echo e($vendors->appends(request()->query())->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function viewVendor(id) {
        alert('Satıcı detayları yakında eklenecek. ID: ' + id);
    }

    function editVendor(id) {
        alert('Satıcı düzenleme yakında eklenecek. ID: ' + id);
    }

    function deleteVendor(id) {
        if (confirm('Bu satıcıyı silmek istediğinizden emin misiniz?')) {
            alert('Satıcı silme yakında eklenecek. ID: ' + id);
        }
    }

    function addVendor() {
        alert('Yeni satıcı ekleme yakında eklenecek.');
    }
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/vendors/index.blade.php ENDPATH**/ ?>