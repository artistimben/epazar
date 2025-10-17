@extends('customer.layout')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-question-circle me-2"></i>Yardım Merkezi</h2>

    <div class="row">
        <div class="col-lg-8">
            <!-- FAQ -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Sıkça Sorulan Sorular</h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="faqAccordion">
                        @foreach($faqs as $index => $faq)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#collapse{{ $index }}">
                                    <span class="badge bg-primary me-2">{{ $faq['category'] }}</span>
                                    {{ $faq['question'] }}
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" 
                                 class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" 
                                 data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    {{ $faq['answer'] }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Bize Ulaşın</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Konu</label>
                            <select class="form-select" required>
                                <option value="">Seçiniz...</option>
                                <option>Sipariş Sorunu</option>
                                <option>Ödeme Sorunu</option>
                                <option>İade/İptal</option>
                                <option>Hesap Sorunu</option>
                                <option>Diğer</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mesajınız</label>
                            <textarea class="form-control" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-2"></i>Gönder
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Quick Contact -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Hızlı İletişim</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6><i class="bi bi-telephone me-2"></i>Telefon</h6>
                        <p class="mb-0">0850 XXX XX XX</p>
                        <small class="text-muted">Hafta içi 09:00 - 18:00</small>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <h6><i class="bi bi-envelope me-2"></i>E-posta</h6>
                        <p class="mb-0">destek@ticaret.com</p>
                        <small class="text-muted">24 saat içinde yanıt</small>
                    </div>
                    <hr>
                    <div class="mb-0">
                        <h6><i class="bi bi-chat-dots me-2"></i>Canlı Destek</h6>
                        <button class="btn btn-success w-100">
                            <i class="bi bi-chat-left-text me-2"></i>Sohbet Başlat
                        </button>
                    </div>
                </div>
            </div>

            <!-- Popular Topics -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Popüler Konular</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-arrow-right me-2"></i>Kargo takibi nasıl yapılır?
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-arrow-right me-2"></i>İade süreci
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-arrow-right me-2"></i>Ödeme yöntemleri
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-arrow-right me-2"></i>Hesap güvenliği
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-arrow-right me-2"></i>Kupon kullanımı
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
