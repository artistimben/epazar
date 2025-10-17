@extends('vendor.layout')

@section('title', 'Bildirimler')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Bildirimler</h2>
        <div>
            @if($unreadCount > 0)
                <a href="{{ route('vendor.notifications.mark-all-read') }}" class="btn btn-outline-primary me-2">
                    <i class="fas fa-check-double"></i> Tümünü Okundu İşaretle
                </a>
            @endif
            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAllModal">
                <i class="fas fa-trash"></i> Tümünü Sil
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Okunmamış Bildirimler</h6>
                    <h3 class="mb-0">{{ $unreadCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6>Yüksek Öncelikli</h6>
                    <h3 class="mb-0">{{ $highPriorityCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Toplam Bildirim</h6>
                    <h3 class="mb-0">{{ $totalCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-3">
                    <label>Tür</label>
                    <select name="type" class="form-control">
                        <option value="">Tümü</option>
                        <option value="order" {{ request('type') == 'order' ? 'selected' : '' }}>Sipariş</option>
                        <option value="message" {{ request('type') == 'message' ? 'selected' : '' }}>Mesaj</option>
                        <option value="product" {{ request('type') == 'product' ? 'selected' : '' }}>Ürün</option>
                        <option value="payment" {{ request('type') == 'payment' ? 'selected' : '' }}>Ödeme</option>
                        <option value="return" {{ request('type') == 'return' ? 'selected' : '' }}>İade</option>
                        <option value="review" {{ request('type') == 'review' ? 'selected' : '' }}>Yorum</option>
                        <option value="stock" {{ request('type') == 'stock' ? 'selected' : '' }}>Stok</option>
                    </select>
                </div>
                <div class="col-md-3">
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

    <!-- Notifications List -->
    <div class="card">
        <div class="card-body">
            <div class="list-group">
                @forelse($notifications as $notification)
                <div class="list-group-item {{ !$notification->is_read ? 'list-group-item-warning' : '' }}">
                    <div class="d-flex w-100 justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-{{ $notification->color }} me-2">
                                    <i class="{{ $notification->icon }}"></i>
                                </span>
                                @if(!$notification->is_read)
                                    <span class="badge bg-warning me-2">Yeni</span>
                                @endif
                                @if($notification->priority == 'high' || $notification->priority == 'urgent')
                                    <span class="badge bg-danger me-2">
                                        <i class="fas fa-exclamation-triangle"></i> Önemli
                                    </span>
                                @endif
                                <h6 class="mb-0">{{ $notification->title }}</h6>
                            </div>
                            <p class="mb-1">{{ $notification->message }}</p>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            @if($notification->action_url)
                                <a href="{{ $notification->action_url }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-external-link-alt"></i> Git
                                </a>
                            @endif
                            @if(!$notification->is_read)
                                <form method="POST" action="{{ route('vendor.notifications.mark-read', $notification->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-check"></i> Okundu
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('vendor.notifications.mark-unread', $notification->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-envelope"></i> Okunmadı
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('vendor.notifications.delete', $notification->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i> Sil
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center p-4">
                    <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                    <p>Henüz bildirim bulunmuyor.</p>
                </div>
                @endforelse
            </div>
            
            <div class="mt-3">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Delete All Modal -->
<div class="modal fade" id="deleteAllModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('vendor.notifications.delete-all') }}">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Tüm Bildirimleri Sil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tüm bildirimlerinizi silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-danger">Tümünü Sil</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .list-group-item {
        transition: all 0.3s ease;
    }
    .list-group-item:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection

