@extends('layouts.app')

@section('title', 'API Dokümantasyonu')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-code me-2"></i>
                        API Dokümantasyonu
                    </h1>
                    <p class="mb-0 mt-2">API uç noktalarını kullanmak için eksiksiz rehber</p>
                </div>
                <div class="card-body">
                    <!-- API Overview -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title">API Sürümü</h5>
                                    <h3 class="text-primary">1.0.0</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Durum</h5>
                                    <span class="badge bg-success fs-6">Çalışıyor</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Çalışma Süresi</h5>
                                    <h3 class="text-success">99.9%</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Yanıt Süresi</h5>
                                    <h3 class="text-info">150ms</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Tabs -->
                    <ul class="nav nav-tabs" id="apiTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="endpoints-tab" data-bs-toggle="tab" data-bs-target="#endpoints" type="button" role="tab">
                                <i class="fas fa-list me-1"></i>Uç Noktalar
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="authentication-tab" data-bs-toggle="tab" data-bs-target="#authentication" type="button" role="tab">
                                <i class="fas fa-key me-1"></i>Kimlik Doğrulama
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="rate-limiting-tab" data-bs-toggle="tab" data-bs-target="#rate-limiting" type="button" role="tab">
                                <i class="fas fa-clock me-1"></i>İstek Limiti
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="sdk-examples-tab" data-bs-toggle="tab" data-bs-target="#sdk-examples" type="button" role="tab">
                                <i class="fas fa-code me-1"></i>SDK Örnekleri
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content mt-4" id="apiTabsContent">
                        <!-- Endpoints Tab -->
                        <div class="tab-pane fade show active" id="endpoints" role="tabpanel">
                            @foreach($endpoints as $category => $data)
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h4 class="mb-0">
                                        <i class="fas fa-{{ $category === 'authentication' ? 'key' : ($category === 'products' ? 'box' : ($category === 'orders' ? 'shopping-cart' : ($category === 'payments' ? 'credit-card' : 'bell'))) }} me-2"></i>
                                        {{ $data['title'] }}
                                    </h4>
                                    <p class="text-muted mb-0">{{ $data['description'] }}</p>
                                </div>
                                <div class="card-body">
                                    @foreach($data['endpoints'] as $endpoint)
                                    <div class="border rounded p-3 mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-{{ $endpoint['method'] === 'GET' ? 'success' : ($endpoint['method'] === 'POST' ? 'primary' : ($endpoint['method'] === 'PUT' ? 'warning' : 'danger')) }} me-2">
                                                {{ $endpoint['method'] }}
                                            </span>
                                            <code class="text-primary">{{ $endpoint['url'] }}</code>
                                        </div>
                                        <p class="mb-2">{{ $endpoint['description'] }}</p>
                                        
                                        @if(isset($endpoint['parameters']) && count($endpoint['parameters']) > 0)
                                        <div class="mb-3">
                                            <h6>Parametreler:</h6>
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Parametre</th>
                                                            <th>Tip</th>
                                                            <th>Gereklilik</th>
                                                            <th>Açıklama</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($endpoint['parameters'] as $param => $details)
                                                        <tr>
                                                            <td><code>{{ $param }}</code></td>
                                                            <td>{{ $details['type'] }}</td>
                                                            <td>
                                                                @if($details['required'])
                                                                    <span class="badge bg-danger">Zorunlu</span>
                                                                @else
                                                                    <span class="badge bg-secondary">Opsiyonel</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ $details['description'] }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        @endif

                                        @if(isset($endpoint['headers']))
                                        <div class="mb-3">
                                            <h6>Başlıklar:</h6>
                                            @foreach($endpoint['headers'] as $header => $value)
                                            <div class="mb-1">
                                                <code>{{ $header }}: {{ $value }}</code>
                                            </div>
                                            @endforeach
                                        </div>
                                        @endif

                                        @if(isset($endpoint['response']))
                                        <div class="mb-3">
                                            <h6>Yanıt Örneği:</h6>
                                            <pre class="bg-light p-3 rounded"><code>{{ json_encode($endpoint['response'], JSON_PRETTY_PRINT) }}</code></pre>
                                        </div>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Authentication Tab -->
                        <div class="tab-pane fade" id="authentication" role="tabpanel">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="mb-0">
                                        <i class="fas fa-key me-2"></i>
                                        {{ $authentication['title'] }}
                                    </h4>
                                    <p class="text-muted mb-0">{{ $authentication['description'] }}</p>
                                </div>
                                <div class="card-body">
                                    @foreach($authentication['methods'] as $method)
                                    <div class="border rounded p-3 mb-3">
                                        <h5>{{ $method['name'] }}</h5>
                                        <p>{{ $method['description'] }}</p>
                                        <p><strong>Usage:</strong> {{ $method['usage'] }}</p>
                                        <div class="bg-light p-2 rounded">
                                            <code>{{ $method['example'] }}</code>
                                        </div>
                                    </div>
                                    @endforeach
                                    
                                    <div class="row mt-4">
                                        <div class="col-md-6">
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <h6>Token Ömrü</h6>
                                                    <p class="mb-0">{{ $authentication['token_lifetime'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <h6>Yenileme Token'ı</h6>
                                                    <p class="mb-0">{{ $authentication['refresh_token'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Rate Limiting Tab -->
                        <div class="tab-pane fade" id="rate-limiting" role="tabpanel">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="mb-0">
                                        <i class="fas fa-clock me-2"></i>
                                        {{ $rateLimiting['title'] }}
                                    </h4>
                                    <p class="text-muted mb-0">{{ $rateLimiting['description'] }}</p>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Uç Nokta</th>
                                                    <th>Limit</th>
                                                    <th>Açıklama</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($rateLimiting['limits'] as $limit)
                                                <tr>
                                                    <td>{{ $limit['endpoint'] }}</td>
                                                    <td><span class="badge bg-info">{{ $limit['limit'] }}</span></td>
                                                    <td>{{ $limit['description'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <h5 class="mt-4">Yanıt Başlıkları</h5>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Başlık</th>
                                                    <th>Açıklama</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($rateLimiting['headers'] as $header => $description)
                                                <tr>
                                                    <td><code>{{ $header }}</code></td>
                                                    <td>{{ $description }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SDK Examples Tab -->
                        <div class="tab-pane fade" id="sdk-examples" role="tabpanel">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="mb-0">
                                        <i class="fas fa-code me-2"></i>
                                        {{ $sdkExamples['title'] }}
                                    </h4>
                                    <p class="text-muted mb-0">{{ $sdkExamples['description'] }}</p>
                                </div>
                                <div class="card-body">
                                    @foreach($sdkExamples['languages'] as $language)
                                    <div class="border rounded p-3 mb-4">
                                        <h5>{{ $language['name'] }}</h5>
                                        <p class="text-muted">{{ $language['description'] }}</p>
                                        
                                        @foreach($language['examples'] as $example)
                                        <div class="mb-3">
                                            <h6>{{ $example['title'] }}</h6>
                                            <pre class="bg-dark text-light p-3 rounded"><code>{{ $example['code'] }}</code></pre>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.nav-tabs .nav-link {
    border: none;
    border-bottom: 2px solid transparent;
}

.nav-tabs .nav-link.active {
    border-bottom-color: #007bff;
    background: none;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.badge {
    font-size: 0.75em;
}

pre {
    font-size: 0.875rem;
}

code {
    font-size: 0.875rem;
}
</style>
@endpush
