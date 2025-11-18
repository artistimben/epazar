<?php $__env->startSection('title', 'Ürün Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .product-tabs {
        border-bottom: 2px solid #e0e0e0;
        margin-bottom: 16px;
    }
    .product-tabs .nav-link {
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 500;
        color: #666;
        border: none;
        border-bottom: 3px solid transparent;
        background: none;
        margin-right: 8px;
        transition: all 0.2s;
    }
    .product-tabs .nav-link:hover {
        color: var(--brand-primary);
        border-bottom-color: rgba(242, 122, 26, 0.3);
    }
    .product-tabs .nav-link.active {
        color: var(--brand-primary);
        border-bottom-color: var(--brand-primary);
        font-weight: 600;
    }
    .product-tabs .nav-link .count {
        margin-left: 6px;
        font-weight: 400;
        color: #999;
    }
    .product-tabs .nav-link.active .count {
        color: var(--brand-primary);
    }
    .filter-section-compact {
        background: #f8f9fa;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 16px;
    }
    .filter-section-compact .form-label {
        font-size: 12px;
        font-weight: 500;
        color: #666;
        margin-bottom: 4px;
    }
    .filter-section-compact .form-control,
    .filter-section-compact .form-select {
        font-size: 13px;
        padding: 6px 10px;
        height: 32px;
    }
    .filter-section-compact .btn-sm {
        font-size: 13px;
        padding: 6px 12px;
        height: 32px;
    }
    .table-compact {
        font-size: 13px;
    }
    .table-compact thead th {
        font-size: 12px;
        font-weight: 600;
        color: #666;
        padding: 10px 8px;
        background: #f8f9fa;
        border-bottom: 2px solid #e0e0e0;
    }
    .table-compact tbody td {
        padding: 10px 8px;
        vertical-align: middle;
    }
    .table-compact .product-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
    }
    .table-actions {
        display: flex;
        gap: 4px;
    }
    .table-actions .btn {
        padding: 4px 8px;
        font-size: 12px;
    }
    .pagination {
        margin-bottom: 0;
    }
    .pagination .page-link {
        font-size: 13px;
        padding: 4px 10px;
        color: #666;
        border-color: #e0e0e0;
    }
    .pagination .page-item.active .page-link {
        background-color: var(--brand-primary);
        border-color: var(--brand-primary);
        color: white;
    }
    .pagination .page-link:hover {
        color: var(--brand-primary);
        background-color: #f8f9fa;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0" style="font-size: 20px; font-weight: 600;">
        <i class="bi bi-box me-2"></i>Ürün Yönetimi
    </h2>
    <div>
        <a href="<?php echo e(route('vendor.products.create')); ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Yeni Ürün
        </a>
        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bi bi-upload me-1"></i>Toplu Yükle
        </button>
    </div>
</div>

<!-- Tab Navigation -->
<ul class="nav product-tabs">
    <li class="nav-item">
        <a class="nav-link <?php echo e(!request('tab') || request('tab') == 'all' ? 'active' : ''); ?>" 
           href="<?php echo e(route('vendor.products', ['tab' => 'all'])); ?>">
            Tüm Ürünler
            <span class="count">(<?php echo e($tabStats['all'] ?? 0); ?>)</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request('tab') == 'active' ? 'active' : ''); ?>" 
           href="<?php echo e(route('vendor.products', ['tab' => 'active', 'status' => 'active'])); ?>">
            Aktif Ürünler
            <span class="count">(<?php echo e($tabStats['active'] ?? 0); ?>)</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request('tab') == 'pending' ? 'active' : ''); ?>" 
           href="<?php echo e(route('vendor.products', ['tab' => 'pending'])); ?>">
            Onay Sürecindeki Ürünler
            <span class="count">(<?php echo e($tabStats['pending'] ?? 0); ?>)</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request('tab') == 'inactive' ? 'active' : ''); ?>" 
           href="<?php echo e(route('vendor.products', ['tab' => 'inactive', 'status' => 'inactive'])); ?>">
            Pasif Ürünler
            <span class="count">(<?php echo e($tabStats['inactive'] ?? 0); ?>)</span>
        </a>
    </li>
</ul>

