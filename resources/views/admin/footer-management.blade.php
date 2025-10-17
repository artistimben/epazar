@extends('layouts.admin')

@section('title', 'Footer Yönetimi')

@section('content')
<script>
console.log('Footer Management Script Loading...');

// Sample data based on the image
const sampleData = {
    kurumsal: [
        {title: 'Hakkımızda', url: '/hakkimizda', sort_order: 1},
        {title: 'İş Ortaklarımız', url: '/is-ortaklarimiz', sort_order: 2},
        {title: 'Yatırımcı İlişkileri', url: '/yatirimci-iliskileri', sort_order: 3},
        {title: 'Müşteri Hizmetleri', url: '/musteri-hizmetleri', sort_order: 4},
        {title: 'Kariyer', url: '/kariyer', sort_order: 5},
        {title: 'Kişisel Verilerin Korunması', url: '/kvkk', sort_order: 6},
        {title: 'Bilgi Güvenliği Politikası', url: '/bilgi-guvenligi', sort_order: 7},
        {title: 'Güvenli Alışveriş Kılavuzu', url: '/guvenli-alisveris', sort_order: 8},
        {title: 'İş Sağlığı ve Güvenliği Çevre Politikamız', url: '/is-sagligi', sort_order: 9},
        {title: 'İletişim', url: '/iletisim', sort_order: 10}
    ],
    ticaret: [
        {title: 'Ticaret Blog', url: '/blog', sort_order: 1},
        {title: 'Satıcı Olmak İstiyorum', url: '/satici-ol', sort_order: 2},
        {title: 'Ödeme Ortağı Olmak İstiyorum', url: '/odeme-ortagi-ol', sort_order: 3},
        {title: 'Tedarikçi Davranış Kuralları', url: '/tedarikci-kurallar', sort_order: 4},
        {title: 'Girişimci Kadınlara Teknoloji Gücü', url: '/girisimci-kadinlar', sort_order: 5},
        {title: 'Teslimat Noktası Olmak İstiyorum', url: '/teslimat-noktasi-ol', sort_order: 6},
        {title: 'Ödeme Seçenekleri', url: '/odeme-secenekleri', sort_order: 7},
        {title: 'Banka Kampanyaları', url: '/banka-kampanyalari', sort_order: 8},
        {title: 'İşlem Rehberi', url: '/islem-rehberi', sort_order: 9}
    ],
    social: [
        {title: 'Instagram', url: 'https://instagram.com/ticaret', icon: 'fab fa-instagram', sort_order: 1},
        {title: 'YouTube', url: 'https://youtube.com/ticaret', icon: 'fab fa-youtube', sort_order: 2},
        {title: 'Twitter', url: 'https://twitter.com/ticaret', icon: 'fab fa-twitter', sort_order: 3},
        {title: 'LinkedIn', url: 'https://linkedin.com/company/ticaret', icon: 'fab fa-linkedin', sort_order: 4},
        {title: 'Spotify', url: 'https://spotify.com/ticaret', icon: 'fab fa-spotify', sort_order: 5},
        {title: 'Facebook', url: 'https://facebook.com/ticaret', icon: 'fab fa-facebook', sort_order: 6},
        {title: 'Pinterest', url: 'https://pinterest.com/ticaret', icon: 'fab fa-pinterest', sort_order: 7}
    ],
    mobile: [
        {title: 'APP STORE', url: 'https://apps.apple.com/ticaret', icon: 'fab fa-apple', button_text: 'APP STORE\'dan İNDİREBİLİRSİNİZ', sort_order: 1},
        {title: 'GOOGLE PLAY', url: 'https://play.google.com/store/apps/ticaret', icon: 'fab fa-google-play', button_text: 'GOOGLE PLAY\'dan İNDİREBİLİRSİNİZ', sort_order: 2},
        {title: 'APP GALLERY', url: 'https://appgallery.huawei.com/ticaret', icon: 'fab fa-huawei', button_text: 'APP GALLERY\'den İNDİREBİLİRSİNİZ', sort_order: 3}
    ],
    support: [
        {title: 'Çözüm Merkezine bağlanın', url: '/cozum-merkezi', button_text: 'Çözüm Merkezine bağlanın', sort_order: 1},
        {title: 'Çağrı Merkezi', url: 'tel:08502524000', button_text: '0850 252 40 00', sort_order: 2},
        {title: 'WhatsApp Destek', url: 'https://wa.me/908502524000', icon: 'fab fa-whatsapp', button_text: 'WhatsApp Destek', sort_order: 3},
        {title: 'Ticaret Etik İhbar Hattı', url: '/etik-ihbar', sort_order: 4}
    ]
};

