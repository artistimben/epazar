@extends('layouts.app')

@section('title', 'Ödeme')
@section('description', 'Siparişinizi tamamlayın')

@section('content')
<div class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" style="margin-bottom: 25px;">
        <ol class="breadcrumb" style="background: white; padding: 15px 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--theme-primary); text-decoration: none;">Ana Sayfa</a></li>
            <li class="breadcrumb-item"><a href="{{ route('sepet.index') }}" style="color: var(--theme-primary); text-decoration: none;">Sepetim</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ödeme</li>
        </ol>
    </nav>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Sol Taraf - Ödeme Formu -->
        <div class="col-lg-8">
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 20px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; color: #2d3748; margin-bottom: 25px;">
                    <i class="bi bi-credit-card me-2" style="color: var(--theme-primary);"></i>
                    Ödeme Bilgileri
                </h2>

                <form id="paymentForm" method="POST" action="{{ route('payment.complete') }}">
                    @csrf
                    
                    <!-- Ödeme Yöntemi -->
                    <div class="mb-4">
                        <label class="form-label" style="font-weight: 600; color: #2d3748; margin-bottom: 12px;">Ödeme Yöntemi</label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="payment-method-card" onclick="selectPaymentMethod('credit_card')" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 15px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.borderColor='var(--theme-primary)'" onmouseout="if(!this.classList.contains('selected')) this.style.borderColor='#e5e7eb'">
                                    <input type="radio" name="payment_method" value="credit_card" id="credit_card" checked style="margin-right: 10px;">
                                    <label for="credit_card" style="cursor: pointer; margin: 0; font-weight: 600;">
                                        <i class="bi bi-credit-card me-2"></i>Kredi Kartı
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="payment-method-card" onclick="selectPaymentMethod('bank_transfer')" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 15px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.borderColor='var(--theme-primary)'" onmouseout="if(!this.classList.contains('selected')) this.style.borderColor='#e5e7eb'">
                                    <input type="radio" name="payment_method" value="bank_transfer" id="bank_transfer" style="margin-right: 10px;">
                                    <label for="bank_transfer" style="cursor: pointer; margin: 0; font-weight: 600;">
                                        <i class="bi bi-bank me-2"></i>Banka Transferi
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kredi Kartı Bilgileri -->
                    <div id="creditCardFields">
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label for="cardholder_name" class="form-label">Kart Üzerindeki İsim</label>
                                <input type="text" class="form-control" id="cardholder_name" name="cardholder_name" placeholder="Ad Soyad" required>
                            </div>
                            <div class="col-12">
                                <label for="card_number" class="form-label">Kart Numarası</label>
                                <input type="text" class="form-control" id="card_number" name="card_number" placeholder="0000 0000 0000 0000" maxlength="19" required>
                            </div>
                            <div class="col-md-6">
                                <label for="expiry_date" class="form-label">Son Kullanma Tarihi</label>
                                <input type="text" class="form-control" id="expiry_date" name="expiry_date" placeholder="AA/YY" maxlength="5" required>
                            </div>
                            <div class="col-md-6">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="text" class="form-control" id="cvv" name="cvv" placeholder="000" maxlength="3" required>
                            </div>
                        </div>
                    </div>

                    <!-- Banka Transferi Bilgileri -->
                    <div id="bankTransferFields" style="display: none;">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Banka Transferi:</strong> Siparişiniz onaylandıktan sonra size banka hesap bilgileri gönderilecektir.
                        </div>
                    </div>

                    <!-- Sipariş Notu -->
                    <div class="mb-4">
                        <label for="order_note" class="form-label">Sipariş Notu (Opsiyonel)</label>
                        <textarea class="form-control" id="order_note" name="order_note" rows="3" placeholder="Teslimat veya sipariş hakkında notlarınız..."></textarea>
                    </div>

                    <input type="hidden" name="amount" value="{{ $total }}">
                    <input type="hidden" name="currency" value="TRY">
                </form>
            </div>

            <!-- Sipariş Özeti -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h3 style="font-size: 1.25rem; font-weight: 700; color: #2d3748; margin-bottom: 20px;">
                    <i class="bi bi-receipt me-2" style="color: var(--theme-primary);"></i>
                    Sipariş Özeti
                </h3>
                
                @foreach($cartItems as $item)
                <div style="display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #e5e7eb;">
                    <div>
                        <strong>{{ $item['product']->name }}</strong>
                        <br>
                        <small class="text-muted">{{ $item['quantity'] }} adet x {{ number_format($item['price'], 2, ',', '.') }} ₺</small>
                    </div>
                    <div style="font-weight: 600; color: var(--theme-primary);">
                        {{ number_format($item['subtotal'], 2, ',', '.') }} ₺
                    </div>
                </div>
                @endforeach

                <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #e5e7eb;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Ara Toplam (KDV Hariç):</span>
                        <strong>{{ number_format($subtotal, 2, ',', '.') }} ₺</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>KDV (%20):</span>
                        <strong>{{ number_format($taxAmount, 2, ',', '.') }} ₺</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-top: 15px; border-top: 2px solid var(--theme-primary); font-size: 1.25rem; font-weight: 700; color: var(--theme-primary);">
                        <span>Toplam:</span>
                        <span>{{ number_format($total, 2, ',', '.') }} ₺</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sağ Taraf - Özet ve Onay -->
        <div class="col-lg-4">
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); position: sticky; top: 100px;">
                <h3 style="font-size: 1.25rem; font-weight: 700; color: #2d3748; margin-bottom: 20px;">
                    <i class="bi bi-cart-check me-2" style="color: var(--theme-primary);"></i>
                    Ödeme Özeti
                </h3>

                <div style="background: #fff8e1; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid var(--theme-primary);">
                    <div style="font-size: 0.9rem; color: #666; margin-bottom: 8px;">Ödenecek Tutar</div>
                    <div style="font-size: 2rem; font-weight: 700; color: var(--theme-primary);">
                        {{ number_format($total, 2, ',', '.') }} ₺
                    </div>
                    <div style="font-size: 0.85rem; color: #999; margin-top: 5px;">KDV Dahil</div>
                </div>

                <button type="submit" form="paymentForm" style="width: 100%; background: var(--theme-primary); color: white; border: none; padding: 15px; border-radius: 8px; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3); margin-bottom: 12px;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(255, 107, 53, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(255, 107, 53, 0.3)'">
                    <i class="bi bi-lock-fill me-2"></i>Ödemeyi Tamamla
                </button>

                <div style="font-size: 0.75rem; color: #94a3b8; text-align: center;">
                    <i class="bi bi-shield-check"></i> Güvenli ödeme
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectPaymentMethod(method) {
    // Update radio button
    document.getElementById(method).checked = true;
    
    // Update card styles
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.classList.remove('selected');
        card.style.borderColor = '#e5e7eb';
    });
    event.currentTarget.classList.add('selected');
    event.currentTarget.style.borderColor = 'var(--theme-primary)';
    
    // Show/hide fields
    if (method === 'credit_card') {
        document.getElementById('creditCardFields').style.display = 'block';
        document.getElementById('bankTransferFields').style.display = 'none';
        // Make credit card fields required
        document.getElementById('cardholder_name').required = true;
        document.getElementById('card_number').required = true;
        document.getElementById('expiry_date').required = true;
        document.getElementById('cvv').required = true;
    } else {
        document.getElementById('creditCardFields').style.display = 'none';
        document.getElementById('bankTransferFields').style.display = 'block';
        // Make credit card fields not required
        document.getElementById('cardholder_name').required = false;
        document.getElementById('card_number').required = false;
        document.getElementById('expiry_date').required = false;
        document.getElementById('cvv').required = false;
    }
}

// Format card number
document.getElementById('card_number')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formattedValue;
});

// Format expiry date
document.getElementById('expiry_date')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value;
});

// Format CVV
document.getElementById('cvv')?.addEventListener('input', function(e) {
    e.target.value = e.target.value.replace(/\D/g, '');
});

// Form submission
document.getElementById('paymentForm')?.addEventListener('submit', function(e) {
    const form = this;
    const submitButton = form.querySelector('button[type="submit"]');
    
    // Disable submit button
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>İşleniyor...';
    }
    
    // Form will submit normally to the server
    // No need to prevent default
});
</script>

<style>
.payment-method-card.selected {
    border-color: var(--theme-primary) !important;
    background: #fff8e1;
}
</style>
@endsection

