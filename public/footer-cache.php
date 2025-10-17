<?php
// Footer cache dosyası - Resimdeki tasarıma göre güncellendi
$cacheFile = __DIR__ . '/cache/footer.html';
$cacheTime = 3600; // 1 saat

// Cache kontrolü
if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
    include $cacheFile;
    exit;
}

// Footer verilerini veritabanından çek
try {
    require_once __DIR__ . '/../vendor/autoload.php';
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    $footerData = \App\Models\FooterItem::getFooterData();
} catch (Exception $e) {
    $footerData = [
        'kurumsal' => collect(), 
        'ticaret' => collect(), 
        'social' => collect(),
        'mobile' => collect(), 
        'support' => collect()
    ];
}

// Cache dizinini oluştur
if (!file_exists(dirname($cacheFile))) {
    mkdir(dirname($cacheFile), 0755, true);
}

// Footer HTML'ini oluştur
ob_start();
?>

<footer class="footer-main">
    <div class="container">
        <div class="footer-content">
            <!-- Sol Bölüm - 4 Sütun -->
            <div class="footer-columns">
                <!-- Kurumsal Sütunu -->
                <div class="footer-column">
                    <h3 class="footer-title">Kurumsal</h3>
                    <ul class="footer-links">
                        <?php foreach($footerData['kurumsal'] as $item): ?>
                        <li><a href="<?php echo htmlspecialchars($item->url); ?>"><?php echo htmlspecialchars($item->title); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Ticaret Sütunu -->
                <div class="footer-column">
                    <h3 class="footer-title">Ticaret</h3>
                    <ul class="footer-links">
                        <?php foreach($footerData['ticaret'] as $item): ?>
                        <li><a href="<?php echo htmlspecialchars($item->url); ?>"><?php echo htmlspecialchars($item->title); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Sosyal Medya Sütunu -->
                <div class="footer-column">
                    <h3 class="footer-title">Bizi Takip Edin</h3>
                    <div class="social-icons">
                        <?php foreach($footerData['social'] as $item): ?>
                        <a href="<?php echo htmlspecialchars($item->url); ?>" class="social-icon" target="_blank" rel="noopener">
                            <i class="<?php echo htmlspecialchars($item->icon); ?>"></i>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Mobil Uygulamalar Sütunu -->
                <div class="footer-column">
                    <h3 class="footer-title">Mobil Uygulamalar</h3>
                    <div class="mobile-apps">
                        <?php foreach($footerData['mobile'] as $item): ?>
                        <a href="<?php echo htmlspecialchars($item->url); ?>" class="app-download-btn <?php echo strtolower(str_replace(' ', '-', $item->title)); ?>" target="_blank" rel="noopener">
                            <i class="<?php echo htmlspecialchars($item->icon); ?>"></i>
                            <span><?php echo htmlspecialchars($item->button_text); ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Sağ Bölüm - Destek Paneli -->
            <div class="footer-support">
                <div class="support-card">
                    <h3 class="support-question">Aklınıza takılan bir soru mu var?</h3>
                    
                    <div class="support-actions">
                        <a href="/cozum-merkezi" class="btn btn-orange">Çözüm Merkezine bağlanın</a>
                        <span class="separator">veya</span>
                        <p class="call-center">Çağrı Merkezimizi arayın</p>
                        <a href="tel:08502524000" class="phone-number">0850 252 40 00</a>
                        <a href="https://wa.me/908502524000" class="btn btn-whatsapp">
                            <i class="fab fa-whatsapp"></i>
                            WhatsApp Destek
                        </a>
                        <span class="separator">veya</span>
                        <a href="/etik-ihbar" class="ethics-link">Ticaret Etik İhbar Hattı</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer Styling */
.footer-main {
    background-color: #f8f9fa;
    padding: 40px 0;
    margin-top: 60px;
}

.footer-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 40px;
    align-items: start;
}

.footer-columns {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
}

.footer-column h3.footer-title {
    color: #ff6b35;
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 20px;
    border-bottom: 2px solid #ff6b35;
    padding-bottom: 8px;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-links a {
    color: #333;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: #ff6b35;
}

/* Sosyal Medya İkonları */
.social-icons {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.social-icon {
    width: 40px;
    height: 40px;
    background-color: #333;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.social-icon:hover {
    background-color: #ff6b35;
    color: white;
}

.social-icon i {
    font-size: 16px;
}

/* Mobil Uygulama Butonları */
.mobile-apps {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.app-download-btn {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    font-size: 12px;
    font-weight: 500;
    transition: transform 0.3s ease;
}

.app-download-btn:hover {
    transform: translateY(-2px);
    color: white;
}

.app-download-btn.app-store {
    background-color: #000;
}

.app-download-btn.google-play {
    background-color: #00a650;
}

.app-download-btn.app-gallery {
    background-color: #ff6900;
}

.app-download-btn i {
    margin-right: 10px;
    font-size: 20px;
}

/* Destek Paneli */
.footer-support {
    display: flex;
    justify-content: flex-end;
}

.support-card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    text-align: center;
    min-width: 280px;
}

.support-question {
    color: #ff6b35;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px;
}

.support-actions {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.btn {
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-orange {
    background-color: #ff6b35;
    color: white;
}

.btn-orange:hover {
    background-color: #e55a2b;
    color: white;
}

.btn-whatsapp {
    background-color: #25d366;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-whatsapp:hover {
    background-color: #20ba5a;
    color: white;
}

.separator {
    color: #666;
    font-size: 14px;
    margin: 5px 0;
}

.call-center {
    color: #333;
    font-size: 14px;
    margin: 0;
}

.phone-number {
    color: #ff6b35;
    font-size: 24px;
    font-weight: bold;
    text-decoration: none;
}

.phone-number:hover {
    color: #e55a2b;
}

.ethics-link {
    color: #007bff;
    text-decoration: underline;
    font-size: 14px;
}

.ethics-link:hover {
    color: #0056b3;
}

/* Responsive */
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .footer-columns {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .footer-support {
        justify-content: center;
    }
    
    .support-card {
        min-width: auto;
        width: 100%;
    }
}

@media (max-width: 480px) {
    .footer-columns {
        grid-template-columns: 1fr;
    }
    
    .social-icons {
        grid-template-columns: repeat(4, 1fr);
    }
}
</style>

<?php
$footerHtml = ob_get_clean();

// Cache'e yaz
file_put_contents($cacheFile, $footerHtml);

// HTML'i göster
echo $footerHtml;
?>