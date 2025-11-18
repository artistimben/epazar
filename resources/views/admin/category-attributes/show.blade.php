@extends('layouts.admin')

@section('title', 'Özellik Detayları')
@section('page-title', 'Kategori Özelliği Detayları')
@section('page-description', $attribute->label)

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-12">
            <a href="{{ route('admin.category-attributes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>Geri Dön
            </a>
            <a href="{{ route('admin.category-attributes.edit', $attribute->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-1"></i>Düzenle
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Özellik Bilgileri</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%">ID</th>
                                <td>{{ $attribute->id }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>
                                    @if($category)
                                        <strong>{{ $category->name }}</strong>
                                        <br><small class="text-muted">ID: {{ $category->id }}</small>
                                    @else
                                        <span class="text-muted">Kategori bulunamadı</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Özellik Adı</th>
                                <td><code>{{ $attribute->name }}</code></td>
                            </tr>
                            <tr>
                                <th>Etiket</th>
                                <td>{{ $attribute->label }}</td>
                            </tr>
                            <tr>
                                <th>Tip</th>
                                <td>
                                    @switch($attribute->type)
                                        @case('text')
                                            <span class="badge bg-secondary">Metin</span>
                                            @break
                                        @case('select')
                                            <span class="badge bg-primary">Seçim (Tek)</span>
                                            @break
                                        @case('multiselect')
                                            <span class="badge bg-info">Seçim (Çoklu)</span>
                                            @break
                                        @case('number')
                                            <span class="badge bg-success">Sayı</span>
                                            @break
                                        @case('boolean')
                                            <span class="badge bg-warning">Evet/Hayır</span>
                                            @break
                                        @case('date')
                                            <span class="badge bg-danger">Tarih</span>
                                            @break
                                    @endswitch
                                </td>
                            </tr>
                            <tr>
                                <th>Zorunlu</th>
                                <td>
                                    @if($attribute->is_required)
                                        <span class="badge bg-danger">Evet</span>
                                    @else
                                        <span class="badge bg-secondary">Hayır</span>
                                    @endif
                                </td>
                            </tr>
                            @if($attribute->options)
                            <tr>
                                <th>Seçenekler</th>
                                <td>
                                    @php
                                        $options = is_string($attribute->options) ? json_decode($attribute->options, true) : $attribute->options;
                                    @endphp
                                    @if($options)
                                        <ul class="mb-0">
                                            @foreach($options as $key => $value)
                                                <li>
                                                    @if(is_numeric($key))
                                                        {{ $value }}
                                                    @else
                                                        <code>{{ $key }}</code>: {{ $value }}
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <th>Oluşturma Tarihi</th>
                                <td>{{ \Carbon\Carbon::parse($attribute->created_at)->format('d.m.Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Güncellenme Tarihi</th>
                                <td>{{ \Carbon\Carbon::parse($attribute->updated_at)->format('d.m.Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Hızlı Bilgi</h6>
                </div>
                <div class="card-body">
                    <p><strong>Kategori ID:</strong><br>
                        {{ $attribute->category_id }}
                    </p>
                    <p><strong>API Adı:</strong><br>
                        <code>{{ $attribute->name }}</code>
                    </p>
                    <p class="mb-0"><strong>Durum:</strong><br>
                        @if($attribute->is_required)
                            <span class="badge bg-danger">Zorunlu</span>
                        @else
                            <span class="badge bg-success">Opsiyonel</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
