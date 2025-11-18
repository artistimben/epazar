

<?php $__env->startSection('title', 'Rol Yönetimi'); ?>
<?php $__env->startSection('page-title', 'Rol Yönetimi'); ?>
<?php $__env->startSection('page-description', 'Kullanıcı rollerini görüntüleyin ve yönetin'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-danger">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Admin Kullanıcılar</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['total_admins']); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Satıcılar</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['total_vendors']); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Müşteriler</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['total_customers']); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Toplam Kullanıcı</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['total_users']); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="btn-group">
                <a href="<?php echo e(route('admin.roles.permissions')); ?>" class="btn btn-primary">
                    <i class="bi bi-shield-lock me-1"></i>Yetki Matrisi
                </a>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createAdminModal">
                    <i class="bi bi-person-plus me-1"></i>Yeni Admin Oluştur
                </button>
                <a href="<?php echo e(route('admin.roles.activity')); ?>" class="btn btn-info">
                    <i class="bi bi-clock-history me-1"></i>Aktivite Geçmişi
                </a>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Kullanıcılar ve Rolleri</h6>
        </div>
        <div class="card-body">
            <!-- Search and Filter Form -->
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="İsim veya e-posta ara..." value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">Tüm Roller</option>
                        <option value="admin" <?php echo e(request('role') == 'admin' ? 'selected' : ''); ?>>Admin</option>
                        <option value="vendor" <?php echo e(request('role') == 'vendor' ? 'selected' : ''); ?>>Satıcı</option>
                        <option value="customer" <?php echo e(request('role') == 'customer' ? 'selected' : ''); ?>>Müşteri</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Ara
                    </button>
                    <a href="<?php echo e(route('admin.roles.index')); ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>Sıfırla
                    </a>
                </div>
            </form>

            <!-- Users Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kullanıcı</th>
                            <th>E-posta</th>
                            <th>Mevcut Rol</th>
                            <th>Durum</th>
                            <th>Kayıt Tarihi</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e(substr($user->id, 0, 8)); ?>...</td>
                            <td><?php echo e($user->name); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td>
                                <?php switch($user->role):
                                    case ('admin'): ?>
                                        <span class="badge bg-danger">
                                            <i class="bi bi-shield-fill-check me-1"></i>Admin
                                        </span>
                                        <?php break; ?>
                                    <?php case ('vendor'): ?>
                                        <span class="badge bg-warning">
                                            <i class="bi bi-shop me-1"></i>Satıcı
                                        </span>
                                        <?php break; ?>
                                    <?php case ('customer'): ?>
                                        <span class="badge bg-success">
                                            <i class="bi bi-person me-1"></i>Müşteri
                                        </span>
                                        <?php break; ?>
                                    <?php default: ?>
                                        <span class="badge bg-secondary"><?php echo e($user->role); ?></span>
                                <?php endswitch; ?>
                            </td>
                            <td>
                                <?php if($user->is_active): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Pasif</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e(\Carbon\Carbon::parse($user->created_at)->format('d.m.Y H:i')); ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-primary change-role" 
                                            data-user-id="<?php echo e($user->id); ?>"
                                            data-user-name="<?php echo e($user->name); ?>"
                                            data-current-role="<?php echo e($user->role); ?>"
                                            title="Rol Değiştir">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                    <a href="<?php echo e(route('admin.users.show', $user->id)); ?>" 
                                       class="btn btn-info" title="Detaylar">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Kullanıcı bulunamadı</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                <?php echo e($users->links()); ?>

            </div>
        </div>
    </div>
</div>

<!-- Create Admin Modal -->
<div class="modal fade" id="createAdminModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Yeni Admin Oluştur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createAdminForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">İsim *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-posta *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Şifre *</label>
                        <input type="password" class="form-control" name="password" minlength="8" required>
                        <small class="text-muted">Minimum 8 karakter</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-success">Admin Oluştur</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Change Role Modal -->
<div class="modal fade" id="changeRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rol Değiştir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="changeRoleForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" id="changeRoleUserId" name="user_id">
                <div class="modal-body">
                    <p>Kullanıcı: <strong id="changeRoleUserName"></strong></p>
                    <p>Mevcut Rol: <strong id="changeRoleCurrentRole"></strong></p>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Yeni Rol *</label>
                        <select class="form-select" name="role" required>
                            <option value="">Rol Seçin</option>
                            <option value="admin">Admin</option>
                            <option value="vendor">Satıcı</option>
                            <option value="customer">Müşteri</option>
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Dikkat:</strong> Rol değişikliği kullanıcının erişim yetkilerini değiştirecektir.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Rolü Değiştir</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startSection('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const changeRoleModal = new bootstrap.Modal(document.getElementById('changeRoleModal'));

    // Create admin
    document.getElementById('createAdminForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('<?php echo e(route("admin.roles.create-admin")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Hata: ' + data.error);
            }
        })
        .catch(error => alert('Bir hata oluştu'));
    });

    // Change role button
    document.querySelectorAll('.change-role').forEach(btn => {
        btn.addEventListener('click', function() {
            const userId = this.dataset.userId;
            const userName = this.dataset.userName;
            const currentRole = this.dataset.currentRole;
            
            document.getElementById('changeRoleUserId').value = userId;
            document.getElementById('changeRoleUserName').textContent = userName;
            
            let roleText = currentRole;
            if (currentRole === 'admin') roleText = 'Admin';
            else if (currentRole === 'vendor') roleText = 'Satıcı';
            else if (currentRole === 'customer') roleText = 'Müşteri';
            
            document.getElementById('changeRoleCurrentRole').textContent = roleText;
            
            changeRoleModal.show();
        });
    });

    // Change role form
    document.getElementById('changeRoleForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const userId = document.getElementById('changeRoleUserId').value;
        const formData = new FormData(this);
        
        fetch(`/admin/roles/update/${userId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Hata: ' + data.error);
            }
        })
        .catch(error => alert('Bir hata oluştu'));
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.border-left-danger { border-left: 0.25rem solid #dc3545 !important; }
.text-xs { font-size: 0.7rem; }
.text-gray-800 { color: #5a5c69 !important; }
</style>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>