<!-- Filters -->
<div class="filter-section-compact">
    <form method="GET" action="<?php echo e(route('vendor.products')); ?>" id="filterForm">
        <?php if(request('tab')): ?>
            <input type="hidden" name="tab" value="<?php echo e(request('tab')); ?>">
        <?php endif; ?>
        <div class="row g-2 align-items-end">
            <div class="col-md-2">
                <label for="barcode" class="form-label">Barkod</label>
                <input type="text" class="form-control" id="barcode" name="barcode" 
                       value="<?php echo e(request('barcode')); ?>" placeholder="Barkod">
            </div>
            <div class="col-md-2">
                <label for="search" class="form-label">Ürün Adı</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="<?php echo e(request('search')); ?>" placeholder="Ürün adı">
            </div>
            <div class="col-md-2">
                <label for="sku" class="form-label">Stok Kodu</label>
                <input type="text" class="form-control" id="sku" name="sku" 
                       value="<?php echo e(request('sku')); ?>" placeholder="Stok kodu">
            </div>
            <div class="col-md-2">
                <label for="category" class="form-label">Kategori</label>
                <select class="form-select" id="category" name="category">
                    <option value="">Tümü</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" 
                                <?php echo e(request('category') == $category->id ? 'selected' : ''); ?>>
                            <?php echo e($category->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Durum</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tümü</option>
                    <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Aktif</option>
                    <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Pasif</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="stock" class="form-label">Stok Durumu</label>
                <select class="form-select" id="stock" name="stock">
                    <option value="">Tümü</option>
                    <option value="in_stock" <?php echo e(request('stock') == 'in_stock' ? 'selected' : ''); ?>>Stokta</option>
                    <option value="out_of_stock" <?php echo e(request('stock') == 'out_of_stock' ? 'selected' : ''); ?>>Stokta Yok</option>
                    <option value="low_stock" <?php echo e(request('stock') == 'low_stock' ? 'selected' : ''); ?>>Az Stok</option>
                </select>
            </div>
            <div class="col-md-12 mt-2">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#advancedFilters">
                        <i class="bi bi-funnel me-1"></i>Detaylı Filtreyi Aç
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search me-1"></i>Filtrele
                    </button>
                    <a href="<?php echo e(route('vendor.products', request('tab') ? ['tab' => request('tab')] : [])); ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-circle me-1"></i>Temizle
                    </a>
                </div>
            </div>
        </div>
        <!-- Advanced Filters (Collapsed) -->
        <div class="collapse mt-3" id="advancedFilters">
            <div class="row g-2">
                <div class="col-md-3">
                    <label for="model_code" class="form-label">Model Kodu</label>
                    <input type="text" class="form-control" id="model_code" name="model_code" 
                           value="<?php echo e(request('model_code')); ?>" placeholder="Model kodu">
                </div>
                <div class="col-md-3">
                    <label for="brand" class="form-label">Marka</label>
                    <input type="text" class="form-control" id="brand" name="brand" 
                           value="<?php echo e(request('brand')); ?>" placeholder="Marka">
                </div>
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Başlangıç Tarihi</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" 
                           value="<?php echo e(request('date_from')); ?>">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">Bitiş Tarihi</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" 
                           value="<?php echo e(request('date_to')); ?>">
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-header bg-white border-bottom" style="padding: 12px 16px;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0" style="font-size: 14px; font-weight: 600;"><?php echo e(request('tab') == 'active' ? 'Aktif Ürünler' : (request('tab') == 'pending' ? 'Onay Sürecindeki Ürünler' : (request('tab') == 'inactive' ? 'Pasif Ürünler' : 'Tüm Ürünler'))); ?></h6>
                <small class="text-muted" style="font-size: 12px;"><?php echo e($products->total()); ?> ürün</small>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <div class="btn-group btn-group-sm" role="group">
                    <input type="radio" class="btn-check" name="view" id="gridView" autocomplete="off">
                    <label class="btn btn-outline-primary" for="gridView" style="font-size: 12px; padding: 4px 8px;">
                        <i class="bi bi-grid-3x3"></i>
                    </label>
                    <input type="radio" class="btn-check" name="view" id="listView" autocomplete="off" checked>
                    <label class="btn btn-outline-primary" for="listView" style="font-size: 12px; padding: 4px 8px;">
                        <i class="bi bi-list"></i>
                    </label>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 12px;">
                        <i class="bi bi-download me-1"></i>Excel İle İndir
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-file-excel me-2"></i>Excel Formatında</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-file-pdf me-2"></i>PDF Formatında</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Toplu İşlem Menüsü -->
        <div id="bulkActionsBar" class="alert alert-info mb-0 mt-2 d-none" style="padding: 8px 12px; font-size: 13px;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-check-circle me-2"></i>
                    <span id="selectedCount">0</span> ürün seçildi
                </div>
                <div>
                    <button class="btn btn-sm btn-danger" onclick="bulkDeleteProducts()" style="font-size: 12px;">
                        <i class="bi bi-trash me-1"></i>Seçilenleri Sil
                    </button>
                    <button class="btn btn-sm btn-secondary ms-2" onclick="clearSelection()" style="font-size: 12px;">
                        <i class="bi bi-x me-1"></i>Seçimi Temizle
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if($products->count() > 0): ?>
            <!-- Grid View -->
            <div id="gridViewContent" class="p-3 d-none">
                <div class="row g-3">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card product-card h-100">
                            <div class="position-relative">
                                <img src="<?php echo e($product->main_image ? (str_starts_with($product->main_image, 'http') ? $product->main_image : asset($product->main_image)) : 'https://via.placeholder.com/300x200?text=Ürün+Resmi'); ?>" 
                                     class="card-img-top" alt="<?php echo e($product->name); ?>" style="height: 200px; object-fit: cover;">
                                <div class="position-absolute top-0 start-0 m-2">
                                    <input type="checkbox" class="form-check-input product-checkbox" 
                                           value="<?php echo e($product->id); ?>" 
                                           style="width: 20px; height: 20px; cursor: pointer;">
                                </div>
                                <div class="position-absolute top-0 end-0 m-2">
                                    <div class="d-flex flex-column gap-1">
                                        <span class="badge <?php echo e($product->is_active ? 'bg-success' : 'bg-danger'); ?>">
                                            <?php echo e($product->is_active ? 'Aktif' : 'Pasif'); ?>

                                        </span>
                                        <?php if(!$product->admin_approved && !$product->admin_rejected): ?>
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-clock"></i> Onay Bekliyor
                                            </span>
                                        <?php elseif($product->admin_rejected): ?>
                                            <span class="badge bg-danger" title="<?php echo e($product->rejection_reason); ?>">
                                                <i class="bi bi-x-circle"></i> Reddedildi
                                            </span>
                                        <?php elseif($product->admin_approved): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Onaylı
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title"><?php echo e(Str::limit($product->name, 50)); ?></h6>
                                <p class="card-text text-muted small"><?php echo e(Str::limit($product->description, 80)); ?></p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-primary">
                                        <?php
                                            $currencySymbol = match($product->currency ?? 'TRY') {
                                                'USD' => '$',
                                                'EUR' => '€',
                                                default => '₺'
                                            };
                                        ?>
                                        <?php echo e(number_format($product->price, 2, ',', '.')); ?> <?php echo e($currencySymbol); ?>

                                    </span>
                                    <small class="text-muted">Stok: <?php echo e($product->stock_quantity ?? 0); ?></small>
                                </div>
                                <div class="d-flex gap-1">
                                    <button onclick="openEditModal(<?php echo e($product->id); ?>)" 
                                       class="btn btn-outline-primary btn-sm flex-fill">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="/urun/<?php echo e($product->slug); ?>" 
                                       class="btn btn-outline-secondary btn-sm flex-fill" target="_blank">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button class="btn btn-outline-danger btn-sm" 
                                            onclick="deleteProduct(<?php echo e($product->id); ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- List View -->
            <div id="listViewContent" class="">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-compact">
                        <thead>
                            <tr>
                                <th width="40" style="padding: 8px;">
                                    <input type="checkbox" class="form-check-input" id="selectAll" 
                                           style="cursor: pointer; width: 16px; height: 16px;" title="Tümünü Seç">
                                </th>
                                <th width="80">Ürün Bilgisi</th>
                                <th>Varyant</th>
                                <th width="100">Durum</th>
                                <th width="100">Stok Kodu</th>
                                <th width="120">Fiyat</th>
                                <th width="80">Stok</th>
                                <th width="100">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td style="padding: 8px;">
                                    <input type="checkbox" class="form-check-input product-checkbox" 
                                           value="<?php echo e($product->id); ?>" 
                                           style="cursor: pointer; width: 16px; height: 16px;">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?php echo e($product->main_image ? (str_starts_with($product->main_image, 'http') ? $product->main_image : asset($product->main_image)) : 'https://via.placeholder.com/50x50?text=Resim'); ?>" 
                                             class="product-image" alt="<?php echo e($product->name); ?>">
                                        <div>
                                            <div style="font-size: 13px; font-weight: 500; line-height: 1.3; margin-bottom: 2px;">
                                                <?php echo e(Str::limit($product->name, 40)); ?>

                                            </div>
                                            <small class="text-muted" style="font-size: 11px;">
                                                <?php echo e($product->category_name ?? 'Kategori Yok'); ?>

                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted" style="font-size: 12px;">
                                        <?php if($product->sku): ?>
                                            <div>SKU: <?php echo e($product->sku); ?></div>
                                        <?php endif; ?>
                                        <?php if($product->barcode): ?>
                                            <div>Barkod: <?php echo e($product->barcode); ?></div>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="badge <?php echo e($product->is_active ? 'bg-success' : 'bg-danger'); ?>" style="font-size: 11px; padding: 3px 8px;">
                                            <?php echo e($product->is_active ? 'Satışta' : 'Pasif'); ?>

                                        </span>
                                        <?php if(!$product->admin_approved && !$product->admin_rejected): ?>
                                            <span class="badge bg-warning text-dark" style="font-size: 11px; padding: 3px 8px;">
                                                <i class="bi bi-clock"></i> Onay Bekliyor
                                            </span>
                                        <?php elseif($product->admin_rejected): ?>
                                            <span class="badge bg-danger" style="font-size: 11px; padding: 3px 8px;" data-bs-toggle="tooltip" title="<?php echo e($product->rejection_reason ?? ''); ?>">
                                                <i class="bi bi-x-circle"></i> Reddedildi
                                            </span>
                                        <?php elseif($product->admin_approved): ?>
                                            <span class="badge bg-success" style="font-size: 11px; padding: 3px 8px;">
                                                <i class="bi bi-check-circle"></i> Onaylı
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <small style="font-size: 12px; color: #666;">
                                        <?php echo e($product->sku ?? '-'); ?>

                                    </small>
                                </td>
                                <td>
                                    <div style="font-size: 13px; font-weight: 600;">
                                        <?php
                                            $currencySymbol = match($product->currency ?? 'TRY') {
                                                'USD' => '$',
                                                'EUR' => '€',
                                                default => '₺'
                                            };
                                        ?>
                                        <?php echo e(number_format($product->price, 2, ',', '.')); ?> <?php echo e($currencySymbol); ?>

                                    </div>
                                </td>
                                <td>
                                    <span class="<?php echo e(($product->stock_quantity ?? 0) > 10 ? 'text-success' : (($product->stock_quantity ?? 0) > 0 ? 'text-warning' : 'text-danger')); ?>" style="font-size: 13px; font-weight: 500;">
                                        <?php echo e($product->stock_quantity ?? 0); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 12px; padding: 4px 8px;">
                                            İşlemler
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="#" onclick="openEditModal(<?php echo e($product->id); ?>); return false;">
                                                    <i class="bi bi-pencil me-2"></i>Düzenle
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="/urun/<?php echo e($product->slug); ?>" target="_blank">
                                                    <i class="bi bi-eye me-2"></i>Detaya Git
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#" onclick="deleteProduct(<?php echo e($product->id); ?>); return false;">
                                                    <i class="bi bi-trash me-2"></i>Sil
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="card-footer bg-white" style="padding: 12px 16px; border-top: 1px solid #e0e0e0;">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="font-size: 13px; color: #666;">
                        Toplam <?php echo e($products->total()); ?> ürün gösteriliyor
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span style="font-size: 13px; color: #666; margin-right: 8px;">Her Sayfada:</span>
                        <select class="form-select form-select-sm" style="width: auto; font-size: 13px; padding: 4px 8px; height: 28px;" onchange="window.location.href = this.value">
                            <option value="<?php echo e(request()->fullUrlWithQuery(['per_page' => 20])); ?>" <?php echo e(request('per_page', 20) == 20 ? 'selected' : ''); ?>>20 Ürün(ler)</option>
                            <option value="<?php echo e(request()->fullUrlWithQuery(['per_page' => 50])); ?>" <?php echo e(request('per_page') == 50 ? 'selected' : ''); ?>>50 Ürün(ler)</option>
                            <option value="<?php echo e(request()->fullUrlWithQuery(['per_page' => 100])); ?>" <?php echo e(request('per_page') == 100 ? 'selected' : ''); ?>>100 Ürün(ler)</option>
                        </select>
                        <div style="font-size: 13px; color: #666; margin: 0 12px;">
                            Sayfaya Git: 
                            <input type="number" class="form-control form-control-sm d-inline-block" 
                                   style="width: 60px; font-size: 13px; padding: 4px; height: 28px; margin-left: 4px;" 
                                   min="1" max="<?php echo e($products->lastPage()); ?>" 
                                   value="<?php echo e($products->currentPage()); ?>"
                                   onchange="if(this.value >= 1 && this.value <= <?php echo e($products->lastPage()); ?>) { const params = new URLSearchParams(window.location.search); params.set('page', this.value); window.location.href = '<?php echo e(request()->url()); ?>?' + params.toString(); }">
                        </div>
                        <div>
                            <?php echo e($products->links('pagination::bootstrap-4')); ?>

                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-box text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">Henüz ürün bulunmuyor</h4>
                <p class="text-muted">İlk ürününüzü ekleyerek başlayın.</p>
                <a href="<?php echo e(route('vendor.products.create')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>İlk Ürününüzü Ekleyin
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ürünleri Toplu Yükle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Excel dosyası ile ürünlerinizi toplu olarak yükleyebilirsiniz.</p>
                <div class="mb-3">
                    <label for="importFile" class="form-label">Excel Dosyası</label>
                    <input type="file" class="form-control" id="importFile" accept=".xlsx,.xls">
                </div>
                <div class="alert alert-info">
                    <small>
                        <i class="bi bi-info-circle me-1"></i>
                        Desteklenen formatlar: .xlsx, .xls<br>
                        Maksimum dosya boyutu: 10MB
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-primary">Yükle</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil me-2"></i>Ürün Düzenle
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editProductModalBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Yükleniyor...</span>
                    </div>
                    <p class="mt-3">Ürün bilgileri yükleniyor...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>İptal
                </button>
                <button type="button" class="btn btn-primary" onclick="saveProductChanges()">
                    <i class="bi bi-check-circle me-1"></i>Değişiklikleri Kaydet
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// View toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const gridView = document.getElementById('gridView');
    const listView = document.getElementById('listView');
    const gridContent = document.getElementById('gridViewContent');
    const listContent = document.getElementById('listViewContent');

    gridView.addEventListener('change', function() {
        if (this.checked) {
            gridContent.classList.remove('d-none');
            listContent.classList.add('d-none');
        }
    });

    listView.addEventListener('change', function() {
        if (this.checked) {
            listContent.classList.remove('d-none');
            gridContent.classList.add('d-none');
        }
    });

    // Toplu Seçim - Tümünü Seç/Bırak
    const selectAllCheckbox = document.getElementById('selectAll');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.product-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActionsBar();
        });
    }

    // Tek tek seçim değişikliklerini dinle
    const productCheckboxes = document.querySelectorAll('.product-checkbox');
    productCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateBulkActionsBar();
            
            // Tümünü seç checkbox'ını güncelle
            const allChecked = Array.from(productCheckboxes).every(cb => cb.checked);
            const anyChecked = Array.from(productCheckboxes).some(cb => cb.checked);
            
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = anyChecked && !allChecked;
            }
        });
    });
});

