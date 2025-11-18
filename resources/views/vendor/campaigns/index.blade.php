@extends('vendor.layout')

@section('title', 'Kampanyalar')
@section('page-title', 'Kampanyalar')
@section('page-subtitle', 'Kampanyalarınızı yönetin')

@section('content')

<div class="card">
    <div class="card-body">
        @if($campaigns->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kampanya Adı</th>
                        <th>Tip</th>
                        <th class="text-end">İndirim</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($campaigns as $campaign)
                    <tr>
                        <td>{{ $campaign->name ?? '-' }}</td>
                        <td>{{ $campaign->type ?? '-' }}</td>
                        <td class="text-end">{{ $campaign->discount_value ?? 0 }}%</td>
                        <td>
                            <span class="badge bg-{{ $campaign->is_active ? 'success' : 'secondary' }}">
                                {{ $campaign->is_active ? 'Aktif' : 'Pasif' }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($campaign->created_at)->format('d.m.Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $campaigns->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-tags fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz kampanya bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection

