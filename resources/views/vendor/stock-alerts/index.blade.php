@extends('vendor.layout')

@section('title', 'Stok Uyarıları')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Stok Uyarıları</h2>
        <a href="{{ route('vendor.stock-alerts.check') }}" class="btn btn-primary">
            <i class="fas fa-sync"></i> Stokları Kontrol Et
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Aktif Uyarılar</h6>
                    <h3 class="mb-0">{{ $activeCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6>Stokta Yok</h6>
                    <h3 class="mb-0">{{ $outOfStockCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h6>Düşük Stok</h6>
                    <h3 class="mb-0">{{ $lowStockCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-4">
                    <label>Durum</label>
                    <select name="status" class="form-control">
                        <option value="">Tümü</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Çözüldü</option>
                        <option value="ignored" {{ request('status') == 'ignored' ? 'selected' : '' }}>Yoksayıldı</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Uyarı Türü</label>
                    <select name="alert_type" class="form-control">
                        <option value="">Tümü</option>
                        <option value="low_stock" {{ request('alert_type') == 'low_stock' ? 'selected' : '' }}>Düşük Stok</option>
                        <option value="out_of_stock" {{ request('alert_type') == 'out_of_stock' ? 'selected' : '' }}>Stokta Yok</option>
                        <option value="restock_needed" {{ request('alert_type') == 'restock_needed' ? 'selected' : '' }}>Stok Gerekli</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Alerts Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Ürün</th>
                            <th>Mevcut Stok</th>
                            <th>Eşik Değer</th>
                            <th>Uyarı Türü</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alerts as $alert)
                        <tr class="{{ $alert->alert_type == 'out_of_stock' ? 'table-danger' : ($alert->alert_type == 'low_stock' ? 'table-warning' : '') }}">
                            <td>
                                <strong>{{ $alert->product->name }}</strong><br>
                                <small class="text-muted">SKU: {{ $alert->product->sku }}</small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $alert->severity }}">
                                    {{ $alert->current_stock }}
                                </span>
                            </td>
                            <td>{{ $alert->threshold }}</td>
                            <td>
                                <span class="badge bg-{{ $alert->severity }}">
                                    {{ $alert->alert_type_label }}
                                </span>
                            </td>
                            <td>
                                @if($alert->status == 'active')
                                    <span class="badge bg-warning">Aktif</span>
                                @elseif($alert->status == 'resolved')
                                    <span class="badge bg-success">Çözüldü</span>
                                @else
                                    <span class="badge bg-secondary">Yoksayıldı</span>
                                @endif
                            </td>
                            <td>{{ $alert->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                @if($alert->status == 'active')
                                <div class="btn-group">
                                    <a href="{{ route('vendor.products.edit', $alert->product_id) }}" class="btn btn-sm btn-primary" title="Ürünü Düzenle">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('vendor.stock-alerts.resolve', $alert->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Çözüldü">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('vendor.stock-alerts.ignore', $alert->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-secondary" title="Yoksay">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                <i class="fas fa-check-circle text-success fa-2x mb-3"></i><br>
                                Hiç stok uyarısı bulunmuyor. Harika!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $alerts->links() }}
        </div>
    </div>

    <div class="alert alert-info mt-4">
        <i class="fas fa-info-circle"></i> 
        <strong>Bilgi:</strong> Stok uyarıları otomatik olarak oluşturulur. Stok 10'un altına düştüğünde veya tükendiğinde uyarı alırsınız.
    </div>
</div>
@endsection

