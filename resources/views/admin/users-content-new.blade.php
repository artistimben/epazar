<!-- Users Content -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon blue">
                <i class="bi bi-people"></i>
            </div>
            <div class="stats-number" id="totalUsersCount">5</div>
            <div class="stats-label">Toplam Kullanıcı</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stats-number" id="activeUsersCount">4</div>
            <div class="stats-label">Aktif Kullanıcı</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon orange">
                <i class="bi bi-cart"></i>
            </div>
            <div class="stats-number" id="orderingUsersCount">3</div>
            <div class="stats-label">Sipariş Veren</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon purple">
                <i class="bi bi-person-plus"></i>
            </div>
            <div class="stats-number" id="newUsersCount">1</div>
            <div class="stats-label">Bu Ay Yeni</div>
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
                            <label for="userSearch" class="form-label">Kullanıcı Ara</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="userSearch" placeholder="Kullanıcı adı ara...">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="roleFilter" class="form-label">Rol</label>
                            <select class="form-select" id="roleFilter">
                                <option value="">Tümü</option>
                                <option value="admin">Admin</option>
                                <option value="vendor">Satıcı</option>
                                <option value="customer">Müşteri</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="statusFilter" class="form-label">Durum</label>
                            <select class="form-select" id="statusFilter">
                                <option value="">Tümü</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Pasif</option>
                                <option value="banned">Yasaklı</option>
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
                    <i class="bi bi-plus-circle"></i> Kullanıcı Ekle
                </button>
                <button class="btn btn-outline-primary">
                    <i class="bi bi-download"></i> Dışa Aktar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Users List -->
<div class="row" id="usersGrid">
    <!-- Admin User -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card user-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="user-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/6f42c1/ffffff?text=AD" alt="Admin" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">Ahmet Demir</h5>
                        <small class="text-muted">ahmet.demir@ticaret.com</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Sipariş</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Harcama</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">5.0</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-danger">Admin</span>
                    <span class="badge bg-success">Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer User -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card user-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="user-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/28a745/ffffff?text=AY" alt="Ayşe Yılmaz" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">Ayşe Yılmaz</h5>
                        <small class="text-muted">ayse.yilmaz@gmail.com</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">12</div>
                        <small class="text-muted">Sipariş</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺2.450</div>
                        <small class="text-muted">Harcama</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.8</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary">Müşteri</span>
                    <span class="badge bg-success">Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer User -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card user-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="user-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/17a2b8/ffffff?text=MK" alt="Mehmet Kaya" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">Mehmet Kaya</h5>
                        <small class="text-muted">mehmet.kaya@hotmail.com</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">8</div>
                        <small class="text-muted">Sipariş</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺1.890</div>
                        <small class="text-muted">Harcama</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.6</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary">Müşteri</span>
                    <span class="badge bg-success">Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer User -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card user-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="user-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/fd7e14/ffffff?text=FÖ" alt="Fatma Özkan" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">Fatma Özkan</h5>
                        <small class="text-muted">fatma.ozkan@yahoo.com</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">3</div>
                        <small class="text-muted">Sipariş</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺890</div>
                        <small class="text-muted">Harcama</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">4.4</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary">Müşteri</span>
                    <span class="badge bg-success">Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer User -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card user-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="user-avatar me-3">
                        <img src="https://via.placeholder.com/60x60/dc3545/ffffff?text=AC" alt="Ali Çelik" class="rounded-circle">
                    </div>
                    <div>
                        <h5 class="mb-0">Ali Çelik</h5>
                        <small class="text-muted">ali.celik@outlook.com</small>
                    </div>
                </div>
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="fw-bold text-primary">0</div>
                        <small class="text-muted">Sipariş</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">₺0</div>
                        <small class="text-muted">Harcama</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">-</div>
                        <small class="text-muted">Puan</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary">Müşteri</span>
                    <span class="badge bg-warning">Pasif</span>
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
                <span id="showingInfo">Toplam 5 kullanıcıdan 1-5 arası gösteriliyor</span>
            </div>
            <nav aria-label="Kullanıcı sayfalama">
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
.user-card {
    transition: transform 0.2s;
    border: 1px solid #e9ecef;
}

.user-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.user-avatar img {
    width: 60px;
    height: 60px;
    object-fit: cover;
}
</style>


