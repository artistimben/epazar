<?php $__env->startSection('title', 'Yeni Ürün Ekle'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-plus-circle me-2"></i>Yeni Ürün Ekle
    </h2>
    <a href="<?php echo e(route('vendor.products')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Geri Dön
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('vendor.products.store')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            
            <!-- Basic Information -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Temel Bilgiler</h5>
                </div>
                <div class="col-md-6">
                    <label for="name" class="form-label">Ürün Adı <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="name" name="name" value="<?php echo e(old('name')); ?>" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-6">
                    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <div class="category-search-wrapper">
                        <input type="text" 
                               class="form-control category-search-input" 
                               id="category_search" 
                               placeholder="🔍 Kategori adı yazın... (örn: modem, bebek bisiklet)"
                               autocomplete="off">
                        <select class="form-select <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="category_id" 
                                name="category_id" 
                                required 
                                size="8"
                                style="margin-top: 5px;">
                            <option value="">-- Yukarıdaki kutudan arama yapın --</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" 
                                        data-search="<?php echo e(strtolower($category->full_path)); ?>"
                                        <?php echo e(old('category_id') == $category->id ? 'selected' : ''); ?>>
                                    <?php echo e($category->full_path); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <small class="form-text text-muted">
                            <i class="bi bi-info-circle"></i> Yukarıdaki kutuya yazarak kategorileri filtreleyebilirsiniz
                        </small>
                    </div>
                    <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="sku" class="form-label">SKU</label>
                    <input type="text" class="form-control <?php $__errorArgs = ['sku'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="sku" name="sku" value="<?php echo e(old('sku')); ?>">
                    <?php $__errorArgs = ['sku'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-6">
                    <label for="barcode" class="form-label">Barkod <span class="text-danger">*</span></label>
                    <input type="text" class="form-control <?php $__errorArgs = ['barcode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="barcode" name="barcode" value="<?php echo e(old('barcode')); ?>" 
                           placeholder="Örn: 8690123456789" required
                           pattern="^[0-9]{8}$|^[0-9]{12,13}$|^[0-9]{14}$"
                           maxlength="14">
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> EAN-8 (8 haneli), EAN-13/UPC-A (12-13 haneli) veya ITF-14 (14 haneli)
                    </small>
                    <?php $__errorArgs = ['barcode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="short_description" class="form-label">Kısa Açıklama <span class="text-danger">*</span></label>
                    <textarea class="form-control <?php $__errorArgs = ['short_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                              id="short_description" name="short_description" rows="3" required><?php echo e(old('short_description')); ?></textarea>
                    <?php $__errorArgs = ['short_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-6">
                    <label for="long_description" class="form-label">Detaylı Açıklama <span class="text-danger">*</span></label>
                    <textarea class="form-control <?php $__errorArgs = ['long_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                              id="long_description" name="long_description" rows="3" required><?php echo e(old('long_description')); ?></textarea>
                    <?php $__errorArgs = ['long_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Category Attributes -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Kategori Özellikleri</h5>
                    <?php if($errors->has('category_attributes')): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i><?php echo e($errors->first('category_attributes')); ?>

                        </div>
                    <?php endif; ?>
                    <div id="category-attributes-container">
                        <p class="text-muted">Önce bir kategori seçin, kategori özellikleri burada görünecektir.</p>
                    </div>
                </div>
            </div>

            <!-- Pricing -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Fiyat Bilgileri</h5>
                </div>
                <div class="col-md-3">
                    <label for="currency" class="form-label">Para Birimi <span class="text-danger">*</span></label>
                    <select class="form-select <?php $__errorArgs = ['currency'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                            id="currency" name="currency" required>
                        <option value="TRY" <?php echo e(old('currency', 'TRY') == 'TRY' ? 'selected' : ''); ?>>₺ Türk Lirası</option>
                        <option value="USD" <?php echo e(old('currency') == 'USD' ? 'selected' : ''); ?>>$ Amerikan Doları</option>
                        <option value="EUR" <?php echo e(old('currency') == 'EUR' ? 'selected' : ''); ?>>€ Euro</option>
                    </select>
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Kurlar TCMB'den otomatik güncellenir
                    </small>
                    <?php $__errorArgs = ['currency'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Satış Fiyatı <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="price" name="price" value="<?php echo e(old('price')); ?>" required>
                    <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-3">
                    <label for="compare_price" class="form-label">Karşılaştırma Fiyatı</label>
                    <input type="number" step="0.01" class="form-control <?php $__errorArgs = ['compare_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="compare_price" name="compare_price" value="<?php echo e(old('compare_price')); ?>">
                    <?php $__errorArgs = ['compare_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-3">
                    <label for="cost_price" class="form-label">Maliyet Fiyatı</label>
                    <input type="number" step="0.01" class="form-control <?php $__errorArgs = ['cost_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="cost_price" name="cost_price" value="<?php echo e(old('cost_price')); ?>">
                    <?php $__errorArgs = ['cost_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Inventory -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Stok Bilgileri</h5>
                </div>
                <div class="col-md-4">
                    <label for="stock_quantity" class="form-label">Stok Miktarı</label>
                    <input type="number" class="form-control <?php $__errorArgs = ['stock_quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="stock_quantity" name="stock_quantity" value="<?php echo e(old('stock_quantity', 0)); ?>">
                    <?php $__errorArgs = ['stock_quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-4">
                    <label for="min_stock_level" class="form-label">Minimum Stok Seviyesi</label>
                    <input type="number" class="form-control <?php $__errorArgs = ['min_stock_level'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="min_stock_level" name="min_stock_level" value="<?php echo e(old('min_stock_level', 0)); ?>">
                    <?php $__errorArgs = ['min_stock_level'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-4">
                    <label for="weight" class="form-label">Ağırlık (kg)</label>
                    <input type="number" step="0.01" class="form-control <?php $__errorArgs = ['weight'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="weight" name="weight" value="<?php echo e(old('weight')); ?>">
                    <?php $__errorArgs = ['weight'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Kargo Bilgileri</h5>
                </div>
                <div class="col-md-4">
                    <label for="carrier_id" class="form-label">Kargo Şirketi</label>
                    <select class="form-select <?php $__errorArgs = ['carrier_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                            id="carrier_id" name="carrier_id">
                        <option value="">Kargo Şirketi Seçin</option>
                        <?php $__currentLoopData = $carriers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $carrier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($carrier->id); ?>" <?php echo e(old('carrier_id') == $carrier->id ? 'selected' : ''); ?>>
                                <?php echo e($carrier->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['carrier_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-4">
                    <label for="shipping_weight" class="form-label">Kargo Ağırlığı (kg)</label>
                    <input type="number" step="0.01" min="0" class="form-control <?php $__errorArgs = ['shipping_weight'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="shipping_weight" name="shipping_weight" value="<?php echo e(old('shipping_weight')); ?>">
                    <?php $__errorArgs = ['shipping_weight'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-4">
                    <label for="shipping_desi" class="form-label">Kargo Desi</label>
                    <input type="number" step="0.01" min="0" class="form-control <?php $__errorArgs = ['shipping_desi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="shipping_desi" name="shipping_desi" value="<?php echo e(old('shipping_desi')); ?>">
                    <?php $__errorArgs = ['shipping_desi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-12 mt-3">
                    <label for="shipping_cost" class="form-label">Kargo Ücreti (₺)</label>
                    <input type="number" step="0.01" min="0" class="form-control <?php $__errorArgs = ['shipping_cost'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="shipping_cost" name="shipping_cost" value="<?php echo e(old('shipping_cost')); ?>">
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Kargo şirketi seçildiğinde otomatik hesaplanabilir veya manuel girilebilir.
                    </small>
                    <?php $__errorArgs = ['shipping_cost'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Images -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Ürün Resimleri</h5>
                </div>
                <div class="col-12">
                    <label for="images" class="form-label">Ürün Resimleri</label>
                    <input type="file" class="form-control <?php $__errorArgs = ['images'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="images" name="images[]" accept="image/*" multiple>
                    <small class="form-text text-muted">Birden fazla resim seçebilirsiniz. İlk resim ana resim olarak kullanılacaktır.</small>
                    <?php $__errorArgs = ['images'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Status -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Durum Ayarları</h5>
                </div>
                <div class="col-md-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                               value="1" <?php echo e(old('is_active', true) ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="is_active">
                            Ürün Aktif
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Not: "Öne Çıkan Ürün" ayarı sadece yönetici tarafından yapılabilir.
                    </small>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>Ürünü Kaydet
                </button>
                <a href="<?php echo e(route('vendor.products')); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>İptal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Kategori arama fonksiyonu
    const searchInput = document.getElementById('category_search');
    const categorySelect = document.getElementById('category_id');
    const allOptions = Array.from(categorySelect.options);
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        
        // Tüm seçenekleri temizle
        categorySelect.innerHTML = '';
        
        if (searchTerm === '') {
            // Arama boşsa ilk mesajı göster
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = '-- Yukarıdaki kutudan arama yapın --';
            categorySelect.appendChild(defaultOption);
            return;
        }
        
        // Arama terimine uyan kategorileri bul
        let foundCount = 0;
        allOptions.forEach(function(option) {
            if (option.value === '') return; // İlk boş option'ı atla
            
            const searchData = option.getAttribute('data-search') || '';
            const searchWords = searchTerm.split(' ');
            
            // Tüm kelimelerin kategoride olup olmadığını kontrol et
            const allWordsFound = searchWords.every(word => 
                searchData.includes(word.toLowerCase())
            );
            
            if (allWordsFound) {
                const newOption = option.cloneNode(true);
                categorySelect.appendChild(newOption);
                foundCount++;
            }
        });
        
        // Hiç sonuç bulunamadıysa
        if (foundCount === 0) {
            const noResultOption = document.createElement('option');
            noResultOption.value = '';
            noResultOption.textContent = '❌ Sonuç bulunamadı. Farklı kelimeler deneyin.';
            noResultOption.style.color = '#dc3545';
            categorySelect.appendChild(noResultOption);
        } else {
            // Sonuç sayısını göster
            const infoOption = document.createElement('option');
            infoOption.value = '';
            infoOption.textContent = `✅ ${foundCount} kategori bulundu - Aşağıdan seçin`;
            infoOption.style.fontWeight = 'bold';
            infoOption.style.color = '#28a745';
            infoOption.disabled = true;
            categorySelect.insertBefore(infoOption, categorySelect.firstChild);
        }
    });
    
    // Kategori seçildiğinde arama kutusunu güncelle ve özellikleri yükle
    categorySelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption && selectedOption.value) {
            // Seçilen kategoriyi arama kutusuna yaz
            const parts = selectedOption.textContent.split(' > ');
            searchInput.value = parts[parts.length - 1]; // Son kısmı göster
            searchInput.style.borderColor = '#28a745';
            searchInput.style.backgroundColor = '#f0f9ff';
            
            // Kategori özelliklerini yükle
            loadCategoryAttributes(selectedOption.value);
        } else {
            attributesContainer.innerHTML = '<p class="text-muted">Önce bir kategori seçin, kategori özellikleri burada görünecektir.</p>';
        }
    });

    // Kategori özelliklerini yükle
    function loadCategoryAttributes(categoryId) {
        if (!categoryId) {
            attributesContainer.innerHTML = '<p class="text-muted">Önce bir kategori seçin, kategori özellikleri burada görünecektir.</p>';
            return;
        }

        // Loading göster
        attributesContainer.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Yükleniyor...</span></div><p class="mt-2">Kategori özellikleri yükleniyor...</p></div>';

        // AJAX isteği gönder
        fetch(`/satici/category-attributes?category_id=${categoryId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.attributes.length > 0) {
                let html = '<div class="row">';
                
                data.attributes.forEach(function(attribute, index) {
                    const colClass = data.attributes.length > 4 ? 'col-md-6' : 'col-md-4';
                    
                    html += `<div class="${colClass} mb-3">`;
                    html += `<label for="attribute_${attribute.id}" class="form-label">`;
                    html += attribute.name;
                    if (attribute.is_required) {
                        html += ' <span class="text-danger">*</span>';
                    }
                    html += '</label>';

                    const requiredAttr = attribute.is_required ? 'required' : '';
                    const requiredClass = attribute.is_required ? 'is-required' : '';

                    switch (attribute.type) {
                        case 'text':
                            html += `<input type="text" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                            break;
                        
                        case 'number':
                            html += `<input type="number" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                            if (attribute.unit) {
                                html += `<small class="form-text text-muted">Birim: ${attribute.unit}</small>`;
                            }
                            break;
                        
                        case 'select':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Seçiniz...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'multiselect':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}][]" multiple ${requiredAttr}>`;
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            html += '<small class="form-text text-muted">Birden fazla seçim yapabilirsiniz (Ctrl/Cmd tuşu ile)</small>';
                            break;
                        
                        case 'color':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Renk Seçin...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}" style="background-color: ${getColorValue(option)}; color: ${getTextColor(option)}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'size':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Beden Seçin...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'boolean':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Seçiniz...</option>';
                            html += '<option value="1">Evet</option>';
                            html += '<option value="0">Hayır</option>';
                            html += '</select>';
                            break;
                        
                        default:
                            html += `<input type="text" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                    }

                    if (attribute.unit && attribute.type !== 'number') {
                        html += `<small class="form-text text-muted">Birim: ${attribute.unit}</small>`;
                    }

                    html += '</div>';
                });
                
                html += '</div>';
                attributesContainer.innerHTML = html;
            } else {
                attributesContainer.innerHTML = '<p class="text-muted">Bu kategori için özellik bulunmuyor.</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            attributesContainer.innerHTML = '<div class="alert alert-danger">Kategori özellikleri yüklenirken bir hata oluştu.</div>';
        });
    }

    // Renk değerlerini döndüren fonksiyon
    function getColorValue(colorName) {
        const colorMap = {
            'Siyah': '#000000',
            'Beyaz': '#FFFFFF',
            'Kahverengi': '#8B4513',
            'Gri': '#808080',
            'Mavi': '#0000FF',
            'Kırmızı': '#FF0000',
            'Yeşil': '#008000',
            'Sarı': '#FFFF00',
            'Pembe': '#FFC0CB',
            'Mor': '#800080',
            'Turuncu': '#FFA500',
            'Lacivert': '#000080',
            'Bej': '#F5F5DC',
            'Krem': '#FFF8DC',
            'Füme': '#696969',
            'Bordo': '#800020',
            'Haki': '#556B2F',
            'Turkuaz': '#40E0D0',
            'Altın': '#FFD700',
            'Gümüş': '#C0C0C0',
            'Bronz': '#CD7F32'
        };
        return colorMap[colorName] || '#FFFFFF';
    }

    // Metin rengini belirleyen fonksiyon
    function getTextColor(colorName) {
        const lightColors = ['Beyaz', 'Sarı', 'Krem', 'Bej', 'Turkuaz', 'Altın', 'Gümüş'];
        return lightColors.includes(colorName) ? '#000000' : '#FFFFFF';
    }

    const attributesContainer = document.getElementById('category-attributes-container');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const barcodeInput = document.getElementById('barcode');

    // Barkod validasyonu
    barcodeInput.addEventListener('input', function(e) {
        // Sadece rakam girişine izin ver
        this.value = this.value.replace(/[^0-9]/g, '');
        
        const value = this.value;
        const length = value.length;
        
        // Geçerli uzunluklar: 8, 12, 13, 14
        if (length > 0 && length !== 8 && length !== 12 && length !== 13 && length !== 14) {
            if (length < 8 || length > 14) {
                this.setCustomValidity('Barkod 8, 12, 13 veya 14 haneli olmalıdır');
            }
        } else if (length === 8 || length === 12 || length === 13 || length === 14) {
            // Checksum kontrolü
            if (validateBarcode(value)) {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.setCustomValidity('Geçersiz barkod (kontrol hanesi hatalı)');
                this.classList.remove('is-valid');
            }
        } else {
            this.setCustomValidity('');
            this.classList.remove('is-valid', 'is-invalid');
        }
    });

    // Barkod doğrulama fonksiyonu (EAN/UPC checksum)
    function validateBarcode(barcode) {
        if (!barcode || barcode.length < 8) return false;
        
        const digits = barcode.split('').map(Number);
        const checkDigit = digits.pop();
        
        // EAN-13, UPC-A, EAN-8, ITF-14 için checksum hesaplama
        let sum = 0;
        digits.reverse().forEach((digit, index) => {
            sum += index % 2 === 0 ? digit * 3 : digit;
        });
        
        const calculatedCheck = (10 - (sum % 10)) % 10;
        return calculatedCheck === checkDigit;
    }

    // Select2 için change event listener
    $('.select2-category').on('change', function() {
        const categoryId = this.value;
        
        if (!categoryId) {
            attributesContainer.innerHTML = '<p class="text-muted">Önce bir kategori seçin, kategori özellikleri burada görünecektir.</p>';
            return;
        }

        // Loading göster
        attributesContainer.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Yükleniyor...</span></div><p class="mt-2">Kategori özellikleri yükleniyor...</p></div>';

        // AJAX isteği gönder
        fetch(`/satici/category-attributes?category_id=${categoryId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.attributes.length > 0) {
                let html = '<div class="row">';
                
                data.attributes.forEach(function(attribute, index) {
                    const colClass = data.attributes.length > 4 ? 'col-md-6' : 'col-md-4';
                    
                    html += `<div class="${colClass} mb-3">`;
                    html += `<label for="attribute_${attribute.id}" class="form-label">`;
                    html += attribute.name;
                    if (attribute.is_required) {
                        html += ' <span class="text-danger">*</span>';
                    }
                    html += '</label>';

                    const requiredAttr = attribute.is_required ? 'required' : '';
                    const requiredClass = attribute.is_required ? 'is-required' : '';

                    switch (attribute.type) {
                        case 'text':
                            html += `<input type="text" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                            break;
                        
                        case 'number':
                            html += `<input type="number" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                            if (attribute.unit) {
                                html += `<small class="form-text text-muted">Birim: ${attribute.unit}</small>`;
                            }
                            break;
                        
                        case 'select':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Seçiniz...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'multiselect':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}][]" multiple ${requiredAttr}>`;
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            html += '<small class="form-text text-muted">Birden fazla seçim yapabilirsiniz (Ctrl/Cmd tuşu ile)</small>';
                            break;
                        
                        case 'color':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Renk Seçin...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}" style="background-color: ${getColorValue(option)}; color: ${getTextColor(option)}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'size':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Beden Seçin...</option>';
                            if (attribute.options && Array.isArray(attribute.options)) {
                                attribute.options.forEach(function(option) {
                                    html += `<option value="${option}">${option}</option>`;
                                });
                            }
                            html += '</select>';
                            break;
                        
                        case 'boolean':
                            html += `<select class="form-select ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" ${requiredAttr}>`;
                            html += '<option value="">Seçiniz...</option>';
                            html += '<option value="1">Evet</option>';
                            html += '<option value="0">Hayır</option>';
                            html += '</select>';
                            break;
                        
                        default:
                            html += `<input type="text" class="form-control ${requiredClass}" id="attribute_${attribute.id}" name="category_attributes[${attribute.id}]" placeholder="${attribute.name}" ${requiredAttr}>`;
                    }

                    if (attribute.unit) {
                        html += `<small class="form-text text-muted">Birim: ${attribute.unit}</small>`;
                    }

                    html += '</div>';
                });
                
                html += '</div>';
                attributesContainer.innerHTML = html;
            } else {
                attributesContainer.innerHTML = '<p class="text-muted">Bu kategori için özellik bulunmuyor.</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            attributesContainer.innerHTML = '<div class="alert alert-danger">Kategori özellikleri yüklenirken bir hata oluştu.</div>';
        });
    });

    // Renk değerlerini döndüren fonksiyon
    function getColorValue(colorName) {
        const colorMap = {
            'Siyah': '#000000',
            'Beyaz': '#FFFFFF',
            'Kahverengi': '#8B4513',
            'Gri': '#808080',
            'Mavi': '#0000FF',
            'Kırmızı': '#FF0000',
            'Yeşil': '#008000',
            'Sarı': '#FFFF00',
            'Pembe': '#FFC0CB',
            'Mor': '#800080',
            'Turuncu': '#FFA500',
            'Lacivert': '#000080',
            'Bej': '#F5F5DC',
            'Krem': '#FFF8DC',
            'Füme': '#696969',
            'Bordo': '#800020',
            'Haki': '#556B2F',
            'Turkuaz': '#40E0D0',
            'Altın': '#FFD700',
            'Gümüş': '#C0C0C0',
            'Bronz': '#CD7F32'
        };
        return colorMap[colorName] || '#FFFFFF';
    }

    // Metin rengini belirleyen fonksiyon
    function getTextColor(colorName) {
        const lightColors = ['Beyaz', 'Sarı', 'Krem', 'Bej', 'Turkuaz', 'Altın', 'Gümüş'];
        return lightColors.includes(colorName) ? '#000000' : '#FFFFFF';
    }
    
    // Form submission validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let hasErrors = false;
        let firstError = null;
        
        requiredFields.forEach(function(field) {
            if (!field.value || (field.multiple && field.selectedOptions.length === 0)) {
                field.classList.add('is-invalid');
                hasErrors = true;
                if (!firstError) firstError = field;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (hasErrors) {
            e.preventDefault();
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
            alert('Lütfen tüm zorunlu alanları doldurunuz!');
        }
    });
});
</script>

<style>
.is-required:invalid {
    border-color: #dc3545;
}

.is-required:focus:invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
}

.is-invalid {
    border-color: #dc3545 !important;
}

.alert-danger {
    animation: shake 0.5s;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

/* Category Search Styling */
.category-search-wrapper {
    position: relative;
}

.category-search-input {
    border: 2px solid #f27a1a;
    font-weight: 500;
    transition: all 0.3s;
}

.category-search-input:focus {
    border-color: #e55a00;
    box-shadow: 0 0 0 0.25rem rgba(242, 122, 26, 0.25);
}

#category_id {
    max-height: 300px;
    overflow-y: auto;
}

#category_id option {
    padding: 8px;
    font-size: 14px;
}

#category_id option:hover {
    background-color: #fff8f3;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/products/create.blade.php ENDPATH**/ ?>