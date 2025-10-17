<!-- Orders Content -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon blue">
                <i class="bi bi-cart"></i>
            </div>
            <div class="stats-number" id="totalOrdersCount">0</div>
            <div class="stats-label">Toplam Sipariş</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon orange">
                <i class="bi bi-clock"></i>
            </div>
            <div class="stats-number" id="pendingOrdersCount">0</div>
            <div class="stats-label">Bekleyen Sipariş</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon purple">
                <i class="bi bi-truck"></i>
            </div>
            <div class="stats-number" id="shippingOrdersCount">0</div>
            <div class="stats-label">Kargoda</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stats-number" id="completedOrdersCount">0</div>
            <div class="stats-label">Tamamlanan</div>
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
                            <label for="orderSearch" class="form-label">Sipariş Ara</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="orderSearch" placeholder="Sipariş numarası ara...">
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
                                <option value="pending">Beklemede</option>
                                <option value="processing">İşleniyor</option>
                                <option value="shipped">Kargoda</option>
                                <option value="delivered">Teslim Edildi</option>
                                <option value="cancelled">İptal Edildi</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="dateFilter" class="form-label">Tarih</label>
                            <select class="form-select" id="dateFilter">
                                <option value="">Tümü</option>
                                <option value="today">Bugün</option>
                                <option value="week">Bu Hafta</option>
                                <option value="month">Bu Ay</option>
                                <option value="year">Bu Yıl</option>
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
                <button class="btn btn-outline-primary">
                    <i class="bi bi-download"></i> Dışa Aktar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Orders List -->
<div class="row" id="ordersGrid">
    <div class="col-12">
        <div class="text-center py-5">
            <i class="bi bi-cart display-1 text-muted"></i>
            <h3 class="text-muted mt-3">Henüz sipariş bulunmuyor</h3>
            <p class="text-muted">Müşteriler ürün satın aldığında siparişler burada görünecek.</p>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                <span id="showingInfo">0 sipariş gösteriliyor</span>
            </div>
            <nav aria-label="Sipariş sayfalama">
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


