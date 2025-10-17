@extends('pages.template')

@section('title', 'Hakkımızda - Ticaret Marketplace')

@php
$pageTitle = 'Hakkımızda';
$pageSubtitle = 'Türkiye\'nin en büyük B2B e-ticaret platformu olarak hizmet veriyoruz';
$breadcrumbs = [
    ['title' => 'Kurumsal', 'url' => '#']
];
$pageContent = '
<div class="row">
    <div class="col-12">
        <h2>Misyonumuz</h2>
        <p>Türkiye\'deki tüm işletmelerin dijital dönüşümünü hızlandırmak ve global pazarlara açılmalarını kolaylaştırmak için güvenilir, kapsamlı ve yenilikçi bir B2B e-ticaret platformu sunmak.</p>
        
        <h2>Vizyonumuz</h2>
        <p>2025 yılına kadar Türkiye\'nin en büyük B2B e-ticaret platformu olmak ve Orta Doğu, Avrupa ve Afrika bölgelerinde lider konuma gelmek.</p>
        
        <h2>Değerlerimiz</h2>
        <ul>
            <li><strong>Güven:</strong> Tüm işlemlerimizde şeffaflık ve güvenilirlik önceliğimizdir</li>
            <li><strong>İnovasyon:</strong> Sürekli gelişim ve teknolojik yeniliklerle sektörü şekillendiriyoruz</li>
            <li><strong>Müşteri Odaklılık:</strong> Müşterilerimizin başarısı bizim başarımızdır</li>
            <li><strong>Sürdürülebilirlik:</strong> Çevresel ve sosyal sorumluluklarımızı yerine getiriyoruz</li>
            <li><strong>Kalite:</strong> Her hizmetimizde en yüksek kalite standartlarını uyguluyoruz</li>
        </ul>
        
        <h2>Hikayemiz</h2>
        <p>2020 yılında kurulan Ticaret Marketplace, pandemi döneminde dijitalleşme ihtiyacının artmasıyla birlikte hızla büyüdü. Bugün 50.000\'den fazla satıcı ve 500.000\'den fazla alıcıya hizmet veriyoruz.</p>
        
        <h2>Rakamlarla Ticaret</h2>
        <div class="row mt-4">
            <div class="col-md-3 text-center mb-3">
                <div class="stats-card">
                    <h3>50K+</h3>
                    <p>Aktif Satıcı</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="stats-card">
                    <h3>500K+</h3>
                    <p>Kayıtlı Alıcı</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="stats-card">
                    <h3>2M+</h3>
                    <p>Ürün Çeşidi</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="stats-card">
                    <h3>150+</h3>
                    <p>Ülke</p>
                </div>
            </div>
        </div>
    </div>
</div>
';
$showContactInfo = true;
@endphp
