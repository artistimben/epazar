@extends('vendor.layout')

@section('title', 'Promosyon & Kampanya Yönetimi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Promosyon & Kampanya Yönetimi</h2>
        <a href="{{ route('vendor.promotions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Yeni Kampanya
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Aktif Kampanyalar</h6>
                    <h3 class="mb-0">{{ $activeCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6>Süresi Dolmuş</h6>
                    <h3 class="mb-0">{{ $expiredCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Toplam Kullanım</h6>
                    <h3 class="mb-0">{{ $totalUsages }}</h3>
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
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Süresi Dolmuş</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Pasif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Promotions Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kampanya Adı</th>
                            <th>Kod</th>
                            <th>Tür</th>
                            <th>İndirim</th>
                            <th>Kullanım</th>
                            <th>Süre</th>
                            <th>Durum</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promotions as $promotion)
                        <tr>
                            <td><strong>{{ $promotion->name }}</strong></td>
                            <td><code>{{ $promotion->code }}</code></td>
                            <td>
                                <span class="badge bg-info">{{ $promotion->type_label }}</span>
                            </td>
                            <td>
                                @if($promotion->type == 'percentage')
                                    %{{ $promotion->discount_value }}
                                @elseif($promotion->type == 'fixed_amount')
                                    {{ number_format($promotion->discount_value, 2) }} ₺
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                {{ $promotion->used_count }}
                                @if($promotion->usage_limit)
                                    / {{ $promotion->usage_limit }}
                                @endif
                            </td>
                            <td>
                                @if($promotion->starts_at)
                                    {{ $promotion->starts_at->format('d.m.Y') }}
                                @else
                                    -
                                @endif
                                /
                                @if($promotion->expires_at)
                                    {{ $promotion->expires_at->format('d.m.Y') }}
                                @else
                                    ∞
                                @endif
                            </td>
                            <td>
                                @if($promotion->isValid())
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($promotion->expires_at && $promotion->expires_at->isPast())
                                    <span class="badge bg-danger">Süresi Doldu</span>
                                @else
                                    <span class="badge bg-secondary">Pasif</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('vendor.promotions.edit', $promotion->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('vendor.promotions.usages', $promotion->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-chart-bar"></i>
                                    </a>
                                    <form method="POST" action="{{ route('vendor.promotions.toggle', $promotion->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-warning">
                                            <i class="fas fa-toggle-{{ $promotion->is_active ? 'on' : 'off' }}"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('vendor.promotions.destroy', $promotion->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinizden emin misiniz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Henüz kampanya bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $promotions->links() }}
        </div>
    </div>
</div>
@endsection

