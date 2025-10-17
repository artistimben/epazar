@extends('customer.layout')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-graph-up me-2"></i>Alışveriş İstatistiklerim</h2>

    <!-- Summary Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Toplam Sipariş</h6>
                    <h2 class="mb-0">{{ $stats['total_orders'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Toplam Harcama</h6>
                    <h2 class="mb-0">{{ number_format($stats['total_spent'], 2) }} ₺</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Ortalama Sipariş</h6>
                    <h2 class="mb-0">{{ number_format($stats['average_order'], 2) }} ₺</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Toplam Tasarruf</h6>
                    <h2 class="mb-0">{{ number_format($stats['total_savings'], 2) }} ₺</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Monthly Spending Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Aylık Harcama Grafiği</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlySpendingChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Order Status Chart -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sipariş Durumu</h5>
                </div>
                <div class="card-body">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Favori Kategori</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-star-fill text-warning fs-1 me-3"></i>
                        <div>
                            <h4 class="mb-0">{{ $stats['favorite_category'] }}</h4>
                            <p class="text-muted mb-0">En çok alışveriş yaptığınız kategori</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Üyelik Süresi</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar-check text-success fs-1 me-3"></i>
                        <div>
                            <h4 class="mb-0">{{ Auth::user()->created_at->diffForHumans() }}</h4>
                            <p class="text-muted mb-0">{{ Auth::user()->created_at->format('d.m.Y') }} tarihinde üye oldunuz</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Monthly Spending Chart
const monthlyData = {!! json_encode($stats['monthly_spending']) !!};
const monthlyCtx = document.getElementById('monthlySpendingChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: monthlyData.map(d => d.month),
        datasets: [{
            label: 'Harcama (₺)',
            data: monthlyData.map(d => d.amount),
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toFixed(2) + ' ₺';
                    }
                }
            }
        }
    }
});

// Order Status Chart
const statusData = {!! json_encode($stats['order_status_breakdown']) !!};
const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Bekleyen', 'İşleniyor', 'Kargoda', 'Teslim Edildi', 'İptal'],
        datasets: [{
            data: [
                statusData.pending,
                statusData.processing,
                statusData.shipped,
                statusData.delivered,
                statusData.cancelled
            ],
            backgroundColor: [
                'rgba(255, 206, 86, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(153, 102, 255, 0.8)',
                'rgba(75, 192, 192, 0.8)',
                'rgba(255, 99, 132, 0.8)'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endpush
@endsection
