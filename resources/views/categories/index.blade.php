@extends('layouts.app')

@section('title', 'Kategoriler - Ticaret Marketplace')

@section('description', 'Tüm kategorileri keşfedin. Binlerce ürün kategorisi ile ihtiyacınız olan her şeyi bulun.')

@section('styles')
    <style>
        :root {
            --alibaba-orange: #FF6A00;
            --alibaba-dark-orange: #E55A00;
            --alibaba-blue: #1890FF;
            --alibaba-dark-blue: #096DD9;
            --alibaba-gray: #F5F5F5;
            --alibaba-dark-gray: #262626;
            --alibaba-text: #333333;
            --alibaba-light-gray: #FAFAFA;
            --alibaba-border: #E8E8E8;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--alibaba-light-gray);
            color: var(--alibaba-text);
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%) !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: none;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .breadcrumb-section {
            background: white;
            border-bottom: 1px solid var(--alibaba-border);
        }
        
        .breadcrumb {
            margin-bottom: 0;
        }
        
        .breadcrumb-item a {
            color: var(--alibaba-orange);
            text-decoration: none;
        }
        
        .breadcrumb-item a:hover {
            text-decoration: underline;
        }
        
        .breadcrumb-item.active {
            color: var(--alibaba-text);
        }
        
        .categories-section {
            background: white;
            padding: 3rem 0;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--alibaba-text);
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            border-radius: 2px;
        }
        
        .category-card {
            background: white;
            border: 1px solid var(--alibaba-border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-color: var(--alibaba-orange);
        }
        
        .category-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: white;
        }
        
        .category-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--alibaba-text);
            margin-bottom: 0.75rem;
            text-align: center;
        }
        
        .category-description {
            color: #666;
            text-align: center;
            margin-bottom: 1rem;
            line-height: 1.4;
            font-size: 0.9rem;
        }
        
        .category-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding: 0.75rem;
            background: var(--alibaba-gray);
            border-radius: 8px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--alibaba-orange);
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: #666;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 0.9rem;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--alibaba-dark-orange) 0%, #CC4A00 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 106, 0, 0.3);
        }
        
        .subcategories {
            margin-top: 1rem;
        }
        
        .subcategory-item {
            display: inline-block;
            background: var(--alibaba-gray);
            color: var(--alibaba-text);
            padding: 0.5rem 1rem;
            margin: 0.25rem;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        
        .subcategory-item:hover {
            background: var(--alibaba-orange);
            color: white;
            transform: translateY(-2px);
        }
        
        .footer {
            background: var(--alibaba-dark-gray);
            color: white;
            padding: 3rem 0 2rem;
        }
        
        .footer h5 {
            color: var(--alibaba-orange);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .container {
            max-width: 1200px;
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 2rem;
            }
            
            .category-card {
                padding: 1.5rem;
            }
            
            .category-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-shop me-2"></i>Ticaret Marketplace
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Ana Sayfa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/categories">Kategoriler</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/catalog">Ürünler</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="/login">Giriş Yap</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/register">Kayıt Ol</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <section class="breadcrumb-section py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Ana Sayfa</a></li>
                    <li class="breadcrumb-item active">Kategoriler</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h1 class="section-title">Tüm Kategoriler</h1>

            <div class="row">
                @foreach($categories as $category)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="{{ $category->icon ?? 'bi-tags' }}"></i>
                        </div>
                        <h3 class="category-title">{{ $category->name }}</h3>
                        <p class="category-description">{{ $category->description }}</p>

                        <div class="category-stats">
                            <div class="stat-item">
                                <div class="stat-number">{{ $category->products_count }}</div>
                                <div class="stat-label">Toplam Ürün</div>
                                <div class="text-muted small">Aktif: {{ $category->active_products_count }}</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $category->subcategories_count }}</div>
                                <div class="stat-label">Alt Kategori</div>
                            </div>
                        </div>

                        <a href="/category/{{ $category->slug }}" class="btn btn-primary">
                            <i class="bi bi-arrow-right me-2"></i>Kategoriye Git
                        </a>

                        @if($category->children && $category->children->count())
                        <div class="subcategories">
                            @foreach($category->children->take(3) as $child)
                                <a href="/category/{{ $category->slug }}/{{ $child->slug }}" class="subcategory-item">{{ $child->name }}</a>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection
