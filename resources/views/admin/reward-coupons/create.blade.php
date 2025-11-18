@extends('layouts.admin')

@section('title', 'Yeni Ödül Kuponu')
@section('page-title', 'Yeni Ödül Kuponu')
@section('page-description', 'Yeni bir ödül kuponu oluşturun')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Kupon Bilgileri</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reward-coupons.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="code" class="form-label">Kupon Kodu (Boş bırakılırsa otomatik oluşturulur)</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" 
                                   id="code" name="code" value="{{ old('code') }}" placeholder="Örn: REWARD-SUMMER2024">
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">İndirim Tipi *</label>
                                <select class="form-select @error('type') is-invalid @enderror" 
                                        id="type" name="type" required>
                                    <option value="percentage" {{ old('type') == 'percentage' ? 'selected' : '' }}>Yüzde</option>
                                    <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>Sabit Tutar</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="value" class="form-label">İndirim Değeri *</label>
                                <input type="number" step="0.01" class="form-control @error('value') is-invalid @enderror" 
                                       id="value" name="value" value="{{ old('value') }}" min="0" required>
                                <small class="text-muted">Yüzde için 0-100 arası, Sabit tutar için TL cinsinden</small>
                                @error('value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="min_purchase" class="form-label">Minimum Alışveriş (₺) *</label>
                                <input type="number" step="0.01" class="form-control @error('min_purchase') is-invalid @enderror" 
                                       id="min_purchase" name="min_purchase" value="{{ old('min_purchase', 0) }}" min="0" required>
                                @error('min_purchase')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="max_discount" class="form-label">Maksimum İndirim (₺)</label>
                                <input type="number" step="0.01" class="form-control @error('max_discount') is-invalid @enderror" 
                                       id="max_discount" name="max_discount" value="{{ old('max_discount') }}" min="0">
                                <small class="text-muted">Opsiyonel - Yüzde indirimlerde kullanılır</small>
                                @error('max_discount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Açıklama *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expires_at" class="form-label">Son Kullanma Tarihi *</label>
                                <input type="date" class="form-control @error('expires_at') is-invalid @enderror" 
                                       id="expires_at" name="expires_at" value="{{ old('expires_at') }}" required>
                                @error('expires_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="usage_limit" class="form-label">Kullanım Limiti</label>
                                <input type="number" class="form-control @error('usage_limit') is-invalid @enderror" 
                                       id="usage_limit" name="usage_limit" value="{{ old('usage_limit') }}" min="1">
                                <small class="text-muted">Boş bırakılırsa sınırsız kullanım</small>
                                @error('usage_limit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="user_id" class="form-label">Kullanıcı ID (Özel Kupon)</label>
                            <input type="number" class="form-control @error('user_id') is-invalid @enderror" 
                                   id="user_id" name="user_id" value="{{ old('user_id') }}">
                            <small class="text-muted">Belirli bir kullanıcıya özel kupon oluşturmak için ID girin</small>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.reward-coupons.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Geri Dön
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Kuponu Oluştur
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