// Add sample data for a section
function addSampleDataForSection(section) {
    console.log('addSampleDataForSection called with section:', section);
    if (confirm(`${section} bölümü için örnek veriler eklenecek. Devam etmek istiyor musunuz?`)) {
        const data = sampleData[section];
        if (!data) {
            alert('Bu bölüm için veri bulunamadı!');
            return;
        }
        
        let successCount = 0;
        let errorCount = 0;
        
        data.forEach((item, index) => {
            setTimeout(() => {
                addSingleItem({
                    ...item,
                    section: section,
                    is_active: true
                }).then(() => {
                    successCount++;
                    if (successCount + errorCount === data.length) {
                        showAlert(`${section} bölümü için ${successCount} öğe eklendi!`, 'success');
                        loadFooterItems();
                    }
                }).catch(() => {
                    errorCount++;
                    if (successCount + errorCount === data.length) {
                        showAlert(`${section} bölümü için ${successCount} öğe eklendi, ${errorCount} hata!`, 'warning');
                        loadFooterItems();
                    }
                });
            }, index * 200);
        });
    }
}

// Add all sample data
function addAllSampleData() {
    console.log('addAllSampleData called');
    if (confirm('Tüm bölümler için örnek veriler eklenecek. Bu işlem biraz zaman alabilir. Devam etmek istiyor musunuz?')) {
        Object.keys(sampleData).forEach(section => {
            setTimeout(() => {
                addSampleDataForSection(section);
            }, Object.keys(sampleData).indexOf(section) * 1000);
        });
    }
}

// Add single item
async function addSingleItem(item) {
    console.log('Adding item:', item);
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    try {
        const response = await fetch('/admin/footer/items', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(item)
        });
        
        const data = await response.json();
        
        if (data.success) {
            console.log('Item added successfully:', data.data);
            return Promise.resolve();
        } else {
            console.error('Error adding item:', data.message);
            return Promise.reject(new Error(data.message));
        }
    } catch (error) {
        console.error('Error:', error);
        return Promise.reject(error);
    }
}

// Show alert function
function showAlert(message, type = 'info') {
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'warning': 'alert-warning',
        'info': 'alert-info'
    }[type] || 'alert-info';
    
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Remove existing alerts
    document.querySelectorAll('.alert').forEach(alert => alert.remove());
    
    // Add new alert
    document.querySelector('.container-fluid').insertAdjacentHTML('afterbegin', alertHtml);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}

// Load footer items from database
function loadFooterItems() {
    console.log('Loading footer items...');
    
    fetch('/admin/footer/items?section=all')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Footer items loaded:', data.data);
                renderFooterItems(data.data);
            } else {
                console.error('Error loading footer items:', data.message);
                showAlert('Veriler yüklenirken hata oluştu: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error loading footer items:', error);
            showAlert('Veriler yüklenirken hata oluştu: ' + error.message, 'error');
        });
}

