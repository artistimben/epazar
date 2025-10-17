@extends('pages.template')

@section('title', 'Ticaret Blog - Ticaret Marketplace')

@php
$pageTitle = 'Ticaret Blog';
$pageSubtitle = 'E-ticaret dünyasından son haberler ve ipuçları';
$breadcrumbs = [
    ['title' => 'Ticaret', 'url' => '#']
];
$pageContent = '
<div class="row">
    <div class="col-12">
        <h2>Son Blog Yazıları</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">E-ticarette Başarı İçin 10 Altın Kural</h5>
                        <p class="card-text">E-ticaret dünyasında başarılı olmak için bilmeniz gereken temel kurallar...</p>
                        <small class="text-muted">15 Ekim 2024</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Dijital Pazarlama Stratejileri</h5>
                        <p class="card-text">Online satışlarınızı artırmak için etkili dijital pazarlama yöntemleri...</p>
                        <small class="text-muted">12 Ekim 2024</small>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-center mt-4">
            <em>Daha fazla blog yazısı yakında eklenecek...</em>
        </p>
    </div>
</div>
';
@endphp
