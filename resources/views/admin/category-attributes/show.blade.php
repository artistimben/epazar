@extends('layouts.admin')

@section('title', 'Kategori Özelliği Detayı')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="bi bi-eye me-2"></i>Kategori Özelliği Detayı
                    </h3>
                    <div>
                        <a href="{{ route('admin.category-attributes.edit', $categoryAttribute) }}" 
                           class="btn btn-primary me-2">
                            <i class="bi bi-pencil me-2"></i>Düzenle
                        </a>
                        <a href="{{ route('admin.category-attributes.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Geri Dön
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">ID:</th>
                                    <td>{{ $categoryAttribute->id }}</td>
                                </tr>
                                <tr>
                                    <th>Kategori:</th>
                                    <td>
                                        <span class="badge bg-info">{{ $categoryAttribute->category->name }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Özellik Adı:</th>
                                    <td>
                                        <strong>{{ $categoryAttribute->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $categoryAttribute->slug }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tip:</th>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ \App\Models\CategoryAttribute::getTypeOptions()[$categoryAttribute->type] ?? $categoryAttribute->type }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Birim:</th>
                                    <td>{{ $categoryAttribute->unit ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">Zorunlu:</th>
                                    <td>
                                        @if($categoryAttribute->is_required)
                                            <span class="badge bg-danger">Evet</span>
                                        @else
                                            <span class="badge bg-light text-dark">Hayır</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Varyant:</th>
                                    <td>
                                        @if($categoryAttribute->is_variant)
                                            <span class="badge bg-warning">Evet</span>
                                        @else
                                            <span class="badge bg-light text-dark">Hayır</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Filtreleme:</th>
                                    <td>
                                        @if($categoryAttribute->is_filterable)
                                            <span class="badge bg-success">Evet</span>
                                        @else
                                            <span class="badge bg-light text-dark">Hayır</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Arama:</th>
                                    <td>
                                        @if($categoryAttribute->is_searchable)
                                            <span class="badge bg-success">Evet</span>
                                        @else
                                            <span class="badge bg-light text-dark">Hayır</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Sıralama:</th>
                                    <td>{{ $categoryAttribute->sort_order }}</td>
                                </tr>
                                <tr>
                                    <th>Durum:</th>
                                    <td>
                                        @if($categoryAttribute->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Pasif</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($categoryAttribute->options && count($categoryAttribute->options) > 0)
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Seçenekler</h5>
                                <div class="row">
                                    @foreach($categoryAttribute->options as $option)
                                        <div class="col-md-3 mb-2">
                                            <span class="badge bg-primary me-2">{{ $option }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Kullanılan Ürünler</h5>
                            @if($categoryAttribute->productAttributeValues->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Ürün ID</th>
                                                <th>Ürün Adı</th>
                                                <th>Değer</th>
                                                <th>Varyant</th>
                                                <th>Oluşturulma</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($categoryAttribute->productAttributeValues->take(10) as $value)
                                                <tr>
                                                    <td>{{ $value->product_id }}</td>
                                                    <td>{{ $value->product->name ?? 'Bilinmeyen Ürün' }}</td>
                                                    <td>{{ $value->value }}</td>
                                                    <td>
                                                        @if($value->is_variant)
                                                            <span class="badge bg-warning">Evet</span>
                                                        @else
                                                            <span class="badge bg-light text-dark">Hayır</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $value->created_at->format('d.m.Y H:i') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    
                                    @if($categoryAttribute->productAttributeValues->count() > 10)
                                        <div class="text-center mt-3">
                                            <small class="text-muted">
                                                Ve {{ $categoryAttribute->productAttributeValues->count() - 10 }} ürün daha...
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Bu özellik henüz hiçbir üründe kullanılmamış.
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar me-1"></i>
                                        Oluşturulma: {{ $categoryAttribute->created_at->format('d.m.Y H:i') }}
                                    </small>
                                </div>
                                <div>
                                    <small class="text-muted">
                                        <i class="bi bi-arrow-clockwise me-1"></i>
                                        Güncellenme: {{ $categoryAttribute->updated_at->format('d.m.Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

