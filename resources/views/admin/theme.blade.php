@extends('layouts.admin')

@section('title', 'Tema Ayarları')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Tema Ayarları</h2>
            <p class="text-muted mb-0">Sitenizin görünümünü ve tasarımını özelleştirin</p>
        </div>
    </div>

    <form id="themeForm" method="POST">
        @csrf
        
        <div class="row">
            <!-- Sol Kolon -->
            <div class="col-md-8">
                
                <!-- Renk Ayarları -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-palette me-2"></i>Renk Paleti</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Ana Renk</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="primary_color" name="primary_color" value="{{ $primary_color }}">
                                    <input type="text" class="form-control" value="{{ $primary_color }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">İkincil Renk</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="secondary_color" name="secondary_color" value="{{ $secondary_color }}">
                                    <input type="text" class="form-control" value="{{ $secondary_color }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Vurgu Rengi</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="accent_color" name="accent_color" value="{{ $accent_color }}">
                                    <input type="text" class="form-control" value="{{ $accent_color }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Başarı Rengi</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="success_color" name="success_color" value="{{ $success_color }}">
                                    <input type="text" class="form-control" value="{{ $success_color }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Uyarı Rengi</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="warning_color" name="warning_color" value="{{ $warning_color }}">
                                    <input type="text" class="form-control" value="{{ $warning_color }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Hata Rengi</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="danger_color" name="danger_color" value="{{ $danger_color }}">
                                    <input type="text" class="form-control" value="{{ $danger_color }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logo & Favicon -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-image me-2"></i>Logo ve İkonlar</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Site Logosu</label>
                                <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                                <div class="form-text">Önerilen boyut: 200x60px (PNG, SVG)</div>
                                <div class="mt-2">
                                    <img src="https://via.placeholder.com/200x60?text=Logo" alt="Current Logo" class="img-thumbnail" style="max-height: 60px;">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobil Logo</label>
                                <input type="file" class="form-control" id="mobile_logo" name="mobile_logo" accept="image/*">
                                <div class="form-text">Önerilen boyut: 120x40px</div>
                                <div class="mt-2">
                                    <img src="https://via.placeholder.com/120x40?text=Mobile" alt="Mobile Logo" class="img-thumbnail" style="max-height: 40px;">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Favicon</label>
                                <input type="file" class="form-control" id="favicon" name="favicon" accept="image/*">
                                <div class="form-text">32x32px veya 64x64px (PNG, ICO)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Apple Touch Icon</label>
                                <input type="file" class="form-control" id="apple_icon" name="apple_icon" accept="image/*">
                                <div class="form-text">180x180px (PNG)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tipografi -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-fonts me-2"></i>Tipografi</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ana Font</label>
                                <select class="form-select" name="primary_font">
                                    <option value="system">Sistem Fontu</option>
                                    <option value="roboto" selected>Roboto</option>
                                    <option value="opensans">Open Sans</option>
                                    <option value="lato">Lato</option>
                                    <option value="montserrat">Montserrat</option>
                                    <option value="poppins">Poppins</option>
                                    <option value="inter">Inter</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Başlık Fontu</label>
                                <select class="form-select" name="heading_font">
                                    <option value="system">Sistem Fontu</option>
                                    <option value="roboto">Roboto</option>
                                    <option value="opensans" selected>Open Sans</option>
                                    <option value="lato">Lato</option>
                                    <option value="montserrat">Montserrat</option>
                                    <option value="poppins">Poppins</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Font Boyutu</label>
                                <select class="form-select" name="font_size">
                                    <option value="small">Küçük (14px)</option>
                                    <option value="medium" selected>Normal (16px)</option>
                                    <option value="large">Büyük (18px)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Satır Aralığı</label>
                                <select class="form-select" name="line_height">
                                    <option value="1.4">Dar (1.4)</option>
                                    <option value="1.6" selected>Normal (1.6)</option>
                                    <option value="1.8">Geniş (1.8)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Header Ayarları -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-layout-text-window-reverse me-2"></i>Header Ayarları</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Header Stili</label>
                                <select class="form-select" name="header_style">
                                    <option value="fixed" selected>Sabit (Fixed)</option>
                                    <option value="sticky">Yapışkan (Sticky)</option>
                                    <option value="static">Statik</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Header Arka Plan</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" name="header_bg" value="#ffffff">
                                    <input type="text" class="form-control" value="#ffffff">
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="header_transparent" name="header_transparent">
                                    <label class="form-check-label" for="header_transparent">
                                        Şeffaf Header (Ana sayfada)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Ayarları -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-layout-text-window me-2"></i>Footer Ayarları</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Footer Arka Plan</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" name="footer_bg" value="#212529">
                                    <input type="text" class="form-control" value="#212529">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Footer Metin Rengi</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" name="footer_text" value="#ffffff">
                                    <input type="text" class="form-control" value="#ffffff">
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Telif Hakkı Metni</label>
                                <input type="text" class="form-control" name="copyright_text" value="© 2024 Boztech E-Ticaret. Tüm hakları saklıdır.">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Sağ Kolon -->
            <div class="col-md-4">
                
                <!-- Önizleme -->
                <div class="card mb-4 sticky-top" style="top: 90px;">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-eye me-2"></i>Canlı Önizleme</h5>
                    </div>
                    <div class="card-body">
                        <div id="themePreview" style="border: 1px solid #dee2e6; border-radius: 0.5rem; overflow: hidden;">
                            <!-- Header Preview -->
                            <div style="background: #fd7e14; padding: 1rem; color: white;">
                                <div style="font-size: 1.2rem; font-weight: 700;">Boztech Admin</div>
                            </div>
                            <!-- Content Preview -->
                            <div style="padding: 1rem; background: white;">
                                <h5>Başlık Örneği</h5>
                                <p style="font-size: 0.9rem; color: #6c757d;">
                                    Bu bir örnek metindir. Tema ayarlarınızı buradan önizleyebilirsiniz.
                                </p>
                                <button class="btn btn-sm" style="background: #fd7e14; color: white;">Buton Örneği</button>
                            </div>
                            <!-- Footer Preview -->
                            <div style="background: #212529; padding: 1rem; color: white; font-size: 0.8rem; text-align: center;">
                                © 2024 Boztech E-Ticaret
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Önceden Tanımlı Temalar -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-palette2 me-2"></i>Hazır Temalar</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyTheme('default')">
                                🎨 Varsayılan (Turuncu)
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyTheme('blue')">
                                💙 Mavi Tema
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyTheme('green')">
                                💚 Yeşil Tema
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyTheme('dark')">
                                🌙 Koyu Tema
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyTheme('purple')">
                                💜 Mor Tema
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Hızlı Ayarlar -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-sliders me-2"></i>Hızlı Ayarlar</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="dark_mode" name="dark_mode">
                            <label class="form-check-label" for="dark_mode">
                                Koyu Mod
                            </label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="compact_mode" name="compact_mode">
                            <label class="form-check-label" for="compact_mode">
                                Kompakt Görünüm
                            </label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="animations" name="animations" checked>
                            <label class="form-check-label" for="animations">
                                Animasyonlar
                            </label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="rounded_corners" name="rounded_corners" checked>
                            <label class="form-check-label" for="rounded_corners">
                                Yuvarlatılmış Köşeler
                            </label>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        
        <!-- Kaydet Butonu -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary" onclick="resetTheme()">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Sıfırla
                    </button>
                    <button type="button" class="btn btn-success btn-lg" onclick="saveTheme()">
                        <i class="bi bi-check-lg me-1"></i>Tema Ayarlarını Kaydet
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Hazır temaları uygula
    function applyTheme(theme) {
        const themes = {
            default: {
                primary: '#fd7e14',
                secondary: '#6c757d',
                accent: '#0dcaf0'
            },
            blue: {
                primary: '#0d6efd',
                secondary: '#6c757d',
                accent: '#0dcaf0'
            },
            green: {
                primary: '#198754',
                secondary: '#6c757d',
                accent: '#20c997'
            },
            dark: {
                primary: '#212529',
                secondary: '#495057',
                accent: '#6c757d'
            },
            purple: {
                primary: '#6f42c1',
                secondary: '#6c757d',
                accent: '#d63384'
            }
        };
        
        if (themes[theme]) {
            document.getElementById('primary_color').value = themes[theme].primary;
            document.getElementById('secondary_color').value = themes[theme].secondary;
            document.getElementById('accent_color').value = themes[theme].accent;
            
            // Önizlemeyi güncelle
            updatePreview();
            
            alert('Tema uygulandı! Kaydetmeyi unutmayın.');
        }
    }
    
    // Önizlemeyi güncelle
    function updatePreview() {
        const primaryColor = document.getElementById('primary_color').value;
        const preview = document.getElementById('themePreview');
        const header = preview.querySelector('div[style*="background: #fd7e14"]');
        const button = preview.querySelector('button');
        
        if (header) {
            header.style.background = primaryColor;
        }
        if (button) {
            button.style.background = primaryColor;
        }
    }
    
    // Renk değişikliklerini dinle
    document.querySelectorAll('input[type="color"]').forEach(input => {
        input.addEventListener('change', updatePreview);
    });
    
    // Sıfırla
    function resetTheme() {
        if (confirm('Tüm tema ayarlarını varsayılana döndürmek istediğinize emin misiniz?')) {
            applyTheme('default');
        }
    }
    
    // Kaydet
    function saveTheme() {
        const formData = new FormData(document.getElementById('themeForm'));
        
        fetch('{{ route('admin.theme.update') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Tema ayarları başarıyla kaydedildi!');
                // Cache temizle
                fetch('/admin/clear-cache', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }).then(() => {
                    console.log('Cache cleared');
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Hata oluştu: ' + error);
        });
    }
</script>
@endsection

