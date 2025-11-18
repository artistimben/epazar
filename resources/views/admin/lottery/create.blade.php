@extends('layouts.admin')

@section('title', 'Yeni Çekiliş Kampanyası')
@section('page-title', 'Yeni Çekiliş Kampanyası')
@section('page-description', 'Yeni bir çekiliş kampanyası oluşturun')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Çekiliş Kampanyası Bilgileri</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.lottery.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Kampanya Başlığı *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Açıklama *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="prize" class="form-label">Ödül *</label>
                            <input type="text" class="form-control @error('prize') is-invalid @enderror" 
                                   id="prize" name="prize" value="{{ old('prize') }}" required>
                            @error('prize')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="total_tickets" class="form-label">Toplam Bilet Sayısı *</label>
                                <input type="number" class="form-control @error('total_tickets') is-invalid @enderror" 
                                       id="total_tickets" name="total_tickets" value="{{ old('total_tickets') }}" min="1" required>
                                @error('total_tickets')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="min_purchase" class="form-label">Minimum Alışveriş (₺) *</label>
                                <input type="number" step="0.01" class="form-control @error('min_purchase') is-invalid @enderror" 
                                       id="min_purchase" name="min_purchase" value="{{ old('min_purchase') }}" min="0" required>
                                @error('min_purchase')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="starts_at" class="form-label">Başlangıç Tarihi *</label>
                                <input type="datetime-local" class="form-control @error('starts_at') is-invalid @enderror" 
                                       id="starts_at" name="starts_at" value="{{ old('starts_at') }}" required>
                                @error('starts_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="ends_at" class="form-label">Bitiş Tarihi *</label>
                                <input type="datetime-local" class="form-control @error('ends_at') is-invalid @enderror" 
                                       id="ends_at" name="ends_at" value="{{ old('ends_at') }}" required>
                                @error('ends_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="draw_date" class="form-label">Çekiliş Tarihi *</label>
                                <input type="datetime-local" class="form-control @error('draw_date') is-invalid @enderror" 
                                       id="draw_date" name="draw_date" value="{{ old('draw_date') }}" required>
                                @error('draw_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.lottery.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Geri Dön
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Kampanyayı Oluştur
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

