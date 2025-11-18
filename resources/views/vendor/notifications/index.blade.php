@extends('vendor.layout')

@section('title', 'Bildirimler')
@section('page-title', 'Bildirimler')
@section('page-subtitle', 'Tüm bildirimlerinizi görüntüleyin')

@section('content')

<div class="card">
    <div class="card-body">
        @if($notifications->count() > 0)
        <div class="list-group">
            @foreach($notifications as $notification)
            <div class="list-group-item">
                <div class="d-flex justify-content-between">
                    <div>
                        @php
                            $data = is_string($notification->data) ? json_decode($notification->data, true) : $notification->data;
                            $title = $data['title'] ?? 'Bildirim';
                            $message = $data['message'] ?? '';
                        @endphp
                        <h6 class="mb-1">{{ $title }}</h6>
                        <p class="mb-1">{{ $message }}</p>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($notification->created_at)->format('d.m.Y H:i') }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @if($notifications->hasPages())
        <div class="mt-3">
            {{ $notifications->links() }}
        </div>
        @endif
        @else
        <div class="text-center py-5">
            <i class="bi bi-bell fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz bildirim bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection
