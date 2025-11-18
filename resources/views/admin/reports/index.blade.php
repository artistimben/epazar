@extends('admin.layout')

@section('title', 'Satış Raporları')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3"><i class="bi bi-graph-up"></i> Satış Raporları</h1>
        </div>
        <div class="col-md-4">
            <form method="GET" class="row g-2">
                <div class="col-6">
                    <input type="date" class="form-control form-control-sm" name="date_from" value="{{ $dateFrom }}">
                </div>
                <div class="col-6">
                    <input type="date" class="form-control form-control-sm" name="date_to" value="{{ $dateTo }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Ana Metr İstatistikler -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h6 class="text-muted">Toplam Satış</h6>
                    <h2 class="text-primary">{{ number_format($totalSales, 2) }} ₺</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h6 class="text-muted">Sipariş Sayısı</h6>
                    <h2 class="text-success">{{ number_format($totalOrders) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-info">
                <div class="card-body">
                    <h6 class="text-muted">Ortalama Sepet</h6>
                    <h2 class="text-info">{{ number_format($averageOrderValue, 2) }} ₺</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-danger">
                <div class="card-body">
                    <h6 class="text-muted">İade Tutarı</h6>
                    <h2 class="text-danger">{{ number_format($totalRefunds, 2) }} ₺</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Günlük Satış Grafiği -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Günlük Satış Grafiği</h5>
                </div>
                <div class="card-body">
                    <canvas id="dailySalesChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- En Çok Satan Ürünler ve Satıcılar -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">En Çok Satan Ürünler (Top 10)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th class="text-end">Adet</th>
                                    <th class="text-end">Gelir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topProducts as $product)
                                <tr>
                                    <td>{{ \Str::limit($product->product_name, 40) }}</td>
                                    <td class="text-end">{{ number_format($product->total_quantity) }}</td>
                                    <td class="text-end">{{ number_format($product->total_revenue, 2) }} ₺</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">En Çok Satan Satıcılar (Top 10)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Satıcı ID</th>
                                    <th class="text-end">Sipariş</th>
                                    <th class="text-end">Gelir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topVendors as $vendor)
                                <tr>
                                    <td>{{ \Str::limit($vendor->vendor_id, 10) }}</td>
                                    <td class="text-end">{{ number_format($vendor->order_count) }}</td>
                                    <td class="text-end">{{ number_format($vendor->total_revenue, 2) }} ₺</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ödeme Yöntemleri ve Sipariş Durumları -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Ödeme Yöntemleri</h5>
                </div>
                <div class="card-body">
                    <canvas id="paymentMethodsChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sipariş Durumları</h5>
                </div>
                <div class="card-body">
                    <canvas id="orderStatusesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Günlük Satış Grafiği
const dailySalesData = @json($dailySales);
const dailySalesCtx = document.getElementById('dailySalesChart').getContext('2d');
new Chart(dailySalesCtx, {
    type: 'line',
    data: {
        labels: dailySalesData.map(d => d.date),
        datasets: [{
            label: 'Satış (₺)',
            data: dailySalesData.map(d => d.total),
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        }
    }
});

// Ödeme Yöntemleri Grafiği
const paymentMethodsData = @json($paymentMethods);
const paymentMethodsCtx = document.getElementById('paymentMethodsChart').getContext('2d');
new Chart(paymentMethodsCtx, {
    type: 'pie',
    data: {
        labels: paymentMethodsData.map(p => p.payment_method),
        datasets: [{
            data: paymentMethodsData.map(p => p.count),
            backgroundColor: [
                'rgb(255, 99, 132)',
                'rgb(54, 162, 235)',
                'rgb(255, 205, 86)',
                'rgb(75, 192, 192)'
            ]
        }]
    }
});

// Sipariş Durumları Grafiği
const orderStatusesData = @json($orderStatuses);
const orderStatusesCtx = document.getElementById('orderStatusesChart').getContext('2d');
new Chart(orderStatusesCtx, {
    type: 'doughnut',
    data: {
        labels: orderStatusesData.map(s => s.status),
        datasets: [{
            data: orderStatusesData.map(s => s.count),
            backgroundColor: [
                'rgb(255, 205, 86)',
                'rgb(54, 162, 235)',
                'rgb(255, 99, 132)',
                'rgb(75, 192, 192)',
                'rgb(153, 102, 255)',
                'rgb(255, 159, 64)'
            ]
        }]
    }
});
</script>
@endsection

