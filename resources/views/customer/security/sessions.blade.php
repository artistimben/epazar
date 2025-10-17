@extends('customer.layout')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-display me-2"></i>Oturum Yönetimi</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Hesabınıza bağlı tüm aktif oturumları buradan görebilir ve yönetebilirsiniz.
    </div>

    <div class="card">
        <div class="card-body">
            @forelse($sessions as $session)
            <div class="border rounded p-3 mb-3 {{ $session->is_current ? 'bg-light' : '' }}">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-2">
                            @if($session->device_type == 'mobile')
                                <i class="bi bi-phone fs-3 me-3 text-primary"></i>
                            @elseif($session->device_type == 'tablet')
                                <i class="bi bi-tablet fs-3 me-3 text-primary"></i>
                            @else
                                <i class="bi bi-display fs-3 me-3 text-primary"></i>
                            @endif
                            <div>
                                <h5 class="mb-0">
                                    {{ $session->browser ?? 'Bilinmeyen Tarayıcı' }}
                                    @if($session->is_current)
                                        <span class="badge bg-success ms-2">Mevcut Oturum</span>
                                    @endif
                                </h5>
                                <small class="text-muted">
                                    {{ $session->platform ?? 'Bilinmeyen Platform' }}
                                </small>
                            </div>
                        </div>
                        <div class="ms-5 ps-2">
                            <p class="mb-1">
                                <i class="bi bi-geo-alt me-2"></i>
                                <strong>IP:</strong> {{ $session->ip_address }}
                                @if($session->location)
                                    | {{ $session->location }}
                                @endif
                            </p>
                            <p class="mb-0">
                                <i class="bi bi-clock me-2"></i>
                                <strong>Son Aktivite:</strong> {{ $session->last_activity->diffForHumans() }}
                                @if($session->isActive())
                                    <span class="badge bg-success ms-2">Aktif</span>
                                @else
                                    <span class="badge bg-secondary ms-2">Pasif</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        @if(!$session->is_current)
                            <form action="{{ route('customer.sessions.terminate', $session->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Bu oturumu sonlandırmak istediğinizden emin misiniz?')">
                                    <i class="bi bi-x-circle me-2"></i>Oturumu Sonlandır
                                </button>
                            </form>
                        @else
                            <span class="text-muted">Mevcut oturum sonlandırılamaz</span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center text-muted">Aktif oturum bulunmamaktadır.</p>
            @endforelse
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Güvenlik Uyarısı</h5>
        </div>
        <div class="card-body">
            <p class="mb-0">
                Eğer yukarıdaki listede tanımadığınız bir oturum görüyorsanız, 
                derhal şifrenizi değiştirin ve tüm diğer oturumları sonlandırın.
            </p>
        </div>
    </div>
</div>
@endsection
