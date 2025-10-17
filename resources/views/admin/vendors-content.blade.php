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
                <button class="btn btn-primary">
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
    <div class="col-12">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Satıcı</th>
                                <th>Kategori</th>
                                <th>Ürün</th>
                                <th>Satış</th>
                                <th>Puan</th>
                                <th>Durum</th>
                                <th>Doğrulama</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- TechStore -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/007bff/ffffff?text=TS" alt="TechStore" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">TechStore</h6>
                                            <small class="text-muted">techstore@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Teknoloji & Elektronik</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.8</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><span class="badge bg-primary">Doğrulanmış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('TechStore')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('TechStore')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('TechStore')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- FashionHub -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/e91e63/ffffff?text=FH" alt="FashionHub" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">FashionHub</h6>
                                            <small class="text-muted">fashionhub@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Moda & Giyim</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.6</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><span class="badge bg-primary">Doğrulanmış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('HealthPlus')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('HealthPlus')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('HealthPlus')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- HomeDecor -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/4caf50/ffffff?text=HD" alt="HomeDecor" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">HomeDecor</h6>
                                            <small class="text-muted">homedecor@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Ev & Dekorasyon</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.7</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><span class="badge bg-primary">Doğrulanmış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('HomeDecor')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('HomeDecor')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('HomeDecor')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- SportsWorld -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/ff9800/ffffff?text=SW" alt="SportsWorld" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">SportsWorld</h6>
                                            <small class="text-muted">sportsworld@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Spor & Outdoor</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.5</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><span class="badge bg-primary">Doğrulanmış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('SportsWorld')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('SportsWorld')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('SportsWorld')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- BeautyBox -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/9c27b0/ffffff?text=BB" alt="BeautyBox" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">BeautyBox</h6>
                                            <small class="text-muted">beautybox@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Kozmetik & Güzellik</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.9</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><span class="badge bg-primary">Doğrulanmış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('HealthPlus')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('HealthPlus')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('HealthPlus')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- BookStore -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/795548/ffffff?text=BS" alt="BookStore" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">BookStore</h6>
                                            <small class="text-muted">bookstore@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Kitap & Kırtasiye</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.4</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><span class="badge bg-primary">Doğrulanmış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('BookStore')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('BookStore')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('BookStore')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- AutoParts -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/607d8b/ffffff?text=AP" alt="AutoParts" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">AutoParts</h6>
                                            <small class="text-muted">autoparts@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Otomotiv & Yedek Parça</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.3</span></td>
                                <td><span class="badge bg-warning">Beklemede</span></td>
                                <td><span class="badge bg-secondary">Doğrulanmamış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('HealthPlus')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('HealthPlus')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('HealthPlus')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- PetCare -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/4caf50/ffffff?text=PC" alt="PetCare" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">PetCare</h6>
                                            <small class="text-muted">petcare@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Pet Shop & Hayvan Bakımı</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.6</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><span class="badge bg-primary">Doğrulanmış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('HealthPlus')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('HealthPlus')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('HealthPlus')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- GardenWorld -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/8bc34a/ffffff?text=GW" alt="GardenWorld" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">GardenWorld</h6>
                                            <small class="text-muted">gardenworld@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Bahçe & Tarım</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.2</span></td>
                                <td><span class="badge bg-danger">Pasif</span></td>
                                <td><span class="badge bg-secondary">Doğrulanmamış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('HealthPlus')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('HealthPlus')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('HealthPlus')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- HealthPlus -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/2196f3/ffffff?text=HP" alt="HealthPlus" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">HealthPlus</h6>
                                            <small class="text-muted">healthplus@ticaret.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Sağlık & Vitamin</td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">4.7</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><span class="badge bg-primary">Doğrulanmış</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editVendor('HealthPlus')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewVendor('HealthPlus')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteVendor('HealthPlus')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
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



