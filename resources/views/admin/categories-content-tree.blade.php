<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon purple">
                <i class="bi bi-tags"></i>
            </div>
            <div class="stats-number" id="mainCategoriesCount">1</div>
            <div class="stats-label">Ana Kategori</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon orange">
                <i class="bi bi-tag"></i>
            </div>
            <div class="stats-number" id="subCategoriesCount">2</div>
            <div class="stats-label">Alt Kategori</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon blue">
                <i class="bi bi-box"></i>
            </div>
            <div class="stats-number" id="totalProductsCount">0</div>
            <div class="stats-label">Toplam Ürün</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon green">
                <i class="bi bi-eye"></i>
            </div>
            <div class="stats-number" id="totalViewsCount">0</div>
            <div class="stats-label">Görüntülenme</div>
        </div>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchInput" placeholder="Kategori adı ara...">
                            <button class="btn btn-outline-secondary" type="button" onclick="filterCategories()">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="levelFilter">
                            <option value="">Seviye</option>
                            <option value="1">Ana Kategori</option>
                            <option value="2">Alt Kategori</option>
                            <option value="3">En Alt Kategori</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="statusFilter">
                            <option value="">Durum</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Pasif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="itemsPerPage">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50" selected>50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <div class="col-md-3 text-end">
                        <button class="btn btn-outline-secondary" onclick="clearFilters()">
                            <i class="bi bi-x-circle"></i> Temizle
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Toggle Buttons -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-primary active" id="treeViewBtn" onclick="toggleTreeView()">
                <i class="bi bi-diagram-3"></i> Ağaç Görünümü
            </button>
            <button type="button" class="btn btn-outline-primary" id="mainCategoriesBtn" onclick="showMainCategories()">
                <i class="bi bi-tags"></i> Ana Kategoriler
            </button>
            <button type="button" class="btn btn-outline-warning" id="subCategoriesBtn" onclick="showSubCategories()">
                <i class="bi bi-tag"></i> Alt Kategoriler
            </button>
            <button type="button" class="btn btn-outline-secondary" id="subSubCategoriesBtn" onclick="showSubSubCategories()">
                <i class="bi bi-tag-fill"></i> En Alt Kategoriler
            </button>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="d-flex justify-content-between">
            <div>
                <button class="btn btn-success" onclick="showAddCategoryModal()">
                    <i class="bi bi-plus"></i> Kategori Ekle
                </button>
                <button class="btn btn-outline-primary" onclick="exportCategories()">
                    <i class="bi bi-download"></i> Dışa Aktar
                </button>
            </div>
            <div>
                <button class="btn btn-outline-info" onclick="expandAllTree()">
                    <i class="bi bi-arrows-expand"></i> Tümünü Aç
                </button>
                <button class="btn btn-outline-secondary" onclick="collapseAllTree()">
                    <i class="bi bi-arrows-collapse"></i> Tümünü Kapat
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Tree View Container -->
<div class="row" id="categoriesGrid">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="tree-container" id="treeContainer">
                    <!-- Ana Kategori -->
                    <div class="tree-node main-category" data-id="1">
                        <div class="tree-item">
                            <div class="tree-toggle" onclick="toggleNode(this)">
                                <i class="bi bi-chevron-right"></i>
                            </div>
                            <div class="tree-content">
                                <div class="d-flex align-items-center justify-content-between w-100">
                                    <div class="d-flex align-items-center">
                                        <input type="checkbox" class="form-check-input me-2 category-checkbox" value="1">
                                        <div class="me-3">
                                            <i class="bi bi-tags text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">Elektronik</div>
                                            <small class="text-muted">elektronik</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary me-2">Ana Kategori</span>
                                        <span class="badge bg-info me-2">0 ürün</span>
                                        <span class="badge bg-success me-2">0 görüntülenme</span>
                                        <span class="badge bg-success me-2">Aktif</span>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" onclick="editCategory(1)" title="Düzenle">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-outline-info" onclick="viewCategory(1)" title="Görüntüle">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" onclick="deleteCategory(1)" title="Sil">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Alt Kategoriler -->
                        <div class="tree-children">
                            <!-- Cep Telefonu & Aksesuarları -->
                            <div class="tree-node sub-category" data-id="2">
                                <div class="tree-item">
                                    <div class="tree-toggle" onclick="toggleNode(this)">
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                    <div class="tree-content">
                                        <div class="d-flex align-items-center justify-content-between w-100">
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" class="form-check-input me-2 category-checkbox" value="2">
                                                <div class="me-3">
                                                    <i class="bi bi-tag text-warning"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">Cep Telefonu & Aksesuarları</div>
                                                    <small class="text-muted">cep-telefonu-aksesuarlari</small>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-warning me-2">Alt Kategori</span>
                                                <span class="badge bg-info me-2">0 ürün</span>
                                                <span class="badge bg-success me-2">0 görüntülenme</span>
                                                <span class="badge bg-success me-2">Aktif</span>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-primary" onclick="editCategory(2)" title="Düzenle">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-outline-info" onclick="viewCategory(2)" title="Görüntüle">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="deleteCategory(2)" title="Sil">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- En Alt Kategoriler -->
                                <div class="tree-children">
                                    <div class="tree-node sub-sub-category" data-id="3">
                                        <div class="tree-item">
                                            <div class="tree-content">
                                                <div class="d-flex align-items-center justify-content-between w-100">
                                                    <div class="d-flex align-items-center">
                                                        <input type="checkbox" class="form-check-input me-2 category-checkbox" value="3">
                                                        <div class="me-3">
                                                            <i class="bi bi-tag text-secondary"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">Cep Telefonu</div>
                                                            <small class="text-muted">cep-telefonu</small>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge bg-secondary me-2">En Alt Kategori</span>
                                                        <span class="badge bg-info me-2">0 ürün</span>
                                                        <span class="badge bg-success me-2">0 görüntülenme</span>
                                                        <span class="badge bg-success me-2">Aktif</span>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-primary" onclick="editCategory(3)" title="Düzenle">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <button class="btn btn-outline-info" onclick="viewCategory(3)" title="Görüntüle">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                            <button class="btn btn-outline-danger" onclick="deleteCategory(3)" title="Sil">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="tree-node sub-sub-category" data-id="4">
                                        <div class="tree-item">
                                            <div class="tree-content">
                                                <div class="d-flex align-items-center justify-content-between w-100">
                                                    <div class="d-flex align-items-center">
                                                        <input type="checkbox" class="form-check-input me-2 category-checkbox" value="4">
                                                        <div class="me-3">
                                                            <i class="bi bi-tag text-secondary"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">Akıllı Telefon</div>
                                                            <small class="text-muted">akilli-telefon</small>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge bg-secondary me-2">En Alt Kategori</span>
                                                        <span class="badge bg-info me-2">0 ürün</span>
                                                        <span class="badge bg-success me-2">0 görüntülenme</span>
                                                        <span class="badge bg-success me-2">Aktif</span>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-primary" onclick="editCategory(4)" title="Düzenle">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <button class="btn btn-outline-info" onclick="viewCategory(4)" title="Görüntüle">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                            <button class="btn btn-outline-danger" onclick="deleteCategory(4)" title="Sil">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="tree-node sub-sub-category" data-id="5">
                                        <div class="tree-item">
                                            <div class="tree-content">
                                                <div class="d-flex align-items-center justify-content-between w-100">
                                                    <div class="d-flex align-items-center">
                                                        <input type="checkbox" class="form-check-input me-2 category-checkbox" value="5">
                                                        <div class="me-3">
                                                            <i class="bi bi-tag text-secondary"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">Tuşlu Telefon</div>
                                                            <small class="text-muted">tuslu-telefon</small>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge bg-secondary me-2">En Alt Kategori</span>
                                                        <span class="badge bg-info me-2">0 ürün</span>
                                                        <span class="badge bg-success me-2">0 görüntülenme</span>
                                                        <span class="badge bg-success me-2">Aktif</span>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-primary" onclick="editCategory(5)" title="Düzenle">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <button class="btn btn-outline-info" onclick="viewCategory(5)" title="Görüntüle">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                            <button class="btn btn-outline-danger" onclick="deleteCategory(5)" title="Sil">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Bilgisayar & Tablet -->
                            <div class="tree-node sub-category" data-id="15">
                                <div class="tree-item">
                                    <div class="tree-content">
                                        <div class="d-flex align-items-center justify-content-between w-100">
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" class="form-check-input me-2 category-checkbox" value="15">
                                                <div class="me-3">
                                                    <i class="bi bi-tag text-warning"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">Bilgisayar & Tablet</div>
                                                    <small class="text-muted">bilgisayar-tablet</small>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-warning me-2">Alt Kategori</span>
                                                <span class="badge bg-info me-2">0 ürün</span>
                                                <span class="badge bg-success me-2">0 görüntülenme</span>
                                                <span class="badge bg-success me-2">Aktif</span>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-primary" onclick="editCategory(15)" title="Düzenle">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-outline-info" onclick="viewCategory(15)" title="Görüntüle">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="deleteCategory(15)" title="Sil">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                <span id="showingInfo">15 kategori gösteriliyor</span>
            </div>
            <nav aria-label="Kategori sayfalama">
                <ul class="pagination mb-0" id="paginationContainer">
                    <li class="page-item disabled" id="prevPage">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true" onclick="changePage('prev')">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#" onclick="changePage(1)">1</a>
                    </li>
                    <li class="page-item disabled" id="nextPage">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true" onclick="changePage('next')">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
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
    margin-left: 0;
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
}

