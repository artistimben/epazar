@extends('vendor.layout')

@section('title', 'İndirim Kodları')
@section('page-title', 'İndirim Kodları')
@section('page-subtitle', 'İndirim kodlarınızı yönetin')

@section('content')

<div class="card">
    <div class="card-body">
        @if($codes->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kod</th>
                        <th class="text-end">İndirim</th>
                        <th>Kullanım</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($codes as $code)
                    <tr>
                        <td><strong>{{ $code->code ?? '-' }}</strong></td>
                        <td class="text-end">{{ $code->discount_value ?? 0 }}%</td>
                        <td>{{ $code->usage_count ?? 0 }} / {{ $code->max_usage ?? '∞' }}</td>
                        <td>
                            <span class="badge bg-{{ $code->is_active ? 'success' : 'secondary' }}">
                                {{ $code->is_active ? 'Aktif' : 'Pasif' }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($code->created_at)->format('d.m.Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $codes->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-percent fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz indirim kodu bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection

