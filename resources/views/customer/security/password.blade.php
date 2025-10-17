@extends('customer.layout')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-shield-lock me-2"></i>Şifre Değiştir</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('customer.password.update') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mevcut Şifre</label>
                            <input type="password" 
                                   class="form-control @error('current_password') is-invalid @enderror" 
                                   id="current_password" 
                                   name="current_password" 
                                   required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Yeni Şifre</label>
                            <input type="password" 
                                   class="form-control @error('new_password') is-invalid @enderror" 
                                   id="new_password" 
                                   name="new_password" 
                                   required 
                                   minlength="8">
                            <div class="form-text">Şifreniz en az 8 karakter olmalıdır.</div>
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">Yeni Şifre (Tekrar)</label>
                            <input type="password" 
                                   class="form-control" 
                                   id="new_password_confirmation" 
                                   name="new_password_confirmation" 
                                   required 
                                   minlength="8">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Şifreyi Güncelle
                        </button>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Güvenlik İpuçları</h5>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Güçlü bir şifre kullanın (büyük/küçük harf, rakam ve özel karakterler)</li>
                        <li>Şifrenizi düzenli olarak değiştirin</li>
                        <li>Şifrenizi başkalarıyla paylaşmayın</li>
                        <li>Farklı platformlarda farklı şifreler kullanın</li>
                        <li>Şüpheli aktivite fark ederseniz hemen şifrenizi değiştirin</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
