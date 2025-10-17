@extends('customer.layout')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-list-check me-2"></i>Hesap Aktiviteleri</h2>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Aktivite Tipi</label>
                    <select name="action" class="form-select">
                        <option value="">Tümü</option>
                        <option value="login" {{ request('action') == 'login' ? 'selected' : '' }}>Giriş</option>
                        <option value="logout" {{ request('action') == 'logout' ? 'selected' : '' }}>Çıkış</option>
                        <option value="password_changed" {{ request('action') == 'password_changed' ? 'selected' : '' }}>Şifre Değişikliği</option>
                        <option value="profile_updated" {{ request('action') == 'profile_updated' ? 'selected' : '' }}>Profil Güncelleme</option>
                        <option value="order_placed" {{ request('action') == 'order_placed' ? 'selected' : '' }}>Sipariş</option>
                        <option value="credit_card_added" {{ request('action') == 'credit_card_added' ? 'selected' : '' }}>Kart Ekleme</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Başlangıç Tarihi</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block w-100">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Activity Log -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tarih & Saat</th>
                            <th>Aktivite</th>
                            <th>Açıklama</th>
                            <th>IP Adresi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                        <tr>
                            <td>{{ $activity->created_at->format('d.m.Y H:i:s') }}</td>
                            <td>
                                @php
                                    $icon = match($activity->action) {
                                        'login' => 'bi-box-arrow-in-right text-success',
                                        'logout' => 'bi-box-arrow-right text-danger',
                                        'password_changed' => 'bi-shield-lock text-warning',
                                        'profile_updated' => 'bi-person-check text-info',
                                        'order_placed' => 'bi-cart-check text-primary',
                                        'credit_card_added' => 'bi-credit-card text-success',
                                        default => 'bi-circle text-secondary'
                                    };
                                    $text = match($activity->action) {
                                        'login' => 'Giriş',
                                        'logout' => 'Çıkış',
                                        'password_changed' => 'Şifre Değiştirildi',
                                        'profile_updated' => 'Profil Güncellendi',
                                        'order_placed' => 'Sipariş Verildi',
                                        'credit_card_added' => 'Kart Eklendi',
                                        default => $activity->action
                                    };
                                @endphp
                                <i class="bi {{ $icon }} me-2"></i>{{ $text }}
                            </td>
                            <td>{{ $activity->description ?? '-' }}</td>
                            <td><code>{{ $activity->ip_address }}</code></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Aktivite kaydı bulunmamaktadır.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $activities->links() }}
            </div>
        </div>
    </div>

    <div class="alert alert-info mt-4">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Not:</strong> Hesap aktiviteleriniz güvenlik amacıyla kayıt altında tutulmaktadır.
        Şüpheli bir aktivite fark ederseniz lütfen derhal destek ekibimizle iletişime geçin.
    </div>
</div>
@endsection
