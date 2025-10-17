@extends('layouts.app')
@section('title', $category->name . ' - Ticaret Marketplace')
@section('description', $category->description)
@section('styles')
    <style>
        :root {
            --alibaba-orange: #FF6A00;
            --alibaba-dark-orange: #E55A00;
            --alibaba-blue: #1890FF;
            --alibaba-dark-blue: #096DD9;
            --alibaba-gray: #F5F5F5;
            --alibaba-dark-gray: #262626;
            --alibaba-text: #333333;
            --alibaba-light-gray: #FAFAFA;
            --alibaba-border: #E8E8E8;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--alibaba-light-gray);
            color: var(--alibaba-text);
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%) !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: none;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .breadcrumb-section {
            background: white;
            border-bottom: 1px solid var(--alibaba-border);
        }
        
        .breadcrumb {
            margin-bottom: 0;
        }
        
        .breadcrumb-item a {
            color: var(--alibaba-orange);
            text-decoration: none;
        }
        
        .breadcrumb-item a:hover {
            text-decoration: underline;
        }
        
        .breadcrumb-item.active {
            color: var(--alibaba-text);
        }
        
        .category-header {
            background: white;
            padding: 2rem 0;
            border-bottom: 1px solid var(--alibaba-border);
        }
        
        .category-icon {
            font-size: 3rem;
            color: var(--alibaba-orange);
            margin-bottom: 1rem;
        }
        
        .category-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--alibaba-text);
            margin-bottom: 1rem;
        }
        
        .category-description {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 1.5rem;
        }
        
        .category-stats {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--alibaba-orange);
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }
        
        .sidebar-card {
            background: white;
            border: 1px solid var(--alibaba-border);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
        }
        
        .sidebar-card .card-header {
            background: var(--alibaba-gray);
            border-bottom: 1px solid var(--alibaba-border);
            font-weight: 600;
            color: var(--alibaba-text);
        }
        
        .sidebar-card .list-unstyled li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .sidebar-card .list-unstyled li:last-child {
            border-bottom: none;
        }
        
        .sidebar-card .list-unstyled a {
            color: var(--alibaba-text);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .sidebar-card .list-unstyled a:hover {
            color: var(--alibaba-orange);
        }
        
        .product-card {
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid var(--alibaba-border);
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-color: var(--alibaba-orange);
        }
        
        .card-img-top {
            height: 200px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
            transition: transform 0.3s ease;
        }
        
        .card-img-top-container a:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .card-body {
            padding: 1.25rem;
        }
        
        .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--alibaba-text);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        
        .card-text {
            font-size: 0.875rem;
            color: #666;
            line-height: 1.4;
        }
        
        .price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--alibaba-orange);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            border: none;
            border-radius: 6px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--alibaba-dark-orange) 0%, #CC4A00 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 106, 0, 0.3);
        }
        
        .btn-outline-success {
            border-color: #52C41A;
            color: #52C41A;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-success:hover {
            background-color: #52C41A;
            border-color: #52C41A;
            transform: translateY(-2px);
        }
        
        .rating {
            margin-bottom: 0.75rem;
        }
        
        .rating .bi-star-fill {
            color: #FFD700;
        }
        
        .pagination .page-link {
            color: var(--alibaba-orange);
            border-color: var(--alibaba-border);
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--alibaba-orange);
            border-color: var(--alibaba-orange);
        }
        
        .pagination .page-link:hover {
            color: var(--alibaba-dark-orange);
            background-color: var(--alibaba-gray);
            border-color: var(--alibaba-border);
        }
        
        .footer {
            background: var(--alibaba-dark-gray);
            color: white;
            padding: 3rem 0 2rem;
        }
        
        .footer h5 {
            color: var(--alibaba-orange);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .container {
            max-width: 1200px;
        }
        
        /* Accordion Custom Styles */
        .accordion-button {
            background-color: var(--alibaba-light-gray);
            border: none;
            padding: 1rem 1.25rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .accordion-button:not(.collapsed) {
            background-color: var(--alibaba-orange);
            color: white;
            box-shadow: none;
        }
        
        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 106, 0, 0.25);
        }
        
        .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23FF6A00'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
            transition: transform 0.3s ease;
        }
        
        .accordion-button:not(.collapsed)::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }
        
        .accordion-body {
            background-color: white;
            border-top: 1px solid var(--alibaba-border);
        }
        
        .accordion-item {
            border: 1px solid var(--alibaba-border);
            margin-bottom: 0.5rem;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .accordion-item:last-child {
            margin-bottom: 0;
        }
        
        .accordion-body a:hover {
            color: var(--alibaba-orange) !important;
        }
        
        .accordion-body a:hover i {
            color: var(--alibaba-orange) !important;
        }
    </style>
@endsection

@section('content')
    <!-- Navigation (Top menu) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">Ticaret Marketplace</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Ana Sayfa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/categories">Kategoriler</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/catalog">Ürünler</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb Section -->
    <section class="breadcrumb-section py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Ana Sayfa</a></li>
                    <li class="breadcrumb-item"><a href="/categories">Kategoriler</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $category->name ?></li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Category Header -->
    <section class="category-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="category-icon">
                        <i class="bi <?= $category->icon ?>"></i>
                    </div>
                    <h1 class="category-title"><?= $category->name ?></h1>
                    <p class="category-description"><?= $category->description ?></p>
                    <div class="category-stats">
                        <div class="stat-item">
                            <div class="stat-number"><?= $category->products_count ?></div>
                            <div class="stat-label">Ürün</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?= count($category->subcategories) ?></div>
                            <div class="stat-label">Alt Kategori</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?= count($products) ?></div>
                            <div class="stat-label">Gösterilen</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3">
                    <div class="sidebar-card">
                        <div class="card-header">
                            <h5><i class="bi bi-list-ul me-2"></i>Alt Kategoriler</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="accordion" id="categoryAccordion">
                                <?php foreach ($category->subcategories as $index => $subcategory): ?>
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header" id="heading<?= $index ?>">
                                        <button class="accordion-button collapsed fw-bold text-primary" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#collapse<?= $index ?>" 
                                                aria-expanded="false" 
                                                aria-controls="collapse<?= $index ?>">
                                            <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                                <span><?= $subcategory->name ?></span>
                                                <span class="badge bg-primary ms-2"><?= $subcategory->products_count ?></span>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $index ?>" 
                                         class="accordion-collapse collapse" 
                                         aria-labelledby="heading<?= $index ?>" 
                                         data-bs-parent="#categoryAccordion">
                                        <div class="accordion-body pt-0">
                                            <?php if (isset($subcategory->sub_subcategories) && !empty($subcategory->sub_subcategories)): ?>
                                            <ul class="list-unstyled">
                                                <?php foreach ($subcategory->sub_subcategories as $sub_subcategory): ?>
                                                <li class="mb-2">
                                                    <a href="/category/<?= $subcategory->slug ?>/<?= \Illuminate\Support\Str::slug($sub_subcategory) ?>" class="text-decoration-none text-dark small d-flex align-items-center">
                                                        <i class="bi bi-chevron-right me-2 text-muted" style="font-size: 0.7rem;"></i>
                                                        <?= $sub_subcategory ?>
                                                    </a>
                                                </li>
                                                <?php endforeach; ?>
                                            </ul>
                                            <?php else: ?>
                                            <p class="text-muted small mb-0">Alt kategori bulunmuyor.</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="sidebar-card">
                        <div class="card-header">
                            <h5><i class="bi bi-funnel me-2"></i>Filtreler</h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="/category/<?= $category->slug ?>">
                                <div class="mb-3">
                                    <label class="form-label">Fiyat Aralığı</label>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="number" step="0.01" name="price_min" value="<?= htmlspecialchars($_GET['price_min'] ?? '') ?>" class="form-control form-control-sm" placeholder="Min">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="0.01" name="price_max" value="<?= htmlspecialchars($_GET['price_max'] ?? '') ?>" class="form-control form-control-sm" placeholder="Max">
                                        </div>
                                    </div>
                                </div>

                                <?php if(isset($filterableAttributes) && count($filterableAttributes)): ?>
                                <?php foreach($filterableAttributes as $attr): ?>
                                    <div class="mb-3">
                                        <label class="form-label"><?= $attr->name ?></label>
                                        <?php if(in_array($attr->type, ['select','multiselect'])): ?>
                                            <select class="form-select form-select-sm" name="attr_<?= $attr->id ?><?= $attr->type==='multiselect' ? '[]' : '' ?>" <?= $attr->type==='multiselect' ? 'multiple' : '' ?>>
                                                <option value="">Seçiniz</option>
                                                <?php foreach(($attr->options ?? []) as $opt): ?>
                                                    <?php $selected = isset($_GET['attr_'.$attr->id]) && ((is_array($_GET['attr_'.$attr->id]) && in_array($opt, $_GET['attr_'.$attr->id])) || $_GET['attr_'.$attr->id] === $opt); ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>" <?= $selected ? 'selected' : '' ?>><?= $opt ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php elseif($attr->type === 'number'): ?>
                                            <input type="number" name="attr_<?= $attr->id ?>" value="<?= htmlspecialchars($_GET['attr_'.$attr->id] ?? '') ?>" class="form-control form-control-sm">
                                        <?php elseif($attr->type === 'boolean'): ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="1" id="attr_<?= $attr->id ?>" name="attr_<?= $attr->id ?>" <?= (($_GET['attr_'.$attr->id] ?? '')==='1') ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="attr_<?= $attr->id ?>">Evet</label>
                                            </div>
                                        <?php else: ?>
                                            <input type="text" name="attr_<?= $attr->id ?>" value="<?= htmlspecialchars($_GET['attr_'.$attr->id] ?? '') ?>" class="form-control form-control-sm">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                                <?php endif; ?>

                                <button class="btn btn-primary btn-sm w-100">Filtrele</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3><?= $category->name ?> Ürünleri</h3>
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" style="width: auto;">
                                <option>En Yeni</option>
                                <option>En Popüler</option>
                                <option>Fiyat (Düşük → Yüksek)</option>
                                <option>Fiyat (Yüksek → Düşük)</option>
                                <option>En Çok Satan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row g-4">
                        <?php foreach ($products as $product): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="card product-card h-100">
                                <div class="card-img-top-container">
                                    <a href="/urun/<?= $product->slug ?? createSlug($product->name) ?>-<?= $product->id ?>" class="d-block">
                                        <img src="<?= $product->image_url ?>" 
                                             alt="<?= $product->name ?>" 
                                             class="card-img-top">
                                    </a>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= $product->name ?></h5>
                                    <p class="card-text text-muted"><?= $product->short_description ?></p>
                                    <div class="rating mb-2">
                                        <?php for($j = 1; $j <= 5; $j++): ?>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        <?php endfor; ?>
                                        <span class="ms-2 text-muted">(<?= $product->rating ?>)</span>
                                    </div>
                                    <div class="price mb-3">
                                        <strong class="text-primary"><?= number_format($product->price) ?> ₺</strong>
                                        <?php if ($product->compare_price > $product->price): ?>
                                            <small class="text-muted text-decoration-line-through ms-2"><?= number_format($product->compare_price) ?> ₺</small>
                                        <?php endif; ?>
                                    </div>
                                    <div class="vendor-info mb-3">
                                        <small class="text-muted">Satıcı: <?= $product->vendor_name ?></small>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="d-grid gap-2">
                                            <a href="/urun/<?= $product->slug ?? createSlug($product->name) ?>-<?= $product->id ?>" class="btn btn-primary">
                                                <i class="bi bi-eye me-2"></i>Detayları Gör
                                            </a>
                                            <button class="btn btn-outline-success add-to-cart" data-product-id="<?= $product->id ?>">
                                                <i class="bi bi-cart-plus me-2"></i>Sepete Ekle
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <nav aria-label="Page navigation" class="mt-5">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled"><a class="page-link" href="#">Önceki</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">Sonraki</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Add to cart functionality
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('add-to-cart') || e.target.closest('.add-to-cart')) {
                e.preventDefault();
                const button = e.target.classList.contains('add-to-cart') ? e.target : e.target.closest('.add-to-cart');
                const productId = button.dataset.productId;
                alert('Ürün sepete eklendi! Ürün ID: ' + productId);
            }
        });
    </script>
@endsection