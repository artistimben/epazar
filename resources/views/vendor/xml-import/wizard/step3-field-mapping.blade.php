@extends('vendor.layout')

@section('page-title', 'Adım 3: Alan Eşleştir')
@section('page-subtitle', 'XML alanlarını sistem alanlarıyla eşleştirin')

@section('content')
<div class="container-fluid">
    <!-- Wizard Progress -->
    <div class="wizard-progress mb-4">
        <div class="step completed">✓ 1. XML Yükle</div>
        <div class="step completed">✓ 2. Alan Tanımlama</div>
        <div class="step completed">✓ 3. Kategori Eşleştir</div>
        <div class="step active">4. Ayarlar</div>
        <div class="step">5. İçe Aktar</div>
        <div class="step">6. Sonuç</div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="m-0">Alan Eşleştirmeleri</h5>
        </div>
        <div class="card-body">
            <form id="fieldMappingForm">
                @csrf
                
                @if(!empty($sampleProducts))
                    @php
                        $firstProduct = $sampleProducts[0];
                        $xmlFields = array_keys($firstProduct);
                    @endphp

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>XML Alanı</th>
                                <th>Sistem Alanı</th>
                                <th>Önizleme</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($xmlFields as $xmlField)
                            <tr>
                                <td><strong>{{ $xmlField }}</strong></td>
                                <td>
                                    <select class="form-select" name="mappings[{{ $xmlField }}]">
                                        <option value="">-- Seç --</option>
                                        @foreach($systemFields as $field => $label)
                                        <option value="{{ $field }}" {{ $xmlField == $field ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><small class="text-muted">{{ substr($firstProduct[$xmlField] ?? '', 0, 50) }}...</small></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-warning">Önizleme verisi bulunamadı</div>
                @endif

                <button type="submit" class="btn btn-success btn-lg float-end mt-3">
                    Kaydet ve Devam Et <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.wizard-progress {
    display: flex;
    justify-content-between;
    padding: 20px 0;
}
.wizard-progress .step {
    flex: 1;
    text-align: center;
    padding: 10px;
    background: #f0f0f0;
    margin: 0 5px;
    border-radius: 8px;
    font-weight: 500;
}
.wizard-progress .step.active {
    background: var(--brand-primary);
    color: white;
}
.wizard-progress .step.completed {
    background: #28a745;
    color: white;
}
</style>

@endsection

@section('scripts')
<script>
document.getElementById('fieldMappingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const mappings = {};
    formData.forEach((value, key) => {
        if (key.startsWith('mappings[')) {
            const field = key.match(/\[(.*?)\]/)[1];
            mappings[field] = value;
        }
    });
    
    fetch('{{ route("vendor.xml-import.wizard.save-field-mappings", $sessionId) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ mappings: mappings })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.redirect;
        }
    });
});
</script>
@endsection