// Render footer items in table
function renderFooterItems(items) {
    console.log('Rendering footer items:', items);
    const tbody = document.getElementById('footerTableBody');
    if (!tbody) {
        console.error('Table body not found!');
        return;
    }
    
    if (items.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">Henüz öğe eklenmemiş</td></tr>';
        return;
    }
    
    tbody.innerHTML = '';
    
    // Group items by section
    const groupedItems = items.reduce((groups, item) => {
        if (!groups[item.section]) {
            groups[item.section] = [];
        }
        groups[item.section].push(item);
        return groups;
    }, {});
    
    // Render each section
    Object.keys(groupedItems).sort().forEach(section => {
        const sectionItems = groupedItems[section];
        
        sectionItems.forEach((item, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>
                    <span class="badge bg-primary">${getSectionName(item.section)}</span>
                </td>
                <td>${item.title}</td>
                <td>${item.url || '-'}</td>
                <td>${item.icon ? `<i class="${item.icon}"></i>` : '-'}</td>
                <td>${item.button_text || '-'}</td>
                <td>${item.sort_order}</td>
                <td>
                    <span class="badge ${item.is_active ? 'bg-success' : 'bg-secondary'}">
                        ${item.is_active ? 'Aktif' : 'Pasif'}
                    </span>
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-outline-success btn-sm" onclick="addItemNextTo(${item.id}, '${item.section}')" title="Yan Ekle">
                            <i class="bi bi-plus"></i>
                        </button>
                        <button class="btn btn-outline-primary btn-sm" onclick="editItem(${item.id})" title="Düzenle">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteItem(${item.id})" title="Sil">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });
    });
}

// Get section display name
function getSectionName(section) {
    const names = {
        'kurumsal': 'Kurumsal',
        'ticaret': 'Ticaret',
        'social': 'Sosyal Medya',
        'mobile': 'Mobil Uygulamalar',
        'support': 'Destek'
    };
    return names[section] || section;
}

// Edit item
function editItem(id) {
    console.log('Editing item:', id);
    
    // Öğe bilgilerini çek
    fetch(`/admin/footer/items/${id}`)
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            return response.text(); // Önce text olarak al
        })
        .then(text => {
            console.log('Response text:', text);
            
            try {
                const data = JSON.parse(text);
                console.log('Parsed data:', data);
                
                if (data.success) {
                    const item = data.data;
                    openEditModal(item);
                } else {
                    showAlert('Öğe bilgileri alınamadı: ' + data.message, 'error');
                }
            } catch (e) {
                console.error('JSON Parse Error:', e);
                console.error('Response was:', text);
                showAlert('Öğe bilgileri alınamadı: JSON parse hatası', 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching item:', error);
            showAlert('Öğe bilgileri alınamadı: ' + error.message, 'error');
        });
}

// Delete item
function deleteItem(id) {
    if (confirm('Bu öğeyi silmek istediğinizden emin misiniz?')) {
        console.log('Deleting item:', id);
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch(`/admin/footer/items/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Öğe başarıyla silindi!', 'success');
                loadFooterItems(); // Tabloyu yenile
            } else {
                showAlert('Silme işlemi başarısız: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting item:', error);
            showAlert('Silme işlemi başarısız: ' + error.message, 'error');
        });
    }
}

// Add new item
function addNewItem() {
    openAddModal();
}

// Add item next to existing item
function addItemNextTo(id, section) {
    console.log('Adding item next to:', id, 'in section:', section);
    openAddModal(section);
}

// Modal functions
function openAddModal(preSelectedSection = '') {
    const modal = new bootstrap.Modal(document.getElementById('addItemModal'));
    const form = document.getElementById('addItemForm');
    
    // Formu temizle
    form.reset();
    
    // Eğer bölüm seçildiyse, onu ayarla
    if (preSelectedSection) {
        form.querySelector('select[name="section"]').value = preSelectedSection;
    }
    
    // Form submit handler
    form.onsubmit = function(e) {
        e.preventDefault();
        submitAddForm();
    };
    
    modal.show();
}

function openEditModal(item) {
    const modal = new bootstrap.Modal(document.getElementById('editItemModal'));
    const form = document.getElementById('editItemForm');
    
    // Formu doldur
    form.querySelector('input[name="id"]').value = item.id;
    form.querySelector('select[name="section"]').value = item.section;
    form.querySelector('input[name="title"]').value = item.title;
    form.querySelector('input[name="url"]').value = item.url || '';
    form.querySelector('input[name="icon"]').value = item.icon || '';
    form.querySelector('input[name="button_text"]').value = item.button_text || '';
    form.querySelector('input[name="sort_order"]').value = item.sort_order;
    form.querySelector('input[name="is_active"]').checked = item.is_active;
    
    // Form submit handler
    form.onsubmit = function(e) {
        e.preventDefault();
        submitEditForm();
    };
    
    modal.show();
}

// Form submit functions
function submitAddForm() {
    const form = document.getElementById('addItemForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Boolean değerleri düzelt
    data.is_active = form.querySelector('input[name="is_active"]').checked;
    
    console.log('Adding new item:', data);
    
    addSingleItem(data).then(() => {
        showAlert('Öğe başarıyla eklendi!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('addItemModal')).hide();
        loadFooterItems();
    }).catch(error => {
        showAlert('Öğe eklenirken hata oluştu: ' + error.message, 'error');
    });
}

function submitEditForm() {
    const form = document.getElementById('editItemForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    const id = data.id;
    
    // Boolean değerleri düzelt
    data.is_active = form.querySelector('input[name="is_active"]').checked;
    
    console.log('Updating item:', id, data);
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/admin/footer/items/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Öğe başarıyla güncellendi!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('editItemModal')).hide();
            loadFooterItems();
        } else {
            showAlert('Güncelleme başarısız: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error updating item:', error);
        showAlert('Güncelleme başarısız: ' + error.message, 'error');
    });
}

console.log('Footer Management Script Loaded Successfully!');

// Sayfa yüklendiğinde mevcut verileri yükle ve gerekirse otomatik ekle
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Loading footer items...');
    
    // Önce mevcut verileri yükle
    loadFooterItems();
    
    // 2 saniye sonra veri sayısını kontrol et
    setTimeout(() => {
        fetch('/admin/footer/items?section=all')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.count === 0) {
                    console.log('No footer items found, adding all sample data automatically...');
                    showAlert('Footer verileri bulunamadı, otomatik olarak tüm örnek veriler ekleniyor...', 'info');
                    addAllSampleDataAutomatically();
                } else if (data.success && data.count > 0) {
                    console.log(`Found ${data.count} footer items`);
                }
            })
            .catch(error => {
                console.error('Error checking footer items:', error);
            });
    }, 2000);
});

// Otomatik olarak tüm örnek verileri ekle (onay istemeden)
function addAllSampleDataAutomatically() {
    console.log('Adding all sample data automatically...');
    
    Object.keys(sampleData).forEach((section, index) => {
        setTimeout(() => {
            const data = sampleData[section];
            console.log(`Adding ${data.length} items for section: ${section}`);
            
            data.forEach((item, itemIndex) => {
                setTimeout(() => {
                    addSingleItem({
                        ...item,
                        section: section,
                        is_active: true
                    }).then(() => {
                        console.log(`Added: ${item.title}`);
                    }).catch(error => {
                        console.error(`Failed to add: ${item.title}`, error);
                    });
                }, itemIndex * 100);
            });
        }, index * 1000);
    });
    
    // 15 saniye sonra sayfayı yenile
    setTimeout(() => {
        showAlert('Tüm footer verileri başarıyla eklendi!', 'success');
        setTimeout(() => {
            location.reload();
        }, 2000);
    }, 15000);
}
</script>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Footer Yönetimi</h2>
            <p class="text-muted mb-0">Footer içeriğini düzenleyin ve yönetin</p>
        </div>
        <button class="btn btn-primary" onclick="addNewItem()">
            <i class="bi bi-plus-circle me-1"></i>Yeni Öğe Ekle
        </button>
    </div>


    <!-- Footer Items Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Footer Öğeleri</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Bölüm</th>
                            <th>Başlık</th>
                            <th>URL</th>
                            <th>İkon</th>
                            <th>Buton Metni</th>
                            <th>Sıra</th>
                            <th>Durum</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody id="footerTableBody">
                        <tr>
                            <td colspan="8" class="text-center text-muted">Henüz öğe eklenmemiş</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Yeni Öğe Ekle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addItemForm">
                    <div class="mb-3">
                        <label class="form-label">Bölüm</label>
                        <select class="form-select" name="section" required>
                            <option value="">Seçiniz</option>
                            <option value="kurumsal">Kurumsal</option>
                            <option value="ticaret">Ticaret</option>
                            <option value="social">Sosyal Medya</option>
                            <option value="mobile">Mobil Uygulamalar</option>
                            <option value="support">Destek</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Başlık</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL</label>
                        <input type="url" class="form-control" name="url">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İkon (Font Awesome)</label>
                        <input type="text" class="form-control" name="icon" placeholder="fab fa-facebook">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Buton Metni</label>
                        <input type="text" class="form-control" name="button_text">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sıra</label>
                        <input type="number" class="form-control" name="sort_order" value="1">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" checked>
                            <label class="form-check-label">Aktif</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="submit" class="btn btn-primary">Kaydet</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Item Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Öğeyi Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editItemForm">
                    <input type="hidden" name="id">
                    <div class="mb-3">
                        <label class="form-label">Bölüm</label>
                        <select class="form-select" name="section" required>
                            <option value="">Seçiniz</option>
                            <option value="kurumsal">Kurumsal</option>
                            <option value="ticaret">Ticaret</option>
                            <option value="social">Sosyal Medya</option>
                            <option value="mobile">Mobil Uygulamalar</option>
                            <option value="support">Destek</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Başlık</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL</label>
                        <input type="url" class="form-control" name="url">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İkon (Font Awesome)</label>
                        <input type="text" class="form-control" name="icon" placeholder="fab fa-facebook">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Buton Metni</label>
                        <input type="text" class="form-control" name="button_text">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sıra</label>
                        <input type="number" class="form-control" name="sort_order" value="1">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active">
                            <label class="form-check-label">Aktif</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="submit" form="editItemForm" class="btn btn-primary">Güncelle</button>
            </div>
        </div>
    </div>
</div>

@endsection