.tree-toggle:hover {
    background: #e9ecef;
}

.tree-toggle i {
    transition: transform 0.2s ease;
    font-size: 14px;
    color: #6c757d;
}

.tree-toggle.expanded i {
    transform: rotate(90deg);
}

.tree-content {
    flex: 1;
}

.tree-children {
    margin-left: 36px;
    border-left: 2px solid #e9ecef;
    padding-left: 16px;
    margin-top: 8px;
}

.tree-children .tree-item {
    margin-left: 0;
    margin-bottom: 4px;
}

.sub-category .tree-item {
    background: #fff8e1;
    border-color: #ffc107;
}

.sub-sub-category .tree-item {
    background: #f8f9fa;
    border-color: #6c757d;
    margin-left: 0;
}

.main-category .tree-item {
    background: #e3f2fd;
    border-color: #2196f3;
    font-weight: 600;
}

.tree-children .tree-children {
    margin-left: 24px;
    border-left: 2px solid #ffc107;
}

.tree-children .tree-children .tree-item {
    margin-left: 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .tree-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .tree-content .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .tree-content .d-flex > div:last-child {
        margin-top: 8px;
        flex-wrap: wrap;
    }
    
    .tree-children {
        margin-left: 16px;
    }
}
</style>

<script>
// Tree view functions
function toggleNode(element) {
    const children = element.closest('.tree-node').querySelector('.tree-children');
    const icon = element.querySelector('i');
    
    if (children) {
        if (children.style.display === 'none') {
            children.style.display = 'block';
            element.classList.add('expanded');
        } else {
            children.style.display = 'none';
            element.classList.remove('expanded');
        }
    }
}

