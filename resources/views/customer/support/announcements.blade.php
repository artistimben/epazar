@extends('customer.layout')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-megaphone me-2"></i>Duyurular</h2>

    @forelse($announcements as $announcement)
    <div class="card mb-3 {{ in_array($announcement->id, $readIds) ? 'opacity-75' : '' }}">
        <div class="card-header bg-{{ $announcement->type == 'danger' ? 'danger' : ($announcement->type == 'warning' ? 'warning' : ($announcement->type == 'success' ? 'success' : 'info')) }} text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    @if($announcement->type == 'danger')
                        <i class="bi bi-exclamation-triangle me-2"></i>
                    @elseif($announcement->type == 'warning')
                        <i class="bi bi-exclamation-circle me-2"></i>
                    @elseif($announcement->type == 'success')
                        <i class="bi bi-check-circle me-2"></i>
                    @else
                        <i class="bi bi-info-circle me-2"></i>
                    @endif
                    {{ $announcement->title }}
                </h5>
                @if(!in_array($announcement->id, $readIds))
                    <span class="badge bg-light text-dark">Yeni</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="mb-3">
                {!! nl2br(e($announcement->content)) !!}
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="bi bi-clock me-1"></i>
                    {{ $announcement->published_at?->format('d.m.Y H:i') ?? $announcement->created_at->format('d.m.Y H:i') }}
                    @if($announcement->expires_at)
                        | Son Geçerlilik: {{ $announcement->expires_at->format('d.m.Y') }}
                    @endif
                </small>
                @if(!in_array($announcement->id, $readIds))
                    <button class="btn btn-sm btn-outline-primary mark-as-read" 
                            data-announcement-id="{{ $announcement->id }}">
                        <i class="bi bi-check me-1"></i>Okundu İşaretle
                    </button>
                @else
                    <span class="badge bg-success">
                        <i class="bi bi-check-circle me-1"></i>Okundu
                    </span>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Şu anda görüntülenecek duyuru bulunmamaktadır.
    </div>
    @endforelse
</div>

@push('scripts')
<script>
document.querySelectorAll('.mark-as-read').forEach(button => {
    button.addEventListener('click', function() {
        const announcementId = this.dataset.announcementId;
        
        fetch(`/musteri/duyurular/${announcementId}/okundu`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.closest('.card').classList.add('opacity-75');
                this.outerHTML = '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Okundu</span>';
            }
        });
    });
});
</script>
@endpush
@endsection
