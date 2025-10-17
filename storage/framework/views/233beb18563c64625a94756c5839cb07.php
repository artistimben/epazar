

<?php $__env->startSection('title', 'Kullanıcı Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Kullanıcı Yönetimi</h2>
            <p class="text-muted mb-0">Kullanıcıları düzenleyin ve yönetin</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Kullanıcı</h6>
                            <h3 class="mb-0"><?php echo e($users->total()); ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-people fs-1"></i>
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
                            <h6 class="card-title">Aktif Kullanıcı</h6>
                            <h3 class="mb-0"><?php echo e($users->where('is_active', true)->count()); ?></h3>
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
                            <h6 class="card-title">Yeni Kayıtlar</h6>
                            <h3 class="mb-0"><?php echo e($users->where('created_at', '>=', now()->subDays(7))->count()); ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-person-plus fs-1"></i>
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
                            <h6 class="card-title">Premium Üyeler</h6>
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
            <form method="GET" action="<?php echo e(route('admin.users')); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Arama</label>
                        <input type="text" name="search" class="form-control" placeholder="Ad, email..." value="<?php echo e(request('search')); ?>">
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
                        <label class="form-label">Kayıt Tarihi</label>
                        <select name="date_filter" class="form-select">
                            <option value="">Tümü</option>
                            <option value="today" <?php echo e(request('date_filter') == 'today' ? 'selected' : ''); ?>>Bugün</option>
                            <option value="week" <?php echo e(request('date_filter') == 'week' ? 'selected' : ''); ?>>Bu Hafta</option>
                            <option value="month" <?php echo e(request('date_filter') == 'month' ? 'selected' : ''); ?>>Bu Ay</option>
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

    <!-- Users Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kullanıcı Listesi</h5>
            <button type="button" class="btn btn-primary" onclick="addUser()">
                <i class="bi bi-plus"></i> Yeni Kullanıcı
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kullanıcı</th>
                            <th>Email</th>
                            <th>Telefon</th>
                            <th>Kayıt Tarihi</th>
                            <th>Durum</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($user->id); ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        <?php echo e(substr($user->name ?? $user->email, 0, 1)); ?>

                                    </div>
                                    <div>
                                        <strong><?php echo e($user->name ?? 'Ad Yok'); ?></strong>
                                        <br><small class="text-muted">ID: <?php echo e($user->id); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo e($user->email); ?></td>
                            <td><?php echo e($user->phone ?? '-'); ?></td>
                            <td><?php echo e($user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('d.m.Y H:i') : '-'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($user->is_active ? 'success' : 'danger'); ?>">
                                    <?php echo e($user->is_active ? 'Aktif' : 'Pasif'); ?>

                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewUser(<?php echo e($user->id); ?>)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="editUser(<?php echo e($user->id); ?>)">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteUser(<?php echo e($user->id); ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Kullanıcı bulunamadı</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if($users->hasPages()): ?>
                <div class="d-flex justify-content-center mt-4">
                    <?php echo e($users->appends(request()->query())->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function viewUser(id) {
        alert('Kullanıcı detayları yakında eklenecek. ID: ' + id);
    }

    function editUser(id) {
        alert('Kullanıcı düzenleme yakında eklenecek. ID: ' + id);
    }

    function deleteUser(id) {
        if (confirm('Bu kullanıcıyı silmek istediğinizden emin misiniz?')) {
            alert('Kullanıcı silme yakında eklenecek. ID: ' + id);
        }
    }

    function addUser() {
        alert('Yeni kullanıcı ekleme yakında eklenecek.');
    }
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/users/index.blade.php ENDPATH**/ ?>