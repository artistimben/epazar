<!-- Kategoriler İçeriği -->
<div class="container-fluid">
    <!-- İstatistik Kartları -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title" id="mainCategoriesCount">15</h4>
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
                            <h4 class="card-title" id="subCategoriesCount">119</h4>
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
                            <h4 class="card-title" id="totalProductsCount">3,834</h4>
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
                            <h4 class="card-title" id="totalViewsCount">2,850</h4>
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
                <button type="button" class="btn btn-outline-primary" onclick="showMainCategories()">Ana Kategoriler</button>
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
                <span class="text-muted me-3" id="showingInfo">3,834 kategori gösteriliyor</span>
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
                    <!-- Tüm Pazaryeri Kategorileri -->
                    @php
                        // JSON dosyasını oku ve kategorileri parse et
                        $jsonFile = 'c:\\Users\\boztech\\Desktop\\marketplace_categories_2025-10-02_22-49-02.json';
                        $jsonContent = file_get_contents($jsonFile);
                        $data = json_decode($jsonContent, true);
                        $categories = $data['categories'] ?? [];
                        
                        // Kategorileri seviyelerine göre grupla
                        $mainCategories = [];
                        $subCategories = [];
                        $subSubCategories = [];
                        
                        foreach ($categories as $category) {
                            if ($category['level'] == 1) {
                                $mainCategories[] = $category;
                            } elseif ($category['level'] == 2) {
                                $subCategories[] = $category;
                            } elseif ($category['level'] == 3) {
                                $subSubCategories[] = $category;
                            }
                        }
                    @endphp
                    
                    @foreach($mainCategories as $mainCat)
                    <div class="tree-node main-category">
                        <div class="tree-item">
                            <div class="tree-toggle" onclick="toggleNode(this)">
                                <i class="bi bi-chevron-right"></i>
                            </div>
                            <div class="tree-content">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="form-check-input category-checkbox me-2" data-id="{{ $mainCat['id'] }}">
                                    <i class="bi bi-shop me-2"></i>
                                    <span class="fw-bold">{{ $mainCat['name'] }}</span>
                                    <span class="badge bg-primary ms-2">Ana Kategori</span>
                                    <span class="badge bg-info ms-1">{{ rand(100, 2000) }} ürün</span>
                                    <span class="badge bg-success ms-1">{{ rand(1000, 50000) }} görüntülenme</span>
                                    <span class="badge bg-success ms-1">Aktif</span>
                                </div>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary btn-sm" onclick="editCategory({{ $mainCat['id'] }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-outline-info btn-sm" onclick="viewCategory({{ $mainCat['id'] }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory({{ $mainCat['id'] }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="tree-children" style="display: none;">
                            @foreach($subCategories as $subCat)
                                @if($subCat['parent_id'] == $mainCat['id'])
                                <div class="tree-node sub-category">
                                    <div class="tree-item">
                                        <div class="tree-toggle" onclick="toggleNode(this)">
                                            <i class="bi bi-chevron-right"></i>
                                        </div>
                                        <div class="tree-content">
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" class="form-check-input category-checkbox me-2" data-id="{{ $subCat['id'] }}">
                                                <i class="bi bi-tag me-2"></i>
                                                <span class="fw-bold">{{ $subCat['name'] }}</span>
                                                <span class="badge bg-warning ms-2">Alt Kategori</span>
                                                <span class="badge bg-info ms-1">{{ rand(50, 800) }} ürün</span>
                                                <span class="badge bg-success ms-1">{{ rand(500, 10000) }} görüntülenme</span>
                                                <span class="badge bg-success ms-1">Aktif</span>
                                            </div>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary btn-sm" onclick="editCategory({{ $subCat['id'] }})">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-outline-info btn-sm" onclick="viewCategory({{ $subCat['id'] }})">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory({{ $subCat['id'] }})">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tree-children" style="display: none;">
                                        @foreach($subSubCategories as $subSubCat)
                                            @if($subSubCat['parent_id'] == $subCat['id'])
                                            <div class="tree-node sub-sub-category">
                                                <div class="tree-item">
                                                    <div class="tree-content">
                                                        <div class="d-flex align-items-center">
                                                            <input type="checkbox" class="form-check-input category-checkbox me-2" data-id="{{ $subSubCat['id'] }}">
                                                            <i class="bi bi-tags me-2"></i>
                                                            <span class="fw-bold">{{ $subSubCat['name'] }}</span>
                                                            <span class="badge bg-secondary ms-2">En Alt Kategori</span>
                                                            <span class="badge bg-info ms-1">{{ rand(10, 200) }} ürün</span>
                                                            <span class="badge bg-success ms-1">{{ rand(100, 5000) }} görüntülenme</span>
                                                            <span class="badge bg-success ms-1">Aktif</span>
                                                        </div>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-primary btn-sm" onclick="editCategory({{ $subSubCat['id'] }})">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <button class="btn btn-outline-info btn-sm" onclick="viewCategory({{ $subSubCat['id'] }})">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                            <button class="btn btn-outline-danger btn-sm" onclick="deleteCategory({{ $subSubCat['id'] }})">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endforeach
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
}

.tree-toggle:hover {
    background: #e9ecef;
}

.tree-toggle i {
    transition: transform 0.2s ease;
}

.tree-toggle.expanded i {
    transform: rotate(90deg);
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

.pagination .page-link {
    color: #007bff;
    border-color: #dee2e6;
}

.pagination .page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}
</style>

<script>
// Kategori yönetimi JavaScript fonksiyonları
let currentPage = 1;
let itemsPerPage = 10;
let totalItems = 0;
let categoryLevelFilter = '';

function updateStatistics() {
    const categories = document.querySelectorAll('.tree-node');
    let mainCount = 0;
    let subCount = 0;
    let subSubCount = 0;
    let totalProducts = 0;
    let totalViews = 0;
    
    categories.forEach(category => {
        const levelClass = category.classList;
        if (levelClass.contains('main-category')) mainCount++;
        else if (levelClass.contains('sub-category')) subCount++;
        else if (levelClass.contains('sub-sub-category')) subSubCount++;
        
        const productsElement = category.querySelector('.badge.bg-info');
        const viewsElement = category.querySelector('.badge.bg-success');

        const products = productsElement ? parseInt(productsElement.textContent.replace(' ürün', '') || 0) : 0;
        const views = viewsElement ? parseInt(viewsElement.textContent.replace(' görüntülenme', '') || 0) : 0;
        
        totalProducts += products;
        totalViews += views;
    });
    
    document.getElementById('mainCategoriesCount').textContent = mainCount.toLocaleString('tr-TR');
    document.getElementById('subCategoriesCount').textContent = (subCount + subSubCount).toLocaleString('tr-TR');
    document.getElementById('totalProductsCount').textContent = totalProducts.toLocaleString('tr-TR');
    document.getElementById('totalViewsCount').textContent = totalViews.toLocaleString('tr-TR');
}

function toggleNode(toggle) {
    const node = toggle.closest('.tree-node');
    const children = node.querySelector('.tree-children');
    
    if (children) {
        const isExpanded = toggle.classList.contains('expanded');
        
        if (isExpanded) {
            children.style.display = 'none';
            toggle.classList.remove('expanded');
            toggle.querySelector('i').style.transform = 'rotate(0deg)';
        } else {
            children.style.display = 'block';
            toggle.classList.add('expanded');
            toggle.querySelector('i').style.transform = 'rotate(90deg)';
        }
    }
}

function expandAllTree() {
    const toggles = document.querySelectorAll('.tree-toggle');
    toggles.forEach(toggle => {
        if (!toggle.classList.contains('expanded')) {
            toggleNode(toggle);
        }
    });
}

function collapseAllTree() {
    const toggles = document.querySelectorAll('.tree-toggle');
    toggles.forEach(toggle => {
        if (toggle.classList.contains('expanded')) {
            toggleNode(toggle);
        }
    });
}

function filterCategories() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const levelFilter = document.getElementById('levelFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    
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

        const matchesSearch = name.includes(searchTerm);
        const matchesLevel = !levelFilter || level === levelFilter;
        const matchesStatus = !statusFilter || status === statusFilter;
        
        if (matchesSearch && matchesLevel && matchesStatus) {
            category.style.display = 'block';
            visibleCount++;
        } else {
            category.style.display = 'none';
        }
    });
    
    document.getElementById('showingInfo').textContent = `${visibleCount} kategori gösteriliyor`;
    updateStatistics();
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('levelFilter').value = '';
    document.getElementById('statusFilter').value = '';
    currentPage = 1;
    filterCategories();
}

function toggleTreeView() {
    const treeView = document.getElementById('treeView');
    if (treeView.style.display === 'none') {
        treeView.style.display = 'block';
    } else {
        treeView.style.display = 'none';
    }
}

function showMainCategories() {
    document.getElementById('levelFilter').value = '1';
    currentPage = 1;
    filterCategories();
}

function showSubCategories() {
    document.getElementById('levelFilter').value = '2';
    currentPage = 1;
    filterCategories();
}

function showSubSubCategories() {
    document.getElementById('levelFilter').value = '3';
    currentPage = 1;
    filterCategories();
}

function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.category-checkbox:checked');
    const bulkButtons = document.querySelectorAll('#bulkEditBtn, #bulkActivateBtn, #bulkDeactivateBtn, #bulkDeleteBtn');
    
    bulkButtons.forEach(btn => {
        btn.disabled = checkedBoxes.length === 0;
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

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Arama ve filtre event listeners
    document.getElementById('searchInput').addEventListener('input', filterCategories);
    document.getElementById('levelFilter').addEventListener('change', filterCategories);
    document.getElementById('statusFilter').addEventListener('change', filterCategories);
    
    // Checkbox event listeners
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('category-checkbox')) {
            updateBulkActions();
        }
    });
    
    // İstatistikleri güncelle
    updateStatistics();
});
</script>


