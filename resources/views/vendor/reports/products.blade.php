@extends('vendor.layout')

@section('title', 'Ürün Raporu')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Ürün Raporu</h2>
        <div>
            <a href="{{ route('vendor.reports.export-products') }}" class="btn btn-success me-2">
                <i class="fas fa-download"></i> CSV İndir
            </a>
            <a href="{{ route('vendor.reports.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Geri
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Toplam Ürün</h6>
                    <h3>{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Aktif Ürün</h6>
                    <h3>{{ $activeProducts }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Düşük Stok</h6>
                    <h3>{{ $lowStockCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6>Stokta Yok</h6>
                    <h3>{{ $outOfStockCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Ürün Listesi</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ürün Adı</th>
                            <th>Kategori</th>
                            <th>SKU</th>
                            <th>Fiyat</th>
                            <th>Stok</th>
                            <th>Satış Sayısı</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ Str::limit($product->name, 50) }}</td>
                            <td>{{ $product->category->name ?? 'N/A' }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>
                                @php
                                    $currencySymbol = match($product->currency ?? 'TRY') {
                                        'USD' => '$',
                                        'EUR' => '€',
                                        default => '₺'
                                    };
                                @endphp
                                {{ number_format($product->price, 2, ',', '.') }} {{ $currencySymbol }}
                            </td>
                            <td>
                                @if($product->stock == 0)
                                    <span class="badge bg-danger">{{ $product->stock }}</span>
                                @elseif($product->stock < 10)
                                    <span class="badge bg-warning">{{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-success">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td>{{ $product->order_items_count }}</td>
                            <td>
                                @if($product->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Pasif</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Henüz ürün bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection

