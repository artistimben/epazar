@extends('layouts.admin')

@section('title', 'Kargo Yönetimi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Kargo Yönetimi</h2>
            <p class="text-muted mb-0">Kargo şirketlerini ve fiyatlandırmalarını yönetin</p>
        </div>
        <a href="{{ route('admin.carriers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Yeni Kargo Şirketi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Kargo Şirketleri Listesi -->
    <div class="card">
        <div class="card-body">
            @if($carriers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ad</th>
                                <th>Kod</th>
                                <th>Fiyatlandırma Tipi</th>
                                <th>Temel Fiyat</th>
                                <th>Durum</th>
                                <th>Sıralama</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($carriers as $carrier)
                                <tr>
                                    <td>{{ $carrier->id }}</td>
                                    <td>
                                        <strong>{{ $carrier->name }}</strong>
                                        @if($carrier->logo)
                                            <img src="{{ $carrier->logo }}" alt="{{ $carrier->name }}" class="ms-2" style="max-height: 30px;">
                                        @endif
                                    </td>
                                    <td><code>{{ $carrier->code }}</code></td>
                                    <td>
                                        @switch($carrier->pricing_type)
                                            @case('desi') Desi @break
                                            @case('kg') KG @break
                                            @case('fixed') Sabit @break
                                            @case('desi_kg') Desi + KG @break
                                        @endswitch
                                    </td>
                                    <td>{{ number_format($carrier->base_price, 2) }} ₺</td>
                                    <td>
                                        @if($carrier->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Pasif</span>
                                        @endif
                                    </td>
                                    <td>{{ $carrier->sort_order }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.carriers.edit', $carrier->id) }}" class="btn btn-outline-primary" title="Düzenle">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.carriers.destroy', $carrier->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu kargo şirketini silmek istediğinizden emin misiniz?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Sil">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-truck fs-1 text-muted"></i>
                    <p class="text-muted mt-3">Henüz kargo şirketi eklenmemiş.</p>
                    <a href="{{ route('admin.carriers.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>İlk Kargo Şirketini Ekle
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