let currentProductId = null;

// Toplu İşlem Menüsünü Güncelle
function updateBulkActionsBar() {
    const selectedCheckboxes = document.querySelectorAll('.product-checkbox:checked');
    const bulkActionsBar = document.getElementById('bulkActionsBar');
    const selectedCount = document.getElementById('selectedCount');
    
    if (selectedCheckboxes.length > 0) {
        bulkActionsBar.classList.remove('d-none');
        selectedCount.textContent = selectedCheckboxes.length;
    } else {
        bulkActionsBar.classList.add('d-none');
    }
}

// Seçimi Temizle
function clearSelection() {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    
    const selectAllCheckbox = document.getElementById('selectAll');
    if (selectAllCheckbox) {
        selectAllCheckbox.checked = false;
        selectAllCheckbox.indeterminate = false;
    }
    
    updateBulkActionsBar();
}

// Toplu Ürün Silme
function bulkDeleteProducts() {
    const selectedCheckboxes = document.querySelectorAll('.product-checkbox:checked');
    const productIds = Array.from(selectedCheckboxes).map(cb => cb.value);
    
    if (productIds.length === 0) {
        alert('Lütfen silmek istediğiniz ürünleri seçin.');
        return;
    }
    
    if (!confirm(`${productIds.length} ürünü silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.`)) {
        return;
    }
    
    // CSRF token'ı al
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                     document.querySelector('input[name="_token"]')?.value ||
                     '<?php echo e(csrf_token()); ?>';
    
    // Butonu devre dışı bırak
    const deleteBtn = event.target;
    deleteBtn.disabled = true;
    deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Siliniyor...';
    
    fetch('/satici/products/bulk-delete', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
        body: JSON.stringify({
            product_ids: productIds
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Hata: ' + data.message);
            deleteBtn.disabled = false;
            deleteBtn.innerHTML = '<i class="bi bi-trash me-1"></i>Seçilenleri Sil';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ürünler silinirken bir hata oluştu');
        deleteBtn.disabled = false;
        deleteBtn.innerHTML = '<i class="bi bi-trash me-1"></i>Seçilenleri Sil';
    });
}

// Modal açma fonksiyonu
function openEditModal(productId) {
    currentProductId = productId;
    const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
    const modalBody = document.getElementById('editProductModalBody');
    
    // Yükleniyor göster
    modalBody.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Yükleniyor...</span>
            </div>
            <p class="mt-3">Ürün bilgileri yükleniyor...</p>
        </div>
    `;
    
    modal.show();
    
    // CSRF token'ı al
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                     document.querySelector('input[name="_token"]')?.value ||
                     '<?php echo e(csrf_token()); ?>';
    
    // AJAX ile ürün bilgilerini yükle
    fetch(`/satici/products/${productId}/edit`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        credentials: 'same-origin'
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        console.log('Product main_image:', data.product?.main_image);
        console.log('Gallery data:', data.gallery);
        if (data.success) {
            // Gallery'nin array olduğundan emin ol
            const gallery = Array.isArray(data.gallery) ? data.gallery : [];
            console.log('Final gallery array:', gallery);
            renderEditForm(data.product, data.categories, gallery);
        } else {
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>Hata: ${data.message || 'Ürün bilgileri yüklenemedi'}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        modalBody.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>Ürün bilgileri yüklenirken bir hata oluştu: ${error.message}
            </div>
        `;
    });
}

         // Form render fonksiyonu
         function renderEditForm(product, categories, gallery = []) {
    const modalBody = document.getElementById('editProductModalBody');
    
    // Gallery'nin array olduğundan emin ol
    if (!Array.isArray(gallery)) {
        gallery = [];
    }
    
    let categoryOptions = '<option value="">Kategori Seçin</option>';
    categories.forEach(cat => {
        categoryOptions += `<option value="${cat.id}" ${cat.id == product.category_id ? 'selected' : ''}>${cat.name}</option>`;
    });
    
    modalBody.innerHTML = `
        <form id="editProductForm">
            <!-- Temel Bilgiler -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Temel Bilgiler</h5>
                </div>
                <div class="col-md-6">
                    <label for="edit_name" class="form-label">Ürün Adı <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="edit_name" name="name" value="${product.name || ''}" required>
                </div>
                <div class="col-md-6">
                    <label for="edit_category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select" id="edit_category_id" name="category_id" required>
                        ${categoryOptions}
                    </select>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="edit_sku" class="form-label">SKU</label>
                    <input type="text" class="form-control" id="edit_sku" name="sku" value="${product.sku || ''}">
                </div>
                <div class="col-md-6">
                    <label for="edit_barcode" class="form-label">Barkod <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="edit_barcode" name="barcode" 
                           value="${product.barcode || ''}" 
                           pattern="^[0-9]{8}$|^[0-9]{12,13}$|^[0-9]{14}$"
                           maxlength="14" required>
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> EAN-8 (8 haneli), EAN-13/UPC-A (12-13 haneli) veya ITF-14 (14 haneli)
                    </small>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="edit_short_description" class="form-label">Kısa Açıklama <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="edit_short_description" name="short_description" rows="3" required>${product.short_description || ''}</textarea>
                </div>
                <div class="col-md-6">
                    <label for="edit_long_description" class="form-label">Detaylı Açıklama <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="edit_long_description" name="long_description" rows="3" required>${product.description || ''}</textarea>
                </div>
            </div>

            <!-- Fiyat Bilgileri -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Fiyat Bilgileri</h5>
                </div>
                <div class="col-md-3">
                    <label for="edit_currency" class="form-label">Para Birimi <span class="text-danger">*</span></label>
                    <select class="form-select" id="edit_currency" name="currency" required>
                        <option value="TRY" ${(product.currency || 'TRY') === 'TRY' ? 'selected' : ''}>₺ Türk Lirası</option>
                        <option value="USD" ${product.currency === 'USD' ? 'selected' : ''}>$ Amerikan Doları</option>
                        <option value="EUR" ${product.currency === 'EUR' ? 'selected' : ''}>€ Euro</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="edit_price" class="form-label">Satış Fiyatı (KDV Hariç) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control" id="edit_price" name="price" value="${product.price || ''}" required onkeyup="calculateVAT()">
                </div>
                <div class="col-md-2">
                    <label for="edit_vat_rate" class="form-label">KDV Oranı (%)</label>
                    <select class="form-select" id="edit_vat_rate" name="vat_rate" onchange="calculateVAT()">
                        <option value="0" ${(product.vat_rate || 0) == 0 ? 'selected' : ''}>KDV Yok</option>
                        <option value="1" ${product.vat_rate == 1 ? 'selected' : ''}>%1</option>
                        <option value="10" ${product.vat_rate == 10 ? 'selected' : ''}>%10</option>
                        <option value="20" ${product.vat_rate == 20 ? 'selected' : ''}>%20</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">KDV Dahil Fiyat</label>
                    <div class="input-group">
                        <input type="text" class="form-control bg-light" id="edit_price_with_vat" readonly>
                        <span class="input-group-text bg-success text-white">
                            <i class="bi bi-check-circle"></i>
                        </span>
                    </div>
                    <small class="text-muted">
                        <i class="bi bi-info-circle"></i> Müşterinin ödeyeceği tutar
                    </small>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="edit_compare_price" class="form-label">Karşılaştırma Fiyatı</label>
                    <input type="number" step="0.01" class="form-control" id="edit_compare_price" name="compare_price" value="${product.compare_price || ''}">
                </div>
                <div class="col-md-6">
                    <label for="edit_cost_price" class="form-label">Maliyet Fiyatı</label>
                    <input type="number" step="0.01" class="form-control" id="edit_cost_price" name="cost_price" value="${product.cost_price || ''}">
                </div>
            </div>

            <!-- Stok Bilgileri -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Stok Bilgileri</h5>
                </div>
                <div class="col-md-4">
                    <label for="edit_stock_quantity" class="form-label">Stok Miktarı</label>
                    <input type="number" class="form-control" id="edit_stock_quantity" name="stock_quantity" value="${product.stock_quantity || 0}">
                </div>
                <div class="col-md-4">
                    <label for="edit_min_stock_level" class="form-label">Minimum Stok Seviyesi</label>
                    <input type="number" class="form-control" id="edit_min_stock_level" name="min_stock_level" value="${product.min_stock_level || 0}">
                </div>
                <div class="col-md-4">
                    <label for="edit_weight" class="form-label">Ağırlık (kg)</label>
                    <input type="number" step="0.01" class="form-control" id="edit_weight" name="weight" value="${product.weight || ''}">
                </div>
            </div>

            <!-- Resimler -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Resimler</h5>
                </div>
                
                <!-- Mevcut Resimler -->
                <div class="col-12 mb-3">
                    <label class="form-label">Mevcut Resimler</label>
                    <div class="row" id="existingImages">
                        ${Array.isArray(gallery) && gallery.length > 0 ? gallery.map((image, index) => {
                            // Resim yolunu düzelt
                            let imageUrl = image;
                            console.log('Processing image:', image, 'index:', index);
                            
                            if (image.startsWith('http')) {
                                // URL resimler
                                imageUrl = image;
                                console.log('URL image:', imageUrl);
                            } else if (image.startsWith('/')) {
                                // Zaten tam yol
                                imageUrl = image;
                                console.log('Full path image:', imageUrl);
                            } else {
                                // images/ ile başlıyorsa veya başka bir yol ise başına / ekle
                                imageUrl = '/' + image;
                                console.log('Relative path image:', imageUrl);
                            }
                            
                            return `
                            <div class="col-md-3 mb-2">
                                <div class="position-relative">
                                    <img src="${imageUrl}" 
                                         class="img-thumbnail" style="max-height: 120px; width: 100%; object-fit: cover;" 
                                         alt="Ürün Resmi ${index + 1}"
                                         onerror="this.src='https://via.placeholder.com/120x120?text=Resim+Yok'">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" 
                                            onclick="removeImage('${image}', ${index})" title="Resmi Sil">
                                        <i class="bi bi-x"></i>
                                    </button>
                                    ${index === 0 ? '<span class="badge bg-primary position-absolute bottom-0 start-0 m-1">Ana Resim</span>' : ''}
                                </div>
                            </div>
                            `;
                        }).join('') : '<div class="col-12"><p class="text-muted">Henüz resim yüklenmemiş.</p></div>'}
                    </div>
                </div>
                
                <!-- Yeni Resim Yükleme -->
                <div class="col-12">
                    <label for="edit_images" class="form-label">Yeni Resimler Yükle</label>
                    <input type="file" class="form-control" id="edit_images" name="images[]" accept="image/*" multiple>
                    <small class="form-text text-muted">Birden fazla resim seçebilirsiniz. Yeni resimler mevcut resimlere eklenecektir.</small>
                </div>
            </div>

            <!-- Ürün Özellikleri -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">
                        Ürün Özellikleri
                        <button type="button" class="btn btn-sm btn-outline-primary float-end" onclick="addProductAttribute()">
                            <i class="bi bi-plus-circle"></i> Özellik Ekle
                        </button>
                    </h5>
                </div>
                <div class="col-12">
                    <div id="product-attributes-container">
                        ${renderProductAttributes(product.attributes || {})}
                    </div>
                </div>
            </div>

            <!-- Durum Ayarları -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Durum Ayarları</h5>
                </div>
                <div class="col-md-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1" ${product.is_active ? 'checked' : ''}>
                        <label class="form-check-label" for="edit_is_active">
                            Ürün Aktif
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Not: "Öne Çıkan Ürün" ayarı sadece yönetici tarafından yapılabilir.
                    </small>
                </div>
            </div>
        </form>
    `;
    
    // Barkod validasyonu ekle
    setTimeout(() => {
        const barcodeInput = document.getElementById('edit_barcode');
        if (barcodeInput) {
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
                    if (validateModalBarcode(value)) {
                        this.setCustomValidity('');
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.setCustomValidity('Geçersiz barkod (kontrol hanesi hatalı)');
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    }
                } else {
                    this.setCustomValidity('');
                    this.classList.remove('is-valid', 'is-invalid');
                }
            });
        }
        
        // KDV hesaplamasını ilk yüklemede yap
        calculateVAT();
    }, 100);
}

