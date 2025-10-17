@extends('vendor.layout')

@section('title', 'Yeni Mesaj')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Yeni Mesaj Oluştur</h2>
        <a href="{{ route('vendor.messages.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Geri
        </a>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('vendor.messages.send') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Müşteri <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-control" required>
                                <option value="">Müşteri Seçin</option>
                                {{-- This should be populated with actual customers --}}
                                {{-- For now, you'll need to add logic to fetch customers --}}
                            </select>
                            <small class="text-muted">Mesaj göndermek istediğiniz müşteriyi seçin</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">İlgili Sipariş (Opsiyonel)</label>
                            <input type="number" name="order_id" class="form-control" placeholder="Sipariş No">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konu <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mesaj <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="8" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ekler</label>
                            <input type="file" name="attachments[]" class="form-control" multiple>
                            <small class="text-muted">Maksimum 5MB, birden fazla dosya seçebilirsiniz</small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Gönder
                            </button>
                            <a href="{{ route('vendor.messages.index') }}" class="btn btn-secondary">
                                İptal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

