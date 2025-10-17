

<?php $__env->startSection('page-title', 'XML İçe Aktarma'); ?>
<?php $__env->startSection('page-description', 'XML dosyalarından ürün ve kategori içe aktarın'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- İstatistik Kartları -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Toplam İçe Aktarma
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($imports->count()); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-file-earmark-code text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Başarılı
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($imports->where('status', 'completed')->count()); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                İşleniyor
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($imports->where('status', 'processing')->count()); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Başarısız
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($imports->where('status', 'failed')->count()); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-x-circle text-danger" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- XML İçe Aktarma Formu -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">XML Dosyası Yükle</h6>
        </div>
        <div class="card-body">
            <form id="xmlUploadForm" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="import_type">İçe Aktarma Türü</label>
                            <select class="form-control" id="import_type" name="import_type" required>
                                <option value="">Seçiniz</option>
                                <option value="products">Sadece Ürünler</option>
                                <option value="categories">Sadece Kategoriler</option>
                                <option value="all">Ürünler ve Kategoriler</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="xml_file">XML Dosyası</label>
                            <input type="file" class="form-control" id="xml_file" name="xml_file" accept=".xml" required>
                            <small class="form-text text-muted">Maksimum dosya boyutu: 50MB</small>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <button type="button" class="btn btn-primary" onclick="analyzeXML()">
                        <i class="bi bi-search me-1"></i>XML Analiz Et
                    </button>
                    <button type="button" class="btn btn-success" onclick="uploadXML()" id="uploadBtn" disabled>
                        <i class="bi bi-upload me-1"></i>İçe Aktar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Analiz Sonuçları -->
    <div class="card shadow mb-4" id="analysisResults" style="display: none;">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Analiz Sonuçları</h6>
        </div>
        <div class="card-body">
            <div id="analysisContent">
                <!-- Analiz sonuçları buraya gelecek -->
            </div>
        </div>
    </div>

    <!-- Son İçe Aktarmalar -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Son İçe Aktarmalar</h6>
            <a href="<?php echo e(route('admin.xml-import.history')); ?>" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-list me-1"></i>Tümünü Gör
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Dosya Adı</th>
                            <th>Tür</th>
                            <th>Durum</th>
                            <th>Toplam</th>
                            <th>Başarılı</th>
                            <th>Başarısız</th>
                            <th>Tarih</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $imports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $import): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($import->filename); ?></td>
                            <td>
                                <?php switch($import->import_type):
                                    case ('products'): ?>
                                        <span class="badge bg-primary">Ürünler</span>
                                        <?php break; ?>
                                    <?php case ('categories'): ?>
                                        <span class="badge bg-info">Kategoriler</span>
                                        <?php break; ?>
                                    <?php case ('all'): ?>
                                        <span class="badge bg-success">Hepsi</span>
                                        <?php break; ?>
                                <?php endswitch; ?>
                            </td>
                            <td>
                                <?php switch($import->status):
                                    case ('completed'): ?>
                                        <span class="badge bg-success">Tamamlandı</span>
                                        <?php break; ?>
                                    <?php case ('processing'): ?>
                                        <span class="badge bg-warning">İşleniyor</span>
                                        <?php break; ?>
                                    <?php case ('failed'): ?>
                                        <span class="badge bg-danger">Başarısız</span>
                                        <?php break; ?>
                                <?php endswitch; ?>
                            </td>
                            <td><?php echo e($import->total_items); ?></td>
                            <td><?php echo e($import->successful_items); ?></td>
                            <td><?php echo e($import->failed_items); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($import->created_at)->format('d.m.Y H:i')); ?></td>
                            <td>
                                <a href="<?php echo e(route('admin.xml-import.show', $import->id)); ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="alert alert-info my-3">
                                    <i class="bi bi-info-circle me-2"></i>Henüz XML içe aktarma bulunmuyor.
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function analyzeXML() {
    const formData = new FormData(document.getElementById('xmlUploadForm'));
    
    // Validate required fields
    const importType = document.getElementById('import_type').value;
    if (!importType) {
        alert('Lütfen İçe Aktarma Türü seçin!');
        return;
    }
    
    const xmlFile = document.getElementById('xml_file').files[0];
    if (!xmlFile) {
        alert('Lütfen XML dosyası seçin!');
        return;
    }
    
    // Show loading
    document.getElementById('analysisContent').innerHTML = '<div class="text-center"><i class="bi bi-hourglass-split"></i> Analiz ediliyor...</div>';
    document.getElementById('analysisResults').style.display = 'block';
    
    fetch('<?php echo e(route("admin.xml-import.analyze")); ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('analysisContent').innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>İstatistikler</h6>
                        <ul class="list-unstyled">
                            <li><strong>Toplam Ürün:</strong> ${data.data.statistics.total_products}</li>
                            <li><strong>Toplam Kategori:</strong> ${data.data.statistics.total_categories}</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Örnek Veriler</h6>
                        <div class="small">
                            <strong>Ürünler:</strong><br>
                            ${data.data.products.map(p => `• ${p.name} (₺${p.price})`).join('<br>')}
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('uploadBtn').disabled = false;
        } else {
            document.getElementById('analysisContent').innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>${data.message}
                </div>
            `;
        }
    })
    .catch(error => {
        document.getElementById('analysisContent').innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>Hata: ${error.message}
            </div>
        `;
    });
}

function uploadXML() {
    const formData = new FormData(document.getElementById('xmlUploadForm'));
    
    fetch('<?php echo e(route("admin.xml-import.upload")); ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('XML içe aktarma başlatıldı!');
            location.reload();
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        alert('Hata: ' + error.message);
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/xml-import/index.blade.php ENDPATH**/ ?>