// KDV Hesaplama Fonksiyonu
function calculateVAT() {
    const priceInput = document.getElementById('edit_price');
    const vatRateSelect = document.getElementById('edit_vat_rate');
    const priceWithVatInput = document.getElementById('edit_price_with_vat');
    
    if (!priceInput || !vatRateSelect || !priceWithVatInput) {
        return;
    }
    
    const price = parseFloat(priceInput.value) || 0;
    const vatRate = parseFloat(vatRateSelect.value) || 0;
    
    // KDV hesapla
    const vatAmount = price * (vatRate / 100);
    const priceWithVat = price + vatAmount;
    
    // KDV dahil fiyatı göster
    if (price > 0) {
        priceWithVatInput.value = priceWithVat.toFixed(2) + ' (KDV: ' + vatAmount.toFixed(2) + ')';
    } else {
        priceWithVatInput.value = '0.00';
    }
}

// Ürün özelliklerini render et
function renderProductAttributes(attributes) {
    let html = '';
    let attributeIndex = 0;
    
    // Attributes boş mu veya object değil mi kontrol et
    if (!attributes || typeof attributes !== 'object') {
        return '<p class="text-muted">Henüz ürün özelliği eklenmemiş.</p>';
    }
    
    // "Ürün Özellikleri" anahtarını kontrol et (XML'den gelen teknik özellikler)
    if (attributes['Ürün Özellikleri']) {
        const technicalSpecs = attributes['Ürün Özellikleri'];
        html += `
            <div class="card mb-3">
                <div class="card-header bg-info text-white">
                    <i class="bi bi-cpu"></i> Teknik Özellikler (XML'den Aktarılan)
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="35%">Özellik</th>
                                    <th width="55%">Değer</th>
                                    <th width="10%" class="text-center">İşlem</th>
                                </tr>
                            </thead>
                            <tbody id="technical-specs-tbody">
        `;
        
        for (const [key, value] of Object.entries(technicalSpecs)) {
            html += `
                <tr class="attribute-row" data-index="${attributeIndex}">
                    <td>
                        <input type="text" class="form-control form-control-sm" name="attribute_keys[]" 
                               value="${escapeHtml(key)}" placeholder="Özellik Adı">
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="attribute_values[]" 
                               value="${escapeHtml(value)}" placeholder="Değer">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeAttribute(${attributeIndex})" title="Sil">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            attributeIndex++;
        }
        
        html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
    }
    
    // Diğer attributes
    const otherKeys = Object.keys(attributes).filter(k => k !== 'Ürün Özellikleri');
    if (otherKeys.length > 0) {
        html += `
            <div class="card mb-3">
                <div class="card-header bg-secondary text-white">
                    <i class="bi bi-list-ul"></i> Diğer Özellikler
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="35%">Özellik</th>
                                    <th width="55%">Değer</th>
                                    <th width="10%" class="text-center">İşlem</th>
                                </tr>
                            </thead>
                            <tbody id="other-attributes-tbody">
        `;
        
        for (const key of otherKeys) {
            const value = attributes[key];
            // Nested object ise atla
            if (typeof value === 'object') continue;
            
            html += `
                <tr class="attribute-row" data-index="${attributeIndex}">
                    <td>
                        <input type="text" class="form-control form-control-sm" name="attribute_keys[]" 
                               value="${escapeHtml(key)}" placeholder="Özellik Adı">
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="attribute_values[]" 
                               value="${escapeHtml(value)}" placeholder="Değer">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeAttribute(${attributeIndex})" title="Sil">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            attributeIndex++;
        }
        
        html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
    }
    
    if (html === '') {
        return '<p class="text-muted">Henüz ürün özelliği eklenmemiş. "Özellik Ekle" butonuna tıklayarak yeni özellik ekleyebilirsiniz.</p>';
    }
    
    return html;
}

