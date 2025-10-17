

<?php $__env->startSection('title', 'Ana Sayfa Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Ana Sayfa Yönetimi</h2>
            <p class="text-muted mb-0">Ana sayfada görüntülenen içerikleri yönetin</p>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary" onclick="previewHomepage()">
                <i class="bi bi-eye"></i> Önizle
            </button>
            <button type="button" class="btn btn-success" onclick="saveHomepageSettings()">
                <i class="bi bi-check-lg"></i> Ayarları Kaydet
            </button>
        </div>
    </div>

    <!-- Homepage Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Ürün</h6>
                            <h3 class="mb-0"><?php echo e($stats['total_products']); ?></h3>
                            <small>Öne çıkan: <?php echo e($stats['featured_products']); ?></small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-box fs-1"></i>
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
                            <h6 class="card-title">Toplam Kategori</h6>
                            <h3 class="mb-0"><?php echo e($stats['total_categories']); ?></h3>
                            <small>Ana kategori: <?php echo e($stats['main_categories']); ?></small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-tags fs-1"></i>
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
                            <h6 class="card-title">Toplam Satıcı</h6>
                            <h3 class="mb-0"><?php echo e($stats['total_vendors']); ?></h3>
                            <small>Aktif: <?php echo e($stats['active_vendors']); ?></small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-building fs-1"></i>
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
                            <h6 class="card-title">Toplam Sipariş</h6>
                            <h3 class="mb-0"><?php echo e($stats['total_orders']); ?></h3>
                            <small>Bekleyen: <?php echo e($stats['pending_orders']); ?></small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-cart fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="homepageForm" action="<?php echo e(route('admin.homepage.update')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row">
            <!-- Featured Products -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Öne Çıkan Ürünler</h5>
                        <small class="text-muted">Ana sayfada gösterilecek ürünleri seçin (Maksimum 12)</small>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php
                                $allProducts = \App\Models\Product::with(['vendor', 'category'])
                                    ->where('is_active', true)
                                    ->orderBy('name')
                                    ->get();
                            ?>
                            
                            <?php $__currentLoopData = $allProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="featured_product_ids[]" 
                                           value="<?php echo e($product->id); ?>"
                                           id="product_<?php echo e($product->id); ?>"
                                           <?php echo e($featuredProducts->contains('id', $product->id) ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="product_<?php echo e($product->id); ?>">
                                        <div class="d-flex align-items-center">
                                            <?php if($product->main_image): ?>
                                                <img src="<?php echo e($product->main_image); ?>" 
                                                     alt="<?php echo e($product->name); ?>" 
                                                     class="me-2" 
                                                     style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                            <?php else: ?>
                                                <div class="me-2 bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px; border-radius: 4px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?php echo e($product->name); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo e(number_format($product->price)); ?> ₺</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        
                        <?php if($allProducts->count() == 0): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-box text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Henüz ürün bulunmuyor</p>
                                <a href="<?php echo e(route('admin.products')); ?>" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Ürün Ekle
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Main Categories -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Ana Kategoriler</h5>
                        <small class="text-muted">Ana sayfada gösterilecek kategorileri seçin (Maksimum 8)</small>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php
                                $allCategories = \App\Models\Category::whereNull('parent_id')
                                    ->where('is_active', true)
                                    ->orderBy('name')
                                    ->get();
                            ?>
                            
                            <?php $__currentLoopData = $allCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="main_category_ids[]" 
                                           value="<?php echo e($category->id); ?>"
                                           id="category_<?php echo e($category->id); ?>"
                                           <?php echo e($mainCategories->contains('id', $category->id) ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="category_<?php echo e($category->id); ?>">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-<?php echo e($category->icon ?? 'tag'); ?> me-2 text-primary"></i>
                                            <div>
                                                <strong><?php echo e($category->name); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo e($category->products_count ?? 0); ?> ürün</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        
                        <?php if($allCategories->count() == 0): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-tags text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Henüz kategori bulunmuyor</p>
                                <a href="<?php echo e(route('admin.categories')); ?>" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Kategori Ekle
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Vendors -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Öne Çıkan Satıcılar</h5>
                        <small class="text-muted">Ana sayfada gösterilecek satıcıları seçin (Maksimum 6)</small>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php
                                $allVendors = \App\Models\Vendor::where('status', 'active')
                                    ->orderBy('business_name')
                                    ->get();
                            ?>
                            
                            <?php $__currentLoopData = $allVendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-4 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="top_vendor_ids[]" 
                                           value="<?php echo e($vendor->id); ?>"
                                           id="vendor_<?php echo e($vendor->id); ?>"
                                           <?php echo e($topVendors->contains('id', $vendor->id) ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="vendor_<?php echo e($vendor->id); ?>">
                                        <div class="d-flex align-items-center">
                                            <?php if($vendor->logo): ?>
                                                <img src="<?php echo e($vendor->logo); ?>" 
                                                     alt="<?php echo e($vendor->business_name); ?>" 
                                                     class="me-2" 
                                                     style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                            <?php else: ?>
                                                <div class="me-2 bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px; border-radius: 4px;">
                                                    <i class="bi bi-building text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?php echo e($vendor->business_name); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo e($vendor->city ?? 'Şehir belirtilmemiş'); ?></small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        
                        <?php if($allVendors->count() == 0): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-building text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Henüz satıcı bulunmuyor</p>
                                <a href="<?php echo e(route('admin.vendors')); ?>" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Satıcı Ekle
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Current Homepage Preview -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Mevcut Ana Sayfa İçeriği</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Featured Products Preview -->
                        <div class="col-md-6">
                            <h6>Öne Çıkan Ürünler (<?php echo e($featuredProducts->count()); ?>)</h6>
                            <?php if($featuredProducts->count() > 0): ?>
                                <div class="list-group">
                                    <?php $__currentLoopData = $featuredProducts->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="list-group-item d-flex align-items-center">
                                        <?php if($product->main_image): ?>
                                            <img src="<?php echo e($product->main_image); ?>" 
                                                 alt="<?php echo e($product->name); ?>" 
                                                 class="me-2" 
                                                 style="width: 30px; height: 30px; object-fit: cover; border-radius: 4px;">
                                        <?php else: ?>
                                            <div class="me-2 bg-light d-flex align-items-center justify-content-center" 
                                                 style="width: 30px; height: 30px; border-radius: 4px;">
                                                <i class="bi bi-image text-muted" style="font-size: 12px;"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <strong><?php echo e(Str::limit($product->name, 30)); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo e(number_format($product->price)); ?> ₺</small>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($featuredProducts->count() > 5): ?>
                                        <div class="list-group-item text-center">
                                            <small class="text-muted">+<?php echo e($featuredProducts->count() - 5); ?> ürün daha...</small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Henüz öne çıkan ürün seçilmemiş</p>
                            <?php endif; ?>
                        </div>

                        <!-- Categories Preview -->
                        <div class="col-md-6">
                            <h6>Ana Kategoriler (<?php echo e($mainCategories->count()); ?>)</h6>
                            <?php if($mainCategories->count() > 0): ?>
                                <div class="list-group">
                                    <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="list-group-item d-flex align-items-center">
                                        <i class="bi bi-<?php echo e($category->icon ?? 'tag'); ?> me-2 text-primary"></i>
                                        <div>
                                            <strong><?php echo e($category->name); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo e($category->products_count ?? 0); ?> ürün</small>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Henüz ana kategori seçilmemiş</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function saveHomepageSettings() {
        const form = document.getElementById('homepageForm');
        const formData = new FormData(form);
        
        // Loading state
        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Kaydediliyor...';
        btn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Hata: ' + data.message);
            }
        })
        .catch(error => {
            alert('Kaydetme sırasında hata oluştu!');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }

    function previewHomepage() {
        window.open('/', '_blank');
    }

    // Checkbox limits
    document.addEventListener('DOMContentLoaded', function() {
        // Featured products limit (12)
        const featuredCheckboxes = document.querySelectorAll('input[name="featured_product_ids[]"]');
        featuredCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const checked = document.querySelectorAll('input[name="featured_product_ids[]"]:checked');
                if (checked.length > 12) {
                    this.checked = false;
                    alert('Öne çıkan ürünler için maksimum 12 seçim yapabilirsiniz.');
                }
            });
        });

        // Main categories limit (8)
        const categoryCheckboxes = document.querySelectorAll('input[name="main_category_ids[]"]');
        categoryCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const checked = document.querySelectorAll('input[name="main_category_ids[]"]:checked');
                if (checked.length > 8) {
                    this.checked = false;
                    alert('Ana kategoriler için maksimum 8 seçim yapabilirsiniz.');
                }
            });
        });

        // Top vendors limit (6)
        const vendorCheckboxes = document.querySelectorAll('input[name="top_vendor_ids[]"]');
        vendorCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const checked = document.querySelectorAll('input[name="top_vendor_ids[]"]:checked');
                if (checked.length > 6) {
                    this.checked = false;
                    alert('Öne çıkan satıcılar için maksimum 6 seçim yapabilirsiniz.');
                }
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/homepage.blade.php ENDPATH**/ ?>