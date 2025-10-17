<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($page)
    {
        $pages = [
            'yatirimci-iliskileri' => [
                'title' => 'Yatırımcı İlişkileri',
                'subtitle' => 'Şirketimizin finansal performansı ve yatırımcı bilgileri',
                'content' => '<h2>Finansal Performans</h2><p>Şirketimizin finansal durumu ve yatırımcı ilişkileri hakkında detaylı bilgiler...</p>'
            ],
            'musteri-hizmetleri' => [
                'title' => 'Müşteri Hizmetleri',
                'subtitle' => '7/24 müşteri desteği ve hizmet kalitemiz',
                'content' => '<h2>Müşteri Desteği</h2><p>Müşterilerimize en iyi hizmeti sunmak için sürekli çalışıyoruz...</p>'
            ],
            'kvkk' => [
                'title' => 'Kişisel Verilerin Korunması',
                'subtitle' => 'KVKK uyumluluk politikamız ve gizlilik sözleşmemiz',
                'content' => '<h2>KVKK Politikası</h2><p>Kişisel verilerinizin korunması konusundaki politikalarımız...</p>'
            ],
            'bilgi-guvenligi' => [
                'title' => 'Bilgi Güvenliği Politikası',
                'subtitle' => 'Veri güvenliği ve bilgi güvenliği standartlarımız',
                'content' => '<h2>Bilgi Güvenliği</h2><p>Bilgilerinizin güvenliği için aldığımız önlemler...</p>'
            ],
            'guvenli-alisveris' => [
                'title' => 'Güvenli Alışveriş Kılavuzu',
                'subtitle' => 'Güvenli online alışveriş için ipuçları',
                'content' => '<h2>Güvenli Alışveriş</h2><p>Güvenli online alışveriş yapmak için dikkat edilmesi gerekenler...</p>'
            ],
            'is-sagligi' => [
                'title' => 'İş Sağlığı ve Güvenliği',
                'subtitle' => 'Çevre politikamız ve iş sağlığı standartlarımız',
                'content' => '<h2>İş Sağlığı ve Güvenliği</h2><p>Çalışanlarımızın sağlığı ve güvenliği önceliğimizdir...</p>'
            ],
            'odeme-ortagi-ol' => [
                'title' => 'Ödeme Ortağı Olmak İstiyorum',
                'subtitle' => 'Ödeme çözümleri partnerliği fırsatları',
                'content' => '<h2>Ödeme Ortağı</h2><p>Ödeme çözümleri alanında iş ortağı olmak için...</p>'
            ],
            'tedarikci-kurallar' => [
                'title' => 'Tedarikçi Davranış Kuralları',
                'subtitle' => 'Tedarikçilerimiz için etik ve davranış kuralları',
                'content' => '<h2>Tedarikçi Kuralları</h2><p>Tedarikçilerimizin uyması gereken kurallar...</p>'
            ],
            'girisimci-kadinlar' => [
                'title' => 'Girişimci Kadınlara Teknoloji Gücü',
                'subtitle' => 'Kadın girişimcilere özel destek programımız',
                'content' => '<h2>Kadın Girişimciler</h2><p>Kadın girişimcilere teknoloji alanında destek...</p>'
            ],
            'teslimat-noktasi-ol' => [
                'title' => 'Teslimat Noktası Olmak İstiyorum',
                'subtitle' => 'Lojistik ağımıza katılın',
                'content' => '<h2>Teslimat Noktası</h2><p>Lojistik ağımızda teslimat noktası olmak için...</p>'
            ],
            'odeme-secenekleri' => [
                'title' => 'Ödeme Seçenekleri',
                'subtitle' => 'Güvenli ve kolay ödeme yöntemleri',
                'content' => '<h2>Ödeme Yöntemleri</h2><p>Kabul ettiğimiz ödeme seçenekleri...</p>'
            ],
            'banka-kampanyalari' => [
                'title' => 'Banka Kampanyaları',
                'subtitle' => 'Partner bankalarımızın özel kampanyaları',
                'content' => '<h2>Banka Kampanyaları</h2><p>Partner bankalarımızın kampanyaları...</p>'
            ],
            'islem-rehberi' => [
                'title' => 'İşlem Rehberi',
                'subtitle' => 'Platform kullanımı için detaylı rehber',
                'content' => '<h2>İşlem Rehberi</h2><p>Platformumuzu nasıl kullanacağınız...</p>'
            ],
            'cozum-merkezi' => [
                'title' => 'Çözüm Merkezi',
                'subtitle' => 'Sorunlarınız için hızlı çözümler',
                'content' => '<h2>Çözüm Merkezi</h2><p>Karşılaştığınız sorunlar için çözümler...</p>'
            ],
            'etik-ihbar' => [
                'title' => 'Ticaret Etik İhbar Hattı',
                'subtitle' => 'Etik ihlal bildirimleri için güvenli kanal',
                'content' => '<h2>Etik İhbar Hattı</h2><p>Etik ihlalleri bildirmek için güvenli kanal...</p>'
            ]
        ];

        if (!isset($pages[$page])) {
            abort(404);
        }

        $pageData = $pages[$page];
        
        return view('pages.generic', [
            'pageTitle' => $pageData['title'],
            'pageSubtitle' => $pageData['subtitle'],
            'pageContent' => $pageData['content'],
            'breadcrumbs' => [
                ['title' => 'Ana Sayfa', 'url' => route('home')]
            ],
            'showContactInfo' => true
        ]);
    }
}