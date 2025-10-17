@extends('pages.template')

@section('title', 'Satıcı Olmak İstiyorum - Ticaret Marketplace')

@php
$pageTitle = 'Satıcı Olmak İstiyorum';
$pageSubtitle = 'İşinizi büyütün, global pazarlara açılın';
$breadcrumbs = [
    ['title' => 'Ticaret', 'url' => '#']
];
$pageContent = '
<div class="row">
    <div class="col-12">
        <h2>Neden Ticaret Marketplace\'de Satıcı Olmalısınız?</h2>
        <p>Ticaret Marketplace, ürünlerinizi 500.000\'den fazla alıcıya ulaştırmanızı sağlar. Güçlü altyapımız ve destek ekibimizle işinizi büyütün.</p>
        
        <h2>Satıcı Avantajları</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <i class="bi bi-people-fill text-primary me-3" style="font-size: 1.5rem;"></i>
                    <div>
                        <h4>Geniş Müşteri Ağı</h4>
                        <p>500.000+ kayıtlı alıcıya erişim</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <i class="bi bi-globe text-success me-3" style="font-size: 1.5rem;"></i>
                    <div>
                        <h4>Global Erişim</h4>
                        <p>150+ ülkede satış yapabilme imkanı</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <i class="bi bi-shield-check text-warning me-3" style="font-size: 1.5rem;"></i>
                    <div>
                        <h4>Güvenli Ödeme</h4>
                        <p>Güvenli ödeme altyapısı ve korumalı alışveriş</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex">
                    <i class="bi bi-truck text-info me-3" style="font-size: 1.5rem;"></i>
                    <div>
                        <h4>Lojistik Desteği</h4>
                        <p>Güvenilir lojistik ortaklarımızla teslimat</p>
                    </div>
                </div>
            </div>
        </div>
        
        <h2>Satıcı Olma Süreci</h2>
        <div class="row">
            <div class="col-md-3 text-center mb-4">
                <div class="stats-card">
                    <i class="bi bi-person-plus" style="font-size: 2rem; margin-bottom: 10px;"></i>
                    <h4 class="mt-3">Kayıt Ol</h4>
                    <p>Hızlı ve kolay kayıt süreci</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="stats-card">
                    <i class="bi bi-file-check" style="font-size: 2rem; margin-bottom: 10px;"></i>
                    <h4 class="mt-3">Doğrula</h4>
                    <p>Belgelerinizi yükleyin ve onaylanın</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="stats-card">
                    <i class="bi bi-box-seam" style="font-size: 2rem; margin-bottom: 10px;"></i>
                    <h4 class="mt-3">Ürün Ekle</h4>
                    <p>Ürünlerinizi platforma yükleyin</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="stats-card">
                    <i class="bi bi-graph-up" style="font-size: 2rem; margin-bottom: 10px;"></i>
                    <h4 class="mt-3">Satmaya Başla</h4>
                    <p>Global pazarlarda satış yapın</p>
                </div>
            </div>
        </div>
        
        <h2>Gerekli Belgeler</h2>
        <div class="alert alert-info">
            <h4 class="alert-heading">Bireysel Satıcılar için:</h4>
            <ul class="mb-0">
                <li>Kimlik belgesi fotokopisi</li>
                <li>İkametgah belgesi</li>
                <li>Banka hesap bilgileri</li>
                <li>Vergi levhası (varsa)</li>
            </ul>
        </div>
        
        <div class="alert alert-warning">
            <h4 class="alert-heading">Kurumsal Satıcılar için:</h4>
            <ul class="mb-0">
                <li>Şirket kuruluş belgesi</li>
                <li>Vergi levhası</li>
                <li>İmza sirküleri</li>
                <li>Banka hesap bilgileri</li>
                <li>Faaliyet belgesi</li>
            </ul>
        </div>
        
        <h2>Komisyon Oranları</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Komisyon Oranı</th>
                        <th>Açıklama</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Elektronik</td>
                        <td>%5</td>
                        <td>Teknoloji ürünleri</td>
                    </tr>
                    <tr>
                        <td>Tekstil</td>
                        <td>%4</td>
                        <td>Giyim ve aksesuar</td>
                    </tr>
                    <tr>
                        <td>Ev & Yaşam</td>
                        <td>%6</td>
                        <td>Ev eşyaları ve dekorasyon</td>
                    </tr>
                    <tr>
                        <td>Otomotiv</td>
                        <td>%3</td>
                        <td>Yedek parça ve aksesuar</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="text-center mt-5">
            <a href="mailto:satici@ticaret.com?subject=Satıcı Başvurusu" class="btn btn-primary btn-lg me-3">
                <i class="bi bi-envelope me-2"></i>Satıcı Başvurusu Yap
            </a>
            <a href="/odeme-secenekleri" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-info-circle me-2"></i>Ödeme Seçenekleri
            </a>
        </div>
    </div>
</div>
';
$showContactInfo = true;
@endphp