// HTML escape fonksiyonu
function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Yeni özellik ekle
function addProductAttribute() {
    const container = document.getElementById('product-attributes-container');
    const existingRows = container.querySelectorAll('.attribute-row');
    const newIndex = existingRows.length;
    
    // Eğer container'da sadece "Henüz ürün özelliği eklenmemiş" mesajı varsa, yeni tablo oluştur
    if (container.querySelector('p.text-muted')) {
        container.innerHTML = `
            <div class="card mb-3">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-plus-circle"></i> Manuel Eklenen Özellikler
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="35%">Özellik</th>
                                    <th width="55%">Değer</th>
                                    <th width="10%" class="text-center">İşlem</th>
                                </tr>
                            </thead>
                            <tbody id="manual-attributes-tbody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
    }
    
    // Manuel özellikler tablosunu bul veya oluştur
    let tbody = document.getElementById('manual-attributes-tbody');
    if (!tbody) {
        // Eğer manuel özellikler tablosu yoksa, container'a ekle
        const newCard = document.createElement('div');
        newCard.className = 'card mb-3';
        newCard.innerHTML = `
            <div class="card-header bg-success text-white">
                <i class="bi bi-plus-circle"></i> Manuel Eklenen Özellikler
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="35%">Özellik</th>
                                <th width="55%">Değer</th>
                                <th width="10%" class="text-center">İşlem</th>
                            </tr>
                        </thead>
                        <tbody id="manual-attributes-tbody">
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        container.appendChild(newCard);
        tbody = document.getElementById('manual-attributes-tbody');
    }
    
    // Yeni satır ekle
    const newRow = document.createElement('tr');
    newRow.className = 'attribute-row';
    newRow.setAttribute('data-index', newIndex);
    newRow.innerHTML = `
        <td>
            <input type="text" class="form-control form-control-sm" name="attribute_keys[]" 
                   placeholder="Özellik Adı (örn: Renk, Beden, Malzeme)">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="attribute_values[]" 
                   placeholder="Değer (örn: Siyah, XL, Pamuk)">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeAttribute(${newIndex})" title="Sil">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
}

// Özellik sil
function removeAttribute(index) {
    const row = document.querySelector(`.attribute-row[data-index="${index}"]`);
    if (row) {
        const tbody = row.closest('tbody');
        row.remove();
        
        // Eğer tbody boşaldıysa, kartı da sil
        if (tbody && tbody.querySelectorAll('.attribute-row').length === 0) {
            const card = tbody.closest('.card');
            if (card) {
                card.remove();
            }
        }
    }
    
    // Eğer hiç özellik kalmadıysa, bilgi mesajı göster
    const container = document.getElementById('product-attributes-container');
    if (container.querySelectorAll('.attribute-row').length === 0) {
        container.innerHTML = '<p class="text-muted">Henüz ürün özelliği eklenmemiş. "Özellik Ekle" butonuna tıklayarak yeni özellik ekleyebilirsiniz.</p>';
    }
}

// Modal için barkod doğrulama fonksiyonu
function validateModalBarcode(barcode) {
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

// Değişiklikleri kaydet
function saveProductChanges() {
    if (!currentProductId) return;
    
    const form = document.getElementById('editProductForm');
    const formData = new FormData(form);
    
    // Checkbox değerlerini kontrol et
    if (!document.getElementById('edit_is_active').checked) {
        formData.set('is_active', '0');
    }
    // is_featured kaldırıldı - sadece admin ayarlayabilir
    
    // Ürün özelliklerini topla ve JSON olarak ekle
    const attributeKeys = document.querySelectorAll('input[name="attribute_keys[]"]');
    const attributeValues = document.querySelectorAll('input[name="attribute_values[]"]');
    const attributes = {};
    
    attributeKeys.forEach((keyInput, index) => {
        const key = keyInput.value.trim();
        const value = attributeValues[index]?.value.trim();
        
        if (key && value) {
            attributes[key] = value;
        }
    });
    
    // Attributes'ı JSON string olarak ekle
    formData.append('attributes', JSON.stringify(attributes));
    
    // CSRF token ekle
    formData.append('_method', 'PUT');
    
    // Kaydet butonunu devre dışı bırak
    const saveBtn = event.target;
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="spinner-border spinner-border-sm me-1"></i>Kaydediliyor...';
    
    // CSRF token'ı al
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                     document.querySelector('input[name="_token"]')?.value ||
                     '<?php echo e(csrf_token()); ?>';
    
    fetch(`/satici/products/${currentProductId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Modal'ı kapat
            const modal = bootstrap.Modal.getInstance(document.getElementById('editProductModal'));
            modal.hide();
            
            // Sayfayı yenile
            location.reload();
        } else {
            // Validation hatalarını göster
            let errorMessage = data.message || 'Ürün güncellenirken bir hata oluştu';
            
            if (data.errors) {
                errorMessage += '\n\nHatalar:\n';
                for (const [field, messages] of Object.entries(data.errors)) {
                    errorMessage += `- ${field}: ${messages.join(', ')}\n`;
                }
            }
            
            alert(errorMessage);
            console.error('Validation errors:', data.errors);
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Değişiklikleri Kaydet';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ürün güncellenirken bir hata oluştu: ' + error.message);
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Değişiklikleri Kaydet';
    });
}

         // Resim silme fonksiyonu
         function removeImage(imagePath, index) {
             if (confirm('Bu resmi silmek istediğinizden emin misiniz?')) {
                fetch(`/satici/products/${currentProductId}/remove-image`, {
                     method: 'POST',
                     headers: {
                         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                         'Content-Type': 'application/json',
                     },
                     credentials: 'same-origin',
                     body: JSON.stringify({
                         image_path: imagePath,
                         image_index: index
                     })
                 })
                 .then(response => response.json())
                 .then(data => {
                     if (data.success) {
                         // Resmi DOM'dan kaldır
                         const imageElement = document.querySelector(`img[src="${imagePath.startsWith('/') ? imagePath : '/' + imagePath}"]`);
                         if (imageElement) {
                             imageElement.closest('.col-md-3').remove();
                         }
                         
                         // Eğer hiç resim kalmadıysa mesaj göster
                         const existingImages = document.getElementById('existingImages');
                         if (existingImages.children.length === 0) {
                             existingImages.innerHTML = '<div class="col-12"><p class="text-muted">Henüz resim yüklenmemiş.</p></div>';
                         }
                     } else {
                         alert('Hata: ' + data.message);
                     }
                 })
                 .catch(error => {
                     console.error('Error:', error);
                     alert('Resim silinirken bir hata oluştu');
                 });
             }
         }

         function deleteProduct(productId) {
    if (confirm('Bu ürünü silmek istediğinizden emin misiniz?')) {
        fetch(`/satici/products/${productId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            credentials: 'same-origin',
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

// Tüm Ürünleri Sil
function deleteAllProducts() {
    if (confirm('⚠️ DİKKAT! Tüm ürünlerinizi silmek üzeresiniz. Bu işlem geri alınamaz!\n\nDevam etmek istediğinizden emin misiniz?')) {
        // İkinci onay
        if (confirm('Son kez soruyoruz: TÜM ÜRÜNLERİNİZ SİLİNECEK!\n\nBu işlemi onaylıyor musunuz?')) {
            // Butonu devre dışı bırak
            const deleteBtn = document.getElementById('deleteAllProductsBtn');
            deleteBtn.disabled = true;
            deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Siliniyor...';
            
            // CSRF token'ı al
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                             document.querySelector('input[name="_token"]')?.value ||
                             '<?php echo e(csrf_token()); ?>';
            
            // AJAX isteği gönder
            fetch('/satici/products-delete-all', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    window.location.reload();
                } else {
                    alert('❌ Hata: ' + data.message);
                    deleteBtn.disabled = false;
                    deleteBtn.innerHTML = '<i class="bi bi-trash-fill me-1"></i>Tüm Ürünleri Sil';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Bir hata oluştu. Lütfen tekrar deneyin.');
                deleteBtn.disabled = false;
                deleteBtn.innerHTML = '<i class="bi bi-trash-fill me-1"></i>Tüm Ürünleri Sil';
            });
        }
    }
}
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/products/index.blade.php ENDPATH**/ ?>