function expandAllTree() {
    const allChildren = document.querySelectorAll('.tree-children');
    const allToggles = document.querySelectorAll('.tree-toggle');
    
    allChildren.forEach(children => {
        children.style.display = 'block';
    });
    
    allToggles.forEach(toggle => {
        toggle.classList.add('expanded');
    });
    
    showNotification('success', 'Tüm kategoriler açıldı.');
}

function collapseAllTree() {
    const allChildren = document.querySelectorAll('.tree-children');
    const allToggles = document.querySelectorAll('.tree-toggle');
    
    allChildren.forEach(children => {
        children.style.display = 'none';
    });
    
    allToggles.forEach(toggle => {
        toggle.classList.remove('expanded');
    });
    
    showNotification('success', 'Tüm kategoriler kapatıldı.');
}

// Filter functions
function filterCategories() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const levelFilter = document.getElementById('levelFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    
    const allNodes = document.querySelectorAll('.tree-node');
    
    allNodes.forEach(node => {
        const categoryName = node.querySelector('.fw-bold').textContent.toLowerCase();
        const level = node.classList.contains('main-category') ? '1' : 
                     node.classList.contains('sub-category') ? '2' : '3';
        const status = node.querySelector('.badge.bg-success') ? 'active' : 'inactive';
        
        let show = true;
        
        if (searchTerm && !categoryName.includes(searchTerm)) {
            show = false;
        }
        
        if (levelFilter && level !== levelFilter) {
            show = false;
        }
        
        if (statusFilter && status !== statusFilter) {
            show = false;
        }
        
        node.style.display = show ? 'block' : 'none';
    });
    
    showNotification('info', 'Filtreleme uygulandı.');
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('levelFilter').value = '';
    document.getElementById('statusFilter').value = '';
    
    const allNodes = document.querySelectorAll('.tree-node');
    allNodes.forEach(node => {
        node.style.display = 'block';
    });
    
    showNotification('info', 'Filtreler temizlendi.');
}

