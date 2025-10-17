<!-- Vendors Content -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon blue">
                <i class="bi bi-shop"></i>
            </div>
            <div class="stats-number" id="totalVendorsCount">10</div>
            <div class="stats-label">Toplam Satıcı</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stats-number" id="activeVendorsCount">8</div>
            <div class="stats-label">Aktif Satıcı</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon orange">
                <i class="bi bi-box"></i>
            </div>
            <div class="stats-number" id="totalProductsCount">0</div>
            <div class="stats-label">Toplam Ürün</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon purple">
                <i class="bi bi-currency-dollar"></i>
            </div>
            <div class="stats-number" id="totalSalesCount">₺0</div>
            <div class="stats-label">Toplam Satış</div>
        </div>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="vendorSearch" class="form-label">Satıcı Ara</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="vendorSearch" placeholder="Satıcı adı ara...">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="statusFilter" class="form-label">Durum</label>
                            <select class="form-select" id="statusFilter">
                                <option value="">Tümü</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Pasif</option>
                                <option value="pending">Beklemede</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="verificationFilter" class="form-label">Doğrulama</label>
                            <select class="form-select" id="verificationFilter">
                                <option value="">Tümü</option>
                                <option value="verified">Doğrulanmış</option>
                                <option value="unverified">Doğrulanmamış</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="itemsPerPage" class="form-label">Sayfa Başına</label>
                            <select class="form-select" id="itemsPerPage">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50" selected>50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="row mb-3">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div class="btn-group">
                <button class="btn btn-outline-primary">
                    <i class="bi bi-grid"></i> Grid Görünümü
                </button>
                <button class="btn btn-outline-secondary">
                    <i class="bi bi-list"></i> Liste Görünümü
                </button>
            </div>
            <div class="btn-group">
                <button class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Satıcı Ekle
                </button>
                <button class="btn btn-outline-primary">
                    <i class="bi bi-download"></i> Dışa Aktar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Vendors List -->
<div class="row" id="vendorsGrid">
    <!-- TechStore -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/007bff/ffffff?text=TS" alt="TechStore" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">TechStore</h5>
                        <small class="text-muted">Teknoloji & Elektronik</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.8</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-success">Aktif</span>
                    <span class="badge bg-primary">Doğrulanmış</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FashionHub -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/e91e63/ffffff?text=FH" alt="FashionHub" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">FashionHub</h5>
                        <small class="text-muted">Moda & Giyim</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.6</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-success">Aktif</span>
                    <span class="badge bg-primary">Doğrulanmış</span>
                </div>
            </div>
        </div>
    </div>

    <!-- HomeDecor -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/4caf50/ffffff?text=HD" alt="HomeDecor" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">HomeDecor</h5>
                        <small class="text-muted">Ev & Dekorasyon</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.7</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-success">Aktif</span>
                    <span class="badge bg-primary">Doğrulanmış</span>
                </div>
            </div>
        </div>
    </div>

    <!-- SportsWorld -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/ff9800/ffffff?text=SW" alt="SportsWorld" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">SportsWorld</h5>
                        <small class="text-muted">Spor & Outdoor</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.5</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-success">Aktif</span>
                    <span class="badge bg-primary">Doğrulanmış</span>
                </div>
            </div>
        </div>
    </div>

    <!-- BeautyBox -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/9c27b0/ffffff?text=BB" alt="BeautyBox" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">BeautyBox</h5>
                        <small class="text-muted">Kozmetik & Güzellik</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.9</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-success">Aktif</span>
                    <span class="badge bg-primary">Doğrulanmış</span>
                </div>
            </div>
        </div>
    </div>

    <!-- BookStore -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/795548/ffffff?text=BS" alt="BookStore" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">BookStore</h5>
                        <small class="text-muted">Kitap & Kırtasiye</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.4</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-success">Aktif</span>
                    <span class="badge bg-primary">Doğrulanmış</span>
                </div>
            </div>
        </div>
    </div>

    <!-- AutoParts -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/607d8b/ffffff?text=AP" alt="AutoParts" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">AutoParts</h5>
                        <small class="text-muted">Otomotiv & Yedek Parça</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.3</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-warning">Beklemede</span>
                    <span class="badge bg-secondary">Doğrulanmamış</span>
                </div>
            </div>
        </div>
    </div>

    <!-- PetCare -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/4caf50/ffffff?text=PC" alt="PetCare" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">PetCare</h5>
                        <small class="text-muted">Pet Shop & Hayvan Bakımı</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.6</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-success">Aktif</span>
                    <span class="badge bg-primary">Doğrulanmış</span>
                </div>
            </div>
        </div>
    </div>

    <!-- GardenWorld -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/8bc34a/ffffff?text=GW" alt="GardenWorld" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">GardenWorld</h5>
                        <small class="text-muted">Bahçe & Tarım</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.2</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-danger">Pasif</span>
                    <span class="badge bg-secondary">Doğrulanmamış</span>
                </div>
            </div>
        </div>
    </div>

    <!-- HealthPlus -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card vendor-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="vendor-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/2196f3/ffffff?text=HP" alt="HealthPlus" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">HealthPlus</h5>
                        <small class="text-muted">Sağlık & Vitamin</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Ürün</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Satış</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.7</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-success">Aktif</span>
                    <span class="badge bg-primary">Doğrulanmış</span>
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
                <span id="showingInfo">Toplam 10 satıcıdan 1-10 arası gösteriliyor</span>
            </div>
            <nav aria-label="Satıcı sayfalama">
                <ul class="pagination mb-0" id="paginationContainer">
                    <li class="page-item disabled" id="prevPage">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <li class="page-item active" id="page1">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item disabled" id="nextPage">
                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<style>
.vendor-card {
    transition: transform 0.2s;
    border: 1px solid #e9ecef;
}

.vendor-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.vendor-avatar img {
    width: 60px;
    height: 60px;
    object-fit: cover;
}
</style>


