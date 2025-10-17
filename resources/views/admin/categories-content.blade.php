<?php
// Basit kategori yapısı - sadece 2 seviye
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=ticaret', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Ana kategorileri çek
    $stmt = $pdo->prepare("
        SELECT 
            c.*,
            1 as level,
            (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as products_count,
            0 as views
        FROM categories c 
        WHERE c.is_active = 1 AND c.parent_id IS NULL
        ORDER BY c.sort_order, c.name
    ");
    $stmt->execute();
    $mainCategories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Alt kategorileri çek (2. seviye)
    $stmt2 = $pdo->prepare("
        SELECT 
            c.*,
            2 as level,
            (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as products_count,
            0 as views
        FROM categories c 
        WHERE c.is_active = 1 AND c.parent_id IN (SELECT id FROM categories WHERE parent_id IS NULL)
        ORDER BY c.sort_order, c.name
    ");
    $stmt2->execute();
    $subCategories = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    // Alt-alt kategorileri çek (3. seviye)
    $stmt3 = $pdo->prepare("
        SELECT 
            c.*,
            3 as level,
            (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as products_count,
            0 as views
        FROM categories c 
        WHERE c.is_active = 1 AND c.parent_id IN (
            SELECT id FROM categories WHERE parent_id IN (SELECT id FROM categories WHERE parent_id IS NULL)
        )
        ORDER BY c.sort_order, c.name
    ");
    $stmt3->execute();
    $subSubCategories = $stmt3->fetchAll(PDO::FETCH_ASSOC);
    
    // En alt kategorileri çek (4. seviye)
    $stmt4 = $pdo->prepare("
        SELECT 
            c.*,
            4 as level,
            (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as products_count,
            0 as views
        FROM categories c 
        WHERE c.is_active = 1 AND c.parent_id IN (
            SELECT id FROM categories WHERE parent_id IN (
                SELECT id FROM categories WHERE parent_id IN (SELECT id FROM categories WHERE parent_id IS NULL)
            )
        )
        ORDER BY c.sort_order, c.name
    ");
    $stmt4->execute();
    $subSubSubCategories = $stmt4->fetchAll(PDO::FETCH_ASSOC);
    
    // Tüm kategorileri birleştir
    $allCategories = array_merge($mainCategories, $subCategories, $subSubCategories, $subSubSubCategories);
    
} catch (Exception $e) {
    $mainCategories = [];
    $subCategories = [];
    $subSubCategories = [];
    $subSubSubCategories = [];
    $allCategories = [];
}
?>

<!-- Kategoriler İçeriği -->
<div class="container-fluid">
    <!-- İstatistik Kartları -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title" id="mainCategoriesCount"><?php echo count($mainCategories); ?></h4>
                            <p class="card-text">Ana Kategori</p>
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
                            <h4 class="card-title" id="subCategoriesCount"><?php echo count($subCategories); ?></h4>
                            <p class="card-text">Alt Kategori</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-tag fs-1"></i>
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
                            <h4 class="card-title" id="totalProductsCount"><?php echo count($allCategories); ?></h4>
                            <p class="card-text">Toplam Kategori</p>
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
                            <h4 class="card-title" id="totalViewsCount"><?php echo array_sum(array_column($allCategories, 'views')); ?></h4>
                            <p class="card-text">Toplam Görüntülenme</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-eye fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Arama ve Filtreler -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" id="searchInput" placeholder="Kategori ara...">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="levelFilter">
                <option value="">Tüm Seviyeler</option>
                <option value="1">Ana Kategori</option>
                <option value="2">Alt Kategori</option>
                <option value="3">En Alt Kategori</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="statusFilter">
                <option value="">Tüm Durumlar</option>
                <option value="active">Aktif</option>
                <option value="inactive">Pasif</option>
            </select>
        </div>
    </div>

    <!-- Görünüm Seçenekleri -->
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-primary active" onclick="showMainCategories()">Ana Kategoriler</button>
                <button type="button" class="btn btn-outline-warning" onclick="showSubCategories()">Alt Kategoriler</button>
                <button type="button" class="btn btn-outline-secondary" onclick="showSubSubCategories()">En Alt Kategoriler</button>
            </div>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-success" onclick="showAddCategoryModal()">
                <i class="bi bi-plus-circle"></i> Yeni Kategori
            </button>
            <button class="btn btn-outline-primary" onclick="toggleTreeView()">
                <i class="bi bi-diagram-3"></i> Ağaç Görünümü
            </button>
            <button class="btn btn-outline-info" onclick="expandAllTree()">
                <i class="bi bi-arrows-expand"></i> Tümünü Aç
            </button>
            <button class="btn btn-outline-secondary" onclick="collapseAllTree()">
                <i class="bi bi-arrows-collapse"></i> Tümünü Kapat
            </button>
        </div>
    </div>

    <!-- Kategori Listesi -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kategoriler</h5>
            <div class="d-flex align-items-center">
                <span class="text-muted me-3" id="showingInfo"><?php echo count($allCategories); ?> kategori gösteriliyor</span>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" onclick="bulkEdit()" disabled id="bulkEditBtn">
                        <i class="bi bi-pencil"></i> Düzenle
                    </button>
                    <button class="btn btn-outline-success" onclick="bulkActivate()" disabled id="bulkActivateBtn">
                        <i class="bi bi-check-circle"></i> Aktif Et
                    </button>
                    <button class="btn btn-outline-warning" onclick="bulkDeactivate()" disabled id="bulkDeactivateBtn">
                        <i class="bi bi-x-circle"></i> Pasif Et
                    </button>
                    <button class="btn btn-outline-danger" onclick="bulkDelete()" disabled id="bulkDeleteBtn">
                        <i class="bi bi-trash"></i> Sil
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Ağaç Görünümü -->
            <div id="treeView" style="display: block;">
                <div class="tree-container" id="treeContainer">
                    <!-- Basit 2 Seviye Kategori Yapısı -->
                    <div id="mainCategoriesView">
                        <?php foreach($mainCategories as $mainCat): ?>
                        <div class="tree-node main-category">
                            <div class="tree-item">
                                <div class="tree-toggle" onclick="toggleCategory(<?php echo $mainCat['id']; ?>)">
                                    <i class="bi bi-chevron-right"></i>
                                </div>
                                <div class="tree-content">
                                    <div class="d-flex align-items-center">
                                        <input type="checkbox" class="form-check-input category-checkbox me-2" data-id="<?php echo $mainCat['id']; ?>">
                                        <i class="bi bi-shop me-2"></i>
                                        <span class="fw-bold"><?php echo htmlspecialchars($mainCat['name']); ?></span>
                                        <span class="badge bg-primary ms-2">Ana Kategori</span>
                                        <span class="badge bg-info ms-1"><?php echo $mainCat['products_count'] ?? 0; ?> ürün</span>
                                        <span class="badge bg-success ms-1"><?php echo $mainCat['views'] ?? 0; ?> görüntülenme</span>
                                        <span class="badge bg-success ms-1">Aktif</span>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary btn-sm" onclick="editCategory(<?php echo $mainCat['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info btn-sm" onclick="viewCategory(<?php echo $mainCat['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory(<?php echo $mainCat['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="tree-children" id="children-<?php echo $mainCat['id']; ?>" style="display: none;">
                                <?php foreach($subCategories as $subCat): ?>
                                    <?php if($subCat['parent_id'] == $mainCat['id']): ?>
                                    <div class="tree-node sub-category">
                                        <div class="tree-item">
                                            <div class="tree-toggle" onclick="toggleSubCategory(<?php echo $subCat['id']; ?>)">
                                                <i class="bi bi-chevron-right"></i>
                                            </div>
                                            <div class="tree-content">
                                                <div class="d-flex align-items-center">
                                                    <input type="checkbox" class="form-check-input category-checkbox me-2" data-id="<?php echo $subCat['id']; ?>">
                                                    <i class="bi bi-tag me-2"></i>
                                                    <span class="fw-bold"><?php echo htmlspecialchars($subCat['name']); ?></span>
                                                    <span class="badge bg-warning ms-2">Alt Kategori</span>
                                                    <span class="badge bg-info ms-1"><?php echo $subCat['products_count'] ?? 0; ?> ürün</span>
                                                    <span class="badge bg-success ms-1"><?php echo $subCat['views'] ?? 0; ?> görüntülenme</span>
                                                    <span class="badge bg-success ms-1">Aktif</span>
                                                </div>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-primary btn-sm" onclick="editCategory(<?php echo $subCat['id']; ?>)">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-outline-info btn-sm" onclick="viewCategory(<?php echo $subCat['id']; ?>)">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory(<?php echo $subCat['id']; ?>)">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tree-children" id="sub-children-<?php echo $subCat['id']; ?>" style="display: none;">
                                            <?php foreach($subSubCategories as $subSubCat): ?>
                                                <?php if($subSubCat['parent_id'] == $subCat['id']): ?>
                                                <div class="tree-node sub-sub-category">
                                                    <div class="tree-item">
                                                        <div class="tree-toggle" onclick="toggleSubSubCategory(<?php echo $subSubCat['id']; ?>)">
                                                            <i class="bi bi-chevron-right"></i>
                                                        </div>
                                                        <div class="tree-content">
                                                            <div class="d-flex align-items-center">
                                                                <input type="checkbox" class="form-check-input category-checkbox me-2" data-id="<?php echo $subSubCat['id']; ?>">
                                                                <i class="bi bi-tags me-2"></i>
                                                                <span class="fw-bold"><?php echo htmlspecialchars($subSubCat['name']); ?></span>
                                                                <span class="badge bg-secondary ms-2">3. Seviye</span>
                                                                <span class="badge bg-info ms-1"><?php echo $subSubCat['products_count'] ?? 0; ?> ürün</span>
                                                                <span class="badge bg-success ms-1"><?php echo $subSubCat['views'] ?? 0; ?> görüntülenme</span>
                                                                <span class="badge bg-success ms-1">Aktif</span>
                                                            </div>
                                                            <div class="btn-group btn-group-sm">
                                                                <button class="btn btn-outline-primary btn-sm" onclick="editCategory(<?php echo $subSubCat['id']; ?>)">
                                                                    <i class="bi bi-pencil"></i>
                                                                </button>
                                                                <button class="btn btn-outline-info btn-sm" onclick="viewCategory(<?php echo $subSubCat['id']; ?>)">
                                                                    <i class="bi bi-eye"></i>
                                                                </button>
                                                                <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory(<?php echo $subSubCat['id']; ?>)">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tree-children" id="sub-sub-children-<?php echo $subSubCat['id']; ?>" style="display: none;">
                                                        <?php foreach($subSubSubCategories as $subSubSubCat): ?>
                                                            <?php if($subSubSubCat['parent_id'] == $subSubCat['id']): ?>
                                                            <div class="tree-node sub-sub-sub-category">
                                                                <div class="tree-item">
                                                                    <div class="tree-content">
                                                                        <div class="d-flex align-items-center">
                                                                            <input type="checkbox" class="form-check-input category-checkbox me-2" data-id="<?php echo $subSubSubCat['id']; ?>">
                                                                            <i class="bi bi-tag-fill me-2"></i>
                                                                            <span class="fw-bold"><?php echo htmlspecialchars($subSubSubCat['name']); ?></span>
                                                                            <span class="badge bg-dark ms-2">4. Seviye</span>
                                                                            <span class="badge bg-info ms-1"><?php echo $subSubSubCat['products_count'] ?? 0; ?> ürün</span>
                                                                            <span class="badge bg-success ms-1"><?php echo $subSubSubCat['views'] ?? 0; ?> görüntülenme</span>
                                                                            <span class="badge bg-success ms-1">Aktif</span>
                                                                        </div>
                                                                        <div class="btn-group btn-group-sm">
                                                                            <button class="btn btn-outline-primary btn-sm" onclick="editCategory(<?php echo $subSubSubCat['id']; ?>)">
                                                                                <i class="bi bi-pencil"></i>
                                                                            </button>
                                                                            <button class="btn btn-outline-info btn-sm" onclick="viewCategory(<?php echo $subSubSubCat['id']; ?>)">
                                                                                <i class="bi bi-eye"></i>
                                                                            </button>
                                                                            <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory(<?php echo $subSubSubCat['id']; ?>)">
                                                                                <i class="bi bi-trash"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Alt Kategoriler -->
                    <div id="subCategoriesView" style="display: none;">
                        <?php foreach($subCategories as $subCat): ?>
                        <div class="tree-node sub-category">
                            <div class="tree-item">
                                <div class="tree-content">
                                    <div class="d-flex align-items-center">
                                        <input type="checkbox" class="form-check-input category-checkbox me-2" data-id="<?php echo $subCat['id']; ?>">
                                        <i class="bi bi-tag me-2"></i>
                                        <span class="fw-bold"><?php echo htmlspecialchars($subCat['name']); ?></span>
                                        <span class="badge bg-warning ms-2">Alt Kategori</span>
                                        <span class="badge bg-info ms-1"><?php echo $subCat['products_count'] ?? 0; ?> ürün</span>
                                        <span class="badge bg-success ms-1"><?php echo $subCat['views'] ?? 0; ?> görüntülenme</span>
                                        <span class="badge bg-success ms-1">Aktif</span>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary btn-sm" onclick="editCategory(<?php echo $subCat['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info btn-sm" onclick="viewCategory(<?php echo $subCat['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory(<?php echo $subCat['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- En Alt Kategoriler -->
                    <div id="subSubCategoriesView" style="display: none;">
                        <?php foreach($subSubCategories as $subSubCat): ?>
                        <div class="tree-node sub-sub-category">
                            <div class="tree-item">
                                <div class="tree-content">
                                    <div class="d-flex align-items-center">
                                        <input type="checkbox" class="form-check-input category-checkbox me-2" data-id="<?php echo $subSubCat['id']; ?>">
                                        <i class="bi bi-tags me-2"></i>
                                        <span class="fw-bold"><?php echo htmlspecialchars($subSubCat['name']); ?></span>
                                        <span class="badge bg-secondary ms-2">En Alt Kategori</span>
                                        <span class="badge bg-info ms-1"><?php echo $subSubCat['products_count'] ?? 0; ?> ürün</span>
                                        <span class="badge bg-success ms-1"><?php echo $subSubCat['views'] ?? 0; ?> görüntülenme</span>
                                        <span class="badge bg-success ms-1">Aktif</span>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary btn-sm" onclick="editCategory(<?php echo $subSubCat['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info btn-sm" onclick="viewCategory(<?php echo $subSubCat['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory(<?php echo $subSubCat['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.tree-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.tree-node {
    margin-bottom: 8px;
}

.tree-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    background: #fff;
    transition: all 0.2s ease;
}

.tree-item:hover {
    background: #f8f9fa;
    border-color: #007bff;
    box-shadow: 0 2px 4px rgba(0,123,255,0.1);
}

.tree-toggle {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    margin-right: 12px;
    border-radius: 4px;
    transition: all 0.2s ease;
    user-select: none;
}

.tree-toggle:hover {
    background: #e9ecef;
}

.tree-toggle i {
    transition: transform 0.2s ease;
}

.tree-content {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.tree-children {
    margin-left: 36px;
    margin-top: 8px;
    border-left: 2px solid #e9ecef;
    padding-left: 16px;
}

.main-category .tree-item {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border-color: #0056b3;
}

.main-category .tree-item:hover {
    background: linear-gradient(135deg, #0056b3, #004085);
    box-shadow: 0 4px 8px rgba(0,123,255,0.3);
}

.sub-category .tree-item {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: #212529;
    border-color: #e0a800;
}

.sub-category .tree-item:hover {
    background: linear-gradient(135deg, #e0a800, #d39e00);
    box-shadow: 0 4px 8px rgba(255,193,7,0.3);
}

.sub-sub-category .tree-item {
    background: linear-gradient(135deg, #6c757d, #5a6268);
    color: white;
    border-color: #5a6268;
}

.sub-sub-category .tree-item:hover {
    background: linear-gradient(135deg, #5a6268, #495057);
    box-shadow: 0 4px 8px rgba(108,117,125,0.3);
}

.form-check-input:checked {
    background-color: #007bff;
    border-color: #007bff;
}

.badge {
    font-size: 0.75em;
    padding: 0.375em 0.75em;
}

.badge-info {
    background-color: #17a2b8;
}

.badge-warning {
    background-color: #ffc107;
    color: #212529;
}

.badge-secondary {
    background-color: #6c757d;
}

.badge-success {
    background-color: #28a745;
}
</style>

<script>
        // Ana kategori toggle fonksiyonu
        function toggleCategory(categoryId) {
            const children = document.getElementById('children-' + categoryId);
            const toggle = document.querySelector('[onclick="toggleCategory(' + categoryId + ')"]');
            const icon = toggle.querySelector('i');
            
            if (children) {
                if (children.style.display === 'none' || children.style.display === '') {
                    children.style.display = 'block';
                    icon.className = 'bi bi-chevron-down';
                } else {
                    children.style.display = 'none';
                    icon.className = 'bi bi-chevron-right';
                }
            }
        }
        
        // Alt kategori toggle fonksiyonu
        function toggleSubCategory(subCategoryId) {
            const children = document.getElementById('sub-children-' + subCategoryId);
            const toggle = document.querySelector('[onclick="toggleSubCategory(' + subCategoryId + ')"]');
            const icon = toggle.querySelector('i');
            
            if (children) {
                if (children.style.display === 'none' || children.style.display === '') {
                    children.style.display = 'block';
                    icon.className = 'bi bi-chevron-down';
                } else {
                    children.style.display = 'none';
                    icon.className = 'bi bi-chevron-right';
                }
            }
        }
        
        // Alt-alt kategori toggle fonksiyonu
        function toggleSubSubCategory(subSubCategoryId) {
            const children = document.getElementById('sub-sub-children-' + subSubCategoryId);
            const toggle = document.querySelector('[onclick="toggleSubSubCategory(' + subSubCategoryId + ')"]');
            const icon = toggle.querySelector('i');
            
            if (children) {
                if (children.style.display === 'none' || children.style.display === '') {
                    children.style.display = 'block';
                    icon.className = 'bi bi-chevron-down';
                } else {
                    children.style.display = 'none';
                    icon.className = 'bi bi-chevron-right';
                }
            }
        }

// Lazy loading kaldırıldı - tüm kategoriler sayfa yüklenirken alınıyor

function updateStatistics() {
    const mainCategories = document.querySelectorAll('.main-category').length;
    const subCategories = document.querySelectorAll('.sub-category').length;
    const subSubCategories = document.querySelectorAll('.sub-sub-category').length;
    const totalCategories = mainCategories + subCategories + subSubCategories;
    
    const mainCount = document.getElementById('mainCategoriesCount');
    const subCount = document.getElementById('subCategoriesCount');
    const totalCount = document.getElementById('totalProductsCount');
    const viewsCount = document.getElementById('totalViewsCount');
    
    if (mainCount) mainCount.textContent = mainCategories;
    if (subCount) subCount.textContent = subCategories + subSubCategories;
    if (totalCount) totalCount.textContent = totalCategories;
    if (viewsCount) viewsCount.textContent = 0;
    
    console.log(`Statistics updated: ${mainCategories} main, ${subCategories + subSubCategories} sub, ${totalCategories} total`);
}

function expandAllTree() {
    const children = document.querySelectorAll('.tree-children');
    const icons = document.querySelectorAll('.tree-toggle i');
    
    children.forEach(child => {
        child.style.display = 'block';
    });
    
    icons.forEach(icon => {
        icon.className = 'bi bi-chevron-down';
    });
    
    showNotification('info', 'Tüm kategoriler açıldı.');
}

function collapseAllTree() {
    const children = document.querySelectorAll('.tree-children');
    const icons = document.querySelectorAll('.tree-toggle i');
    
    children.forEach(child => {
        child.style.display = 'none';
    });
    
    icons.forEach(icon => {
        icon.className = 'bi bi-chevron-right';
    });
    
    showNotification('info', 'Tüm kategoriler kapandı.');
}

function showMainCategories() {
    document.getElementById('mainCategoriesView').style.display = 'block';
    document.getElementById('subCategoriesView').style.display = 'none';
    document.getElementById('subSubCategoriesView').style.display = 'none';
    
    document.querySelector('button[onclick="showMainCategories()"]').classList.add('active');
    document.querySelector('button[onclick="showSubCategories()"]').classList.remove('active');
    document.querySelector('button[onclick="showSubSubCategories()"]').classList.remove('active');
}

function showSubCategories() {
    document.getElementById('mainCategoriesView').style.display = 'none';
    document.getElementById('subCategoriesView').style.display = 'block';
    document.getElementById('subSubCategoriesView').style.display = 'none';
    
    document.querySelector('button[onclick="showMainCategories()"]').classList.remove('active');
    document.querySelector('button[onclick="showSubCategories()"]').classList.add('active');
    document.querySelector('button[onclick="showSubSubCategories()"]').classList.remove('active');
}

function showSubSubCategories() {
    document.getElementById('mainCategoriesView').style.display = 'none';
    document.getElementById('subCategoriesView').style.display = 'none';
    document.getElementById('subSubCategoriesView').style.display = 'block';
    
    document.querySelector('button[onclick="showMainCategories()"]').classList.remove('active');
    document.querySelector('button[onclick="showSubCategories()"]').classList.remove('active');
    document.querySelector('button[onclick="showSubSubCategories()"]').classList.add('active');
}

function toggleTreeView() {
    const treeView = document.getElementById('treeView');
    if (treeView.style.display === 'none' || treeView.style.display === '') {
        treeView.style.display = 'block';
        showNotification('info', 'Ağaç görünümü aktif edildi.');
    } else {
        treeView.style.display = 'none';
        showNotification('info', 'Ağaç görünümü kapatıldı.');
    }
}

function filterCategories() {
    if (isProcessing) return;
    
    isProcessing = true;
    
    setTimeout(() => {
        try {
            const searchInput = document.getElementById('searchInput');
            const levelFilter = document.getElementById('levelFilter');
            const statusFilter = document.getElementById('statusFilter');
            
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const levelValue = levelFilter ? levelFilter.value : '';
            const statusValue = statusFilter ? statusFilter.value : '';
            
            const categories = document.querySelectorAll('.tree-node');
            let visibleCount = 0;
            
            categories.forEach(category => {
                const name = category.querySelector('.fw-bold')?.textContent.toLowerCase() || '';
                let level = '';
                if (category.classList.contains('main-category')) level = '1';
                else if (category.classList.contains('sub-category')) level = '2';
                else if (category.classList.contains('sub-sub-category')) level = '3';

                const statusBadge = category.querySelector('.badge.bg-success');
                const status = statusBadge ? 'active' : 'inactive';

                const matchesSearch = !searchTerm || name.includes(searchTerm);
                const matchesLevel = !levelValue || level === levelValue;
                const matchesStatus = !statusValue || status === statusValue;
                
                if (matchesSearch && matchesLevel && matchesStatus) {
                    category.style.display = 'block';
                    visibleCount++;
                } else {
                    category.style.display = 'none';
                }
            });
            
            document.getElementById('showingInfo').textContent = `${visibleCount} kategori gösteriliyor`;
            updateStatistics();
        } catch (error) {
            console.error('Filter error:', error);
        } finally {
            isProcessing = false;
        }
    }, 100);
}

function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
    const bulkButtons = document.querySelectorAll('#bulkEditBtn, #bulkActivateBtn, #bulkDeactivateBtn, #bulkDeleteBtn');
    
    bulkButtons.forEach(btn => {
        if (btn && btn.style) {
            btn.disabled = checkedBoxes.length === 0;
        }
    });
}

function bulkEdit() {
    const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
    if (checkedBoxes.length > 0) {
        showNotification('info', `${checkedBoxes.length} kategori düzenleme moduna alındı.`);
    }
}

function bulkActivate() {
    const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
    if (checkedBoxes.length > 0) {
        showNotification('success', `${checkedBoxes.length} kategori aktif edildi.`);
    }
}

function bulkDeactivate() {
    const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
    if (checkedBoxes.length > 0) {
        showNotification('warning', `${checkedBoxes.length} kategori pasif edildi.`);
    }
}

function bulkDelete() {
    const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
    if (checkedBoxes.length > 0) {
        if (confirm(`${checkedBoxes.length} kategoriyi silmek istediğinizden emin misiniz?`)) {
            showNotification('success', `${checkedBoxes.length} kategori silindi.`);
        }
    }
}

function editCategory(id) {
    showNotification('info', `Kategori ${id} düzenleme moduna alındı.`);
}

function viewCategory(id) {
    showNotification('info', `Kategori ${id} detayları görüntüleniyor.`);
}

function deleteCategory(id) {
    if (confirm('Bu kategoriyi silmek istediğinizden emin misiniz?')) {
        showNotification('success', `Kategori ${id} silindi.`);
    }
}

function showAddCategoryModal() {
    showNotification('info', 'Yeni kategori ekleme formu açılıyor...');
}

function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, setting up event listeners');
    
    const searchInput = document.getElementById('searchInput');
    const levelFilter = document.getElementById('levelFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    if (searchInput) {
        searchInput.addEventListener('input', filterCategories);
        console.log('Search input listener added');
    }
    
    if (levelFilter) {
        levelFilter.addEventListener('change', filterCategories);
        console.log('Level filter listener added');
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', filterCategories);
        console.log('Status filter listener added');
    }
    
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('category-checkbox')) {
            updateBulkActions();
        }
    });
    
    // İstatistikleri güncelle
    updateStatistics();
    console.log('Statistics updated');
});
</script>


