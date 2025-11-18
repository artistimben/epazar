@extends('vendor.layout')

@section('title', 'Mesaj Detayı')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>{{ $message->subject }}</h2>
        <a href="{{ route('vendor.messages.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Geri
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Messages Thread -->
        <div class="col-md-8">
            <!-- Original Message -->
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $message->customer->name }}</strong>
                            @if($message->sender_type == 'customer')
                                <span class="badge bg-info">Müşteri</span>
                            @else
                                <span class="badge bg-success">Siz</span>
                            @endif
                        </div>
                        <small class="text-muted">{{ $message->created_at->format('d.m.Y H:i') }}</small>
                    </div>
                </div>
                <div class="card-body">
                    <p>{{ $message->message }}</p>
                    
                    @if($message->attachments)
                        <hr>
                        <div>
                            <strong>Ekler:</strong><br>
                            @foreach($message->attachments as $attachment)
                                <a href="{{ asset('storage/' . $attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-paperclip"></i> Dosyayı İndir
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Replies -->
            @foreach($message->replies as $reply)
            <div class="card mb-3 {{ $reply->sender_type == 'vendor' ? 'ms-5' : '' }}">
                <div class="card-header {{ $reply->sender_type == 'vendor' ? 'bg-success text-white' : 'bg-light' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $reply->sender_type == 'vendor' ? 'Siz' : $reply->customer->name }}</strong>
                            @if($reply->sender_type == 'customer')
                                <span class="badge bg-info">Müşteri</span>
                            @else
                                <span class="badge bg-light text-dark">Siz</span>
                            @endif
                        </div>
                        <small class="{{ $reply->sender_type == 'vendor' ? 'text-white-50' : 'text-muted' }}">
                            {{ $reply->created_at->format('d.m.Y H:i') }}
                        </small>
                    </div>
                </div>
                <div class="card-body">
                    <p>{{ $reply->message }}</p>
                    
                    @if($reply->attachments)
                        <hr>
                        <div>
                            <strong>Ekler:</strong><br>
                            @foreach($reply->attachments as $attachment)
                                <a href="{{ asset('storage/' . $attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-paperclip"></i> Dosyayı İndir
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            @endforeach

            <!-- Reply Form -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Yanıt Ver</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('vendor.messages.reply', $message->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Mesajınız <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="5" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ekler</label>
                            <input type="file" name="attachments[]" class="form-control" multiple>
                            <small class="text-muted">Maksimum 5MB, birden fazla dosya seçebilirsiniz</small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Gönder
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Mesaj Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Müşteri:</strong><br>
                        {{ $message->customer->name }}<br>
                        <small class="text-muted">{{ $message->customer->email }}</small>
                    </div>
                    
                    @if($message->order_id)
                    <div class="mb-3">
                        <strong>İlgili Sipariş:</strong><br>
                        <a href="{{ route('vendor.orders.index') }}?order_id={{ $message->order_id }}" class="btn btn-sm btn-outline-primary">
                            Sipariş #{{ $message->order_id }}
                        </a>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <strong>Tarih:</strong><br>
                        {{ $message->created_at->format('d.m.Y H:i') }}
                    </div>
                    
                    <div class="mb-3">
                        <strong>Durum:</strong><br>
                        @if($message->is_read)
                            <span class="badge bg-success">Okundu</span>
                        @else
                            <span class="badge bg-warning">Okunmadı</span>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <strong>Yanıt Sayısı:</strong><br>
                        {{ $message->replies->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

