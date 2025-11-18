@extends('layouts.admin')

@section('title', 'Rol Değişiklik Geçmişi')
@section('page-title', 'Aktivite Geçmişi')
@section('page-description', 'Rol değişikliklerinin geçmişini görüntüleyin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>Rol Yönetimine Dön
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Rol Değişiklik Geçmişi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>Kullanıcı</th>
                            <th>İşlem</th>
                            <th>Eski Rol</th>
                            <th>Yeni Rol</th>
                            <th>İşlemi Yapan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($activity->created_at)->format('d.m.Y H:i') }}</td>
                            <td>
                                <div>{{ $activity->user_name }}</div>
                                <small class="text-muted">{{ $activity->user_email }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info">Rol Değişikliği</span>
                            </td>
                            <td>
                                @if(isset($activity->metadata['old_role']))
                                    <span class="badge bg-secondary">{{ $activity->metadata['old_role'] }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(isset($activity->metadata['new_role']))
                                    <span class="badge bg-success">{{ $activity->metadata['new_role'] }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $activity->performed_by ?? 'Sistem' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-clock-history text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Henüz aktivite kaydı bulunmuyor</p>
                                <small class="text-muted">Rol değişiklikleri burada görüntülenecektir</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($activities->count() > 0)
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $activities->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

