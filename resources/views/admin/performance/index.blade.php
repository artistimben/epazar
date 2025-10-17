@extends('layouts.admin')

@section('title', 'Performans İzleme')
@section('page-title', 'Performans İzleme')
@section('page-subtitle', 'Sistem performansı ve kaynak kullanımı')

@section('content')
<!-- Performance Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Uptime</h6>
                        <h3 class="mb-0">{{ $performanceStats['uptime'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Ort. Yanıt Süresi</h6>
                        <h3 class="mb-0">{{ $performanceStats['avg_response_time'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-stopwatch display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">CPU Kullanımı</h6>
                        <h3 class="mb-0">{{ $performanceStats['cpu_usage'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cpu display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Bellek Kullanımı</h6>
                        <h3 class="mb-0">{{ $performanceStats['peak_memory_usage'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-memory display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- System Info -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Sistem Bilgileri</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Server Uptime</span>
                        <span class="badge bg-success">{{ $systemMetrics['server_uptime'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>PHP Versiyonu</span>
                        <span class="badge bg-info">{{ $systemMetrics['php_version'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Laravel Versiyonu</span>
                        <span class="badge bg-primary">{{ $systemMetrics['laravel_version'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>MySQL Versiyonu</span>
                        <span class="badge bg-warning">{{ $systemMetrics['mysql_version'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Redis Versiyonu</span>
                        <span class="badge bg-danger">{{ $systemMetrics['redis_version'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Nginx Versiyonu</span>
                        <span class="badge bg-secondary">{{ $systemMetrics['nginx_version'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Hızlı İşlemler</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="optimizeSystem()">
                        <i class="bi bi-lightning me-2"></i>Sistemi Optimize Et
                    </button>
                    <button class="btn btn-outline-secondary" onclick="clearAllCaches()">
                        <i class="bi bi-trash me-2"></i>Cache Temizle
                    </button>
                    <a href="{{ route('admin.performance.metrics') }}" class="btn btn-outline-info">
                        <i class="bi bi-graph-up me-2"></i>Detaylı Metrikler
                    </a>
                    <button class="btn btn-outline-warning" onclick="viewPerformanceAlerts()">
                        <i class="bi bi-exclamation-triangle me-2"></i>Performans Uyarıları
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Performance Charts -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Performans Grafikleri</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshCharts()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="toggleRealTime()">
                        <i class="bi bi-play-circle"></i> Canlı
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="performanceChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Slow Queries -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Yavaş Sorgular</h5>
            </div>
            <div class="card-body">
                @if($slowQueries->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sorgu</th>
                                    <th>Çalışma Süresi</th>
                                    <th>Sıklık</th>
                                    <th>Ort. Süre</th>
                                    <th>Son Çalıştırma</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($slowQueries as $query)
                                <tr>
                                    <td>
                                        <code class="small">{{ Str::limit($query['query'], 80) }}</code>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $query['execution_time'] >= 2 ? 'danger' : ($query['execution_time'] >= 1 ? 'warning' : 'success') }}">
                                            {{ $query['execution_time'] }}s
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $query['frequency'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $query['avg_time'] }}s</span>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $query['last_executed']->format('d.m.Y') }}
                                            <br><small class="text-muted">{{ $query['last_executed']->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-info" onclick="analyzeQuery('{{ $query['query'] }}')">
                                                <i class="bi bi-search"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning" onclick="optimizeQuery('{{ $query['query'] }}')">
                                                <i class="bi bi-lightning"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-speedometer2 display-1 text-success"></i>
                        <h6 class="mt-3">Yavaş sorgu bulunmuyor</h6>
                        <p class="text-muted small">Tüm sorgular optimal performansta çalışıyor.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Performance Chart
const ctx = document.getElementById('performanceChart').getContext('2d');
const performanceChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($performanceHistory->pluck('date')),
        datasets: [
            {
                label: 'Yanıt Süresi (ms)',
                data: @json($performanceHistory->pluck('response_time')),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                yAxisID: 'y'
            },
            {
                label: 'CPU Kullanımı (%)',
                data: @json($performanceHistory->pluck('cpu_usage')),
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                yAxisID: 'y1'
            },
            {
                label: 'Bellek Kullanımı (%)',
                data: @json($performanceHistory->pluck('memory_usage')),
                borderColor: 'rgb(255, 205, 86)',
                backgroundColor: 'rgba(255, 205, 86, 0.2)',
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        scales: {
            x: {
                display: true,
                title: {
                    display: true,
                    text: 'Tarih'
                }
            },
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Yanıt Süresi (ms)'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Kullanım (%)'
                },
                grid: {
                    drawOnChartArea: false,
                },
            }
        }
    }
});

function refreshCharts() {
    location.reload();
}

function toggleRealTime() {
    alert('Canlı performans izleme başlatılacak...');
}

function optimizeSystem() {
    if (confirm('Sistemi optimize etmek istediğinizden emin misiniz?')) {
        fetch('/admin/performance/optimize', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let message = 'Sistem optimizasyonu tamamlandı!\n\n';
                message += `Bellek kullanımı: ${data.results.memory_usage_before}MB → ${data.results.memory_usage_after}MB\n`;
                message += `Optimizasyon süresi: ${data.results.optimization_time}`;
                alert(message);
                location.reload();
            } else {
                alert('Hata: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu');
        });
    }
}

function clearAllCaches() {
    if (confirm('Tüm cache\'leri temizlemek istediğinizden emin misiniz?')) {
        fetch('/admin/performance/clear-cache', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Tüm cache\'ler başarıyla temizlendi!');
                location.reload();
            } else {
                alert('Hata: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu');
        });
    }
}

function viewPerformanceAlerts() {
    fetch('/admin/performance/alerts')
        .then(response => response.json())
        .then(data => {
            let message = 'Performans Uyarıları:\n\n';
            data.forEach(alert => {
                message += `${alert.type.toUpperCase()}: ${alert.message}\n`;
                message += `Detay: ${alert.details}\n`;
                message += `Tarih: ${alert.timestamp}\n\n`;
            });
            alert(message);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Uyarı verileri yüklenirken bir hata oluştu');
        });
}

function analyzeQuery(query) {
    alert('Sorgu analizi başlatılacak:\n\n' + query);
}

function optimizeQuery(query) {
    alert('Sorgu optimizasyonu başlatılacak:\n\n' + query);
}
</script>
@endsection

