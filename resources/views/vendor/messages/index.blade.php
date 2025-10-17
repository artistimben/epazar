@extends('vendor.layout')

@section('title', 'Müşteri Mesajları')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Müşteri Mesajları</h2>
        <div>
            @if($unreadCount > 0)
                <a href="{{ route('vendor.messages.mark-all-read') }}" class="btn btn-outline-primary me-2">
                    <i class="fas fa-check-double"></i> Tümünü Okundu İşaretle
                </a>
            @endif
            <a href="{{ route('vendor.messages.compose') }}" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> Yeni Mesaj
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Okunmamış Mesajlar</h6>
                    <h3 class="mb-0">{{ $unreadCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Toplam Mesaj</h6>
                    <h3 class="mb-0">{{ $totalCount }}</h3>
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
                        <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Okunmamış</option>
                        <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Okunmuş</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Messages List -->
    <div class="card">
        <div class="card-body">
            <div class="list-group">
                @forelse($messages as $message)
                <a href="{{ route('vendor.messages.show', $message->id) }}" 
                   class="list-group-item list-group-item-action {{ $message->sender_type == 'customer' && !$message->is_read ? 'list-group-item-warning' : '' }}">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center">
                                @if($message->sender_type == 'customer' && !$message->is_read)
                                    <span class="badge bg-warning me-2">Yeni</span>
                                @endif
                                <h6 class="mb-1">{{ $message->subject }}</h6>
                            </div>
                            <p class="mb-1 text-muted">
                                <small>
                                    <i class="fas fa-user"></i> {{ $message->customer->name }}
                                    @if($message->order_id)
                                        | <i class="fas fa-shopping-cart"></i> Sipariş #{{ $message->order_id }}
                                    @endif
                                    | <i class="fas fa-comments"></i> {{ $message->replies->count() }} yanıt
                                </small>
                            </p>
                            <p class="mb-0 text-muted"><small>{{ Str::limit($message->message, 100) }}</small></p>
                        </div>
                        <div>
                            <small class="text-muted">{{ $message->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                </a>
                @empty
                <div class="text-center p-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p>Henüz mesaj bulunmuyor.</p>
                </div>
                @endforelse
            </div>
            
            <div class="mt-3">
                {{ $messages->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

