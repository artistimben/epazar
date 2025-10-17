@extends('pages.template')

@section('title', 'İş Ortaklarımız - Ticaret Marketplace')

@php
$pageTitle = 'İş Ortaklarımız';
$pageSubtitle = 'Güçlü iş ortaklarımızla birlikte büyüyoruz';
$breadcrumbs = [
    ['title' => 'Kurumsal', 'url' => '#']
];
$pageContent = '
<div class="row">
    <div class="col-12">
        <h2>Stratejik Ortaklarımız</h2>
        <p>Başarımızın temelinde güçlü iş ortaklıklarımız yatmaktadır. Teknoloji, lojistik, ödeme ve güvenlik alanlarında sektörün önde gelen şirketleriyle iş birliği yapıyoruz.</p>
        
        <h2>Teknoloji Ortaklarımız</h2>
        <div class="row">
            <div class="col-md-6">
                <h3>Microsoft Azure</h3>
                <p>Bulut altyapımızı Microsoft Azure üzerinden sağlıyoruz. 99.9% uptime garantisi ile kesintisiz hizmet sunuyoruz.</p>
            </div>
            <div class="col-md-6">
                <h3>Amazon Web Services</h3>
                <p>CDN ve global erişim için AWS\'nin gücünden yararlanıyoruz.</p>
            </div>
        </div>
        
        <h2>Lojistik Ortaklarımız</h2>
        <ul>
            <li><strong>Yurtiçi Kargo:</strong> Türkiye genelinde hızlı teslimat</li>
            <li><strong>MNG Kargo:</strong> Uluslararası gönderiler</li>
            <li><strong>UPS:</strong> Global lojistik çözümleri</li>
            <li><strong>DHL:</strong> Hızlı ve güvenli uluslararası teslimat</li>
        </ul>
        
        <h2>Ödeme Ortaklarımız</h2>
        <div class="row">
            <div class="col-md-4">
                <h3>İyzico</h3>
                <p>Güvenli ödeme altyapısı</p>
            </div>
            <div class="col-md-4">
                <h3>PayPal</h3>
                <p>Uluslararası ödemeler</p>
            </div>
            <div class="col-md-4">
                <h3>Garanti BBVA</h3>
                <p>Banka entegrasyonu</p>
            </div>
        </div>
        
        <h2>İş Ortağı Olmak İster misiniz?</h2>
        <p>Güçlü iş ortaklıkları kurmak ve birlikte büyümek için bizimle iletişime geçin. Teknoloji, lojistik, ödeme ve diğer alanlarda iş birliği fırsatları değerlendiriyoruz.</p>
        
        <div class="alert alert-info">
            <h4 class="alert-heading">Ortaklık Başvurusu</h4>
            <p>İş ortağı olmak için <a href="mailto:partnership@ticaret.com">partnership@ticaret.com</a> adresinden bizimle iletişime geçebilirsiniz.</p>
        </div>
    </div>
</div>
';
$showContactInfo = true;
@endphp
