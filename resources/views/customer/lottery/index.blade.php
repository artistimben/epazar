@extends('customer.layout')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-gift me-2"></i>Çekiliş Kampanyaları</h2>

    <!-- Active Campaigns -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Aktif Çekilişler</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($activeCampaigns as $campaign)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-primary">
                        <div class="card-header bg-gradient-primary text-white">
                            <h5 class="mb-0">{{ $campaign->title }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <i class="bi bi-trophy-fill text-warning fs-1"></i>
                                    <div class="text-end">
                                        <h4 class="mb-0">{{ $campaign->prize }}</h4>
                                        <small class="text-muted">Ödül</small>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="card-text">{{ $campaign->description }}</p>
                            
                            <div class="mb-3">
                                <div class="progress" style="height: 25px;">
                                    @php
                                        $progress = $campaign->total_tickets > 0 ? 
                                            ($campaign->tickets_used / $campaign->total_tickets) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar bg-success" style="width: {{ $progress }}%">
                                        {{ number_format($progress, 1) }}%
                                    </div>
                                </div>
                                <small class="text-muted">
                                    {{ $campaign->tickets_used }} / {{ $campaign->total_tickets }} Bilet Kullanıldı
                                </small>
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-calendar-event me-2"></i>
                                <strong>Bitiş:</strong> {{ $campaign->ends_at->format('d.m.Y H:i') }}
                            </div>
                            <div class="mb-3">
                                <i class="bi bi-clock me-2"></i>
                                <strong>Kalan Süre:</strong> 
                                <span class="text-danger">{{ $campaign->ends_at->diffForHumans() }}</span>
                            </div>

                            @if($campaign->min_purchase > 0)
                                <div class="alert alert-info mb-0">
                                    <small>
                                        <i class="bi bi-info-circle me-2"></i>
                                        Min. {{ number_format($campaign->min_purchase, 2) }} ₺ alışverişle otomatik katılım
                                    </small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <p class="text-muted text-center">Şu anda aktif çekiliş bulunmamaktadır.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- My Entries -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Katıldığım Çekilişler</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Çekiliş</th>
                            <th>Bilet No</th>
                            <th>Bilet Sayısı</th>
                            <th>Katılım Tarihi</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myEntries as $entry)
                        <tr>
                            <td>
                                <strong>{{ $entry->campaign->title }}</strong><br>
                                <small class="text-muted">{{ $entry->campaign->prize }}</small>
                            </td>
                            <td><code>{{ $entry->ticket_number }}</code></td>
                            <td>
                                <span class="badge bg-primary">{{ $entry->tickets_count }} Bilet</span>
                            </td>
                            <td>{{ $entry->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                @if($entry->is_winner)
                                    <span class="badge bg-success">
                                        <i class="bi bi-trophy-fill me-1"></i>Kazandınız!
                                    </span>
                                @elseif($entry->campaign->status == 'completed')
                                    <span class="badge bg-secondary">Tamamlandı</span>
                                @else
                                    <span class="badge bg-info">Beklemede</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Henüz çekilişe katılmadınız.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Completed Campaigns -->
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Tamamlanan Çekilişler</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Çekiliş</th>
                            <th>Ödül</th>
                            <th>Çekiliş Tarihi</th>
                            <th>Kazananlar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($completedCampaigns as $campaign)
                        <tr>
                            <td><strong>{{ $campaign->title }}</strong></td>
                            <td>{{ $campaign->prize }}</td>
                            <td>{{ $campaign->draw_date?->format('d.m.Y') }}</td>
                            <td>
                                @if($campaign->winners)
                                    <button class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#winnersModal{{ $campaign->id }}">
                                        <i class="bi bi-eye me-1"></i>Kazananları Gör
                                    </button>
                                @else
                                    <span class="text-muted">Henüz açıklanmadı</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Henüz tamamlanan çekiliş bulunmamaktadır.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Winners Modals -->
@foreach($completedCampaigns as $campaign)
    @if($campaign->winners)
    <div class="modal fade" id="winnersModal{{ $campaign->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $campaign->title }} - Kazananlar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <ul class="list-group">
                        @foreach($campaign->winners as $winner)
                        <li class="list-group-item">
                            <i class="bi bi-trophy-fill text-warning me-2"></i>
                            {{ $winner['name'] ?? 'Kullanıcı' }} - 
                            <code>{{ $winner['ticket_number'] }}</code>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach
@endsection
