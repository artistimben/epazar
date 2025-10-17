<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FooterItem;

class FooterItemSeeder extends Seeder
{
    public function run()
    {
        // Kurumsal Bölümü
        $kurumsalItems = [
            ['section' => 'kurumsal', 'title' => 'Hakkımızda', 'url' => '/hakkimizda', 'sort_order' => 1],
            ['section' => 'kurumsal', 'title' => 'İş Ortaklarımız', 'url' => '/is-ortaklarimiz', 'sort_order' => 2],
            ['section' => 'kurumsal', 'title' => 'Yatırımcı İlişkileri', 'url' => '/yatirimci-iliskileri', 'sort_order' => 3],
            ['section' => 'kurumsal', 'title' => 'Müşteri Hizmetleri', 'url' => '/musteri-hizmetleri', 'sort_order' => 4],
            ['section' => 'kurumsal', 'title' => 'Kariyer', 'url' => '/kariyer', 'sort_order' => 5],
            ['section' => 'kurumsal', 'title' => 'Kişisel Verilerin Korunması', 'url' => '/kvkk', 'sort_order' => 6],
            ['section' => 'kurumsal', 'title' => 'Bilgi Güvenliği Politikası', 'url' => '/bilgi-guvenligi', 'sort_order' => 7],
            ['section' => 'kurumsal', 'title' => 'Güvenli Alışveriş Kılavuzu', 'url' => '/guvenli-alisveris', 'sort_order' => 8],
            ['section' => 'kurumsal', 'title' => 'İş Sağlığı ve Güvenliği Çevre Politikamız', 'url' => '/is-sagligi', 'sort_order' => 9],
            ['section' => 'kurumsal', 'title' => 'İletişim', 'url' => '/iletisim', 'sort_order' => 10],
        ];

        // Ticaret Bölümü
        $ticaretItems = [
            ['section' => 'ticaret', 'title' => 'Ticaret Blog', 'url' => '/blog', 'sort_order' => 1],
            ['section' => 'ticaret', 'title' => 'Satıcı Olmak İstiyorum', 'url' => '/satici-ol', 'sort_order' => 2],
            ['section' => 'ticaret', 'title' => 'Ödeme Ortağı Olmak İstiyorum', 'url' => '/odeme-ortagi-ol', 'sort_order' => 3],
            ['section' => 'ticaret', 'title' => 'Tedarikçi Davranış Kuralları', 'url' => '/tedarikci-kurallar', 'sort_order' => 4],
            ['section' => 'ticaret', 'title' => 'Girişimci Kadınlara Teknoloji Gücü', 'url' => '/girisimci-kadinlar', 'sort_order' => 5],
            ['section' => 'ticaret', 'title' => 'Teslimat Noktası Olmak İstiyorum', 'url' => '/teslimat-noktasi-ol', 'sort_order' => 6],
            ['section' => 'ticaret', 'title' => 'Ödeme Seçenekleri', 'url' => '/odeme-secenekleri', 'sort_order' => 7],
            ['section' => 'ticaret', 'title' => 'Banka Kampanyaları', 'url' => '/banka-kampanyalari', 'sort_order' => 8],
            ['section' => 'ticaret', 'title' => 'İşlem Rehberi', 'url' => '/islem-rehberi', 'sort_order' => 9],
        ];

        // Sosyal Medya Bölümü
        $socialItems = [
            ['section' => 'social', 'title' => 'Instagram', 'url' => 'https://instagram.com/ticaret', 'icon' => 'bi-instagram', 'sort_order' => 1],
            ['section' => 'social', 'title' => 'YouTube', 'url' => 'https://youtube.com/ticaret', 'icon' => 'bi-youtube', 'sort_order' => 2],
            ['section' => 'social', 'title' => 'Twitter', 'url' => 'https://twitter.com/ticaret', 'icon' => 'bi-twitter', 'sort_order' => 3],
            ['section' => 'social', 'title' => 'LinkedIn', 'url' => 'https://linkedin.com/company/ticaret', 'icon' => 'bi-linkedin', 'sort_order' => 4],
            ['section' => 'social', 'title' => 'Spotify', 'url' => 'https://spotify.com/ticaret', 'icon' => 'bi-spotify', 'sort_order' => 5],
            ['section' => 'social', 'title' => 'Facebook', 'url' => 'https://facebook.com/ticaret', 'icon' => 'bi-facebook', 'sort_order' => 6],
            ['section' => 'social', 'title' => 'Pinterest', 'url' => 'https://pinterest.com/ticaret', 'icon' => 'bi-pinterest', 'sort_order' => 7],
        ];

        // Mobil Uygulamalar Bölümü
        $mobileItems = [
            ['section' => 'mobile', 'title' => 'APP STORE', 'url' => 'https://apps.apple.com/ticaret', 'button_text' => 'APP STORE\'dan İNDİREBİLİRSİNİZ', 'icon' => 'bi-apple', 'sort_order' => 1],
            ['section' => 'mobile', 'title' => 'GOOGLE PLAY', 'url' => 'https://play.google.com/store/apps/ticaret', 'button_text' => 'GOOGLE PLAY\'dan İNDİREBİLİRSİNİZ', 'icon' => 'bi-google-play', 'sort_order' => 2],
            ['section' => 'mobile', 'title' => 'APP GALLERY', 'url' => 'https://appgallery.huawei.com/ticaret', 'button_text' => 'APP GALLERY\'den İNDİREBİLİRSİNİZ', 'icon' => 'bi-huawei', 'sort_order' => 3],
        ];

        // Destek Bölümü
        $supportItems = [
            ['section' => 'support', 'title' => 'Çözüm Merkezi', 'url' => '/cozum-merkezi', 'button_text' => 'Çözüm Merkezine bağlanın', 'sort_order' => 1],
            ['section' => 'support', 'title' => 'Çağrı Merkezi', 'url' => 'tel:08502524000', 'button_text' => '0850 252 40 00', 'sort_order' => 2],
            ['section' => 'support', 'title' => 'WhatsApp Destek', 'url' => 'https://wa.me/908502524000', 'button_text' => 'WhatsApp Destek', 'icon' => 'bi-whatsapp', 'sort_order' => 3],
            ['section' => 'support', 'title' => 'Etik İhbar Hattı', 'url' => '/etik-ihbar', 'button_text' => 'Ticaret Etik İhbar Hattı', 'sort_order' => 4],
        ];

        // Tüm bölümleri birleştir
        $allItems = array_merge($kurumsalItems, $ticaretItems, $socialItems, $mobileItems, $supportItems);

        // Veritabanına ekle
        foreach ($allItems as $item) {
            FooterItem::create($item);
        }
    }
}