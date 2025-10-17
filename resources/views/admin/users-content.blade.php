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
                <button class="btn btn-primary">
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
    <div class="col-12">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kullanıcı</th>
                                <th>E-posta</th>
                                <th>Rol</th>
                                <th>Sipariş</th>
                                <th>Harcama</th>
                                <th>Puan</th>
                                <th>Durum</th>
                                <th>Kayıt Tarihi</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Admin User -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/6f42c1/ffffff?text=AD" alt="Ahmet Demir" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">Ahmet Demir</h6>
                                            <small class="text-muted">+90 532 123 45 67</small>
                                        </div>
                                    </div>
                                </td>
                                <td>ahmet.demir@ticaret.com</td>
                                <td><span class="badge bg-danger">Admin</span></td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-warning fw-bold">5.0</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><small class="text-muted">15.01.2024</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editUser('Ali Çelik')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewUser('Ali Çelik')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteUser('Ali Çelik')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Customer User -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/28a745/ffffff?text=AY" alt="Ayşe Yılmaz" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">Ayşe Yılmaz</h6>
                                            <small class="text-muted">+90 533 234 56 78</small>
                                        </div>
                                    </div>
                                </td>
                                <td>ayse.yilmaz@gmail.com</td>
                                <td><span class="badge bg-primary">Müşteri</span></td>
                                <td><span class="badge bg-primary">12</span></td>
                                <td><span class="text-success fw-bold">₺2.450</span></td>
                                <td><span class="text-warning fw-bold">4.8</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><small class="text-muted">22.01.2024</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editUser('Ayşe Yılmaz')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewUser('Ayşe Yılmaz')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteUser('Ayşe Yılmaz')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Customer User -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/17a2b8/ffffff?text=MK" alt="Mehmet Kaya" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">Mehmet Kaya</h6>
                                            <small class="text-muted">+90 534 345 67 89</small>
                                        </div>
                                    </div>
                                </td>
                                <td>mehmet.kaya@hotmail.com</td>
                                <td><span class="badge bg-primary">Müşteri</span></td>
                                <td><span class="badge bg-primary">8</span></td>
                                <td><span class="text-success fw-bold">₺1.890</span></td>
                                <td><span class="text-warning fw-bold">4.6</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><small class="text-muted">28.01.2024</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editUser('Ali Çelik')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewUser('Ali Çelik')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteUser('Ali Çelik')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Customer User -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/fd7e14/ffffff?text=FÖ" alt="Fatma Özkan" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">Fatma Özkan</h6>
                                            <small class="text-muted">+90 535 456 78 90</small>
                                        </div>
                                    </div>
                                </td>
                                <td>fatma.ozkan@yahoo.com</td>
                                <td><span class="badge bg-primary">Müşteri</span></td>
                                <td><span class="badge bg-primary">3</span></td>
                                <td><span class="text-success fw-bold">₺890</span></td>
                                <td><span class="text-warning fw-bold">4.4</span></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td><small class="text-muted">05.02.2024</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editUser('Ali Çelik')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewUser('Ali Çelik')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteUser('Ali Çelik')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Customer User -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/40x40/dc3545/ffffff?text=AC" alt="Ali Çelik" class="rounded-circle me-3">
                                        <div>
                                            <h6 class="mb-0">Ali Çelik</h6>
                                            <small class="text-muted">+90 536 567 89 01</small>
                                        </div>
                                    </div>
                                </td>
                                <td>ali.celik@outlook.com</td>
                                <td><span class="badge bg-primary">Müşteri</span></td>
                                <td><span class="badge bg-primary">0</span></td>
                                <td><span class="text-success fw-bold">₺0</span></td>
                                <td><span class="text-muted">-</span></td>
                                <td><span class="badge bg-warning">Pasif</span></td>
                                <td><small class="text-muted">12.02.2024</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Düzenle" onclick="editUser('Ali Çelik')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-info" title="Görüntüle" onclick="viewUser('Ali Çelik')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" title="Sil" onclick="deleteUser('Ali Çelik')">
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