// View toggle functions
function toggleTreeView() {
    document.getElementById('treeViewBtn').classList.add('active');
    document.getElementById('mainCategoriesBtn').classList.remove('active');
    document.getElementById('subCategoriesBtn').classList.remove('active');
    document.getElementById('subSubCategoriesBtn').classList.remove('active');
    
    const allNodes = document.querySelectorAll('.tree-node');
    allNodes.forEach(node => {
        node.style.display = 'block';
    });
    
    showNotification('info', 'Ağaç görünümü aktif.');
}

function showMainCategories() {
    document.getElementById('treeViewBtn').classList.remove('active');
    document.getElementById('mainCategoriesBtn').classList.add('active');
    document.getElementById('subCategoriesBtn').classList.remove('active');
    document.getElementById('subSubCategoriesBtn').classList.remove('active');
    
    const allNodes = document.querySelectorAll('.tree-node');
    allNodes.forEach(node => {
        if (node.classList.contains('main-category')) {
            node.style.display = 'block';
        } else {
            node.style.display = 'none';
        }
    });
    
    showNotification('info', 'Sadece ana kategoriler gösteriliyor.');
}

function showSubCategories() {
    document.getElementById('treeViewBtn').classList.remove('active');
    document.getElementById('mainCategoriesBtn').classList.remove('active');
    document.getElementById('subCategoriesBtn').classList.add('active');
    document.getElementById('subSubCategoriesBtn').classList.remove('active');
    
    const allNodes = document.querySelectorAll('.tree-node');
    allNodes.forEach(node => {
        if (node.classList.contains('sub-category')) {
            node.style.display = 'block';
        } else {
            node.style.display = 'none';
        }
    });
    
    showNotification('info', 'Sadece alt kategoriler gösteriliyor.');
}

function showSubSubCategories() {
    document.getElementById('treeViewBtn').classList.remove('active');
    document.getElementById('mainCategoriesBtn').classList.remove('active');
    document.getElementById('subCategoriesBtn').classList.remove('active');
    document.getElementById('subSubCategoriesBtn').classList.add('active');
    
    const allNodes = document.querySelectorAll('.tree-node');
    allNodes.forEach(node => {
        if (node.classList.contains('sub-sub-category')) {
            node.style.display = 'block';
        } else {
            node.style.display = 'none';
        }
    });
    
    showNotification('info', 'Sadece en alt kategoriler gösteriliyor.');
}

// Initialize tree view
document.addEventListener('DOMContentLoaded', function() {
    // Initially expand main categories
    const mainCategories = document.querySelectorAll('.main-category .tree-toggle');
    mainCategories.forEach(toggle => {
        toggle.classList.add('expanded');
    });
    
    // Show all children initially
    const allChildren = document.querySelectorAll('.tree-children');
    allChildren.forEach(children => {
        children.style.display = 'block';
    });
});
</script>


