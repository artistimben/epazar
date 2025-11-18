@extends('layouts.app')

@section('title', 'Sepetim')
@section('description', 'Alışveriş sepetinizdeki ürünler')

@section('content')
<div class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" style="margin-bottom: 25px;">
        <ol class="breadcrumb" style="background: white; padding: 15px 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--theme-primary); text-decoration: none;">Ana Sayfa</a></li>
            <li class="breadcrumb-item active" aria-current="page">Sepetim</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Sol Taraf - Sepet Ürünleri -->
        <div class="col-lg-8">
            <!-- Sepet Başlık -->
            <div style="background: white; padding: 20px 25px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h2 style="font-size: 1.5rem; font-weight: 700; color: #2d3748; margin: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="bi bi-cart3" style="color: var(--theme-primary);"></i>
                    Sepetim
                    @if(count($cartItems) > 0)
                        <span style="background: #f1f5f9; padding: 4px 12px; border-radius: 20px; font-size: 0.9rem; color: #64748b; font-weight: 600;">
                            {{ count($cartItems) }} Ürün
                        </span>
                    @endif
                </h2>
            </div>

            @if(count($cartItems) > 0)
                <!-- Satıcı Bazlı Ürünler -->
                @php
                    $vendors = [];
                    foreach($cartItems as $item) {
                        $vendorId = $item['product']->vendor_id ?? 'default';
                        if (!isset($vendors[$vendorId])) {
                            $vendors[$vendorId] = [
                                'items' => [],
                                'total' => 0,
                                'vendor_name' => $item['product']->vendor->name ?? 'Sistem Satıcısı'
                            ];
                        }
                        $vendors[$vendorId]['items'][] = $item;
                        $vendors[$vendorId]['total'] += $item['subtotal'];
                    }
                @endphp

                @foreach($vendors as $vendorId => $vendorData)
                    <div style="background: white; border-radius: 12px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <!-- Satıcı Header -->
                        <div style="background: #f8f9fa; padding: 12px 20px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="bi bi-shop" style="color: var(--theme-primary);"></i>
                                <span style="font-weight: 600; color: #2d3748;">Satıcı: {{ $vendorData['vendor_name'] }}</span>
                                <span style="background: #10b981; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600;">9.2</span>
                            </div>
                        </div>

                        <!-- Satıcı Ürünleri -->
                        @foreach($vendorData['items'] as $item)
                            <div class="cart-item-row" style="padding: 20px; border-bottom: 1px solid #f1f5f9; display: flex; gap: 20px; align-items: center;" data-product-id="{{ $item['product']->id }}">
                                <!-- Checkbox -->
                                <input type="checkbox" checked style="width: 18px; height: 18px; cursor: pointer;">

                                <!-- Ürün Resmi -->
                                <div style="width: 100px; height: 100px; border-radius: 8px; overflow: hidden; flex-shrink: 0; background: #f8f9fa;">
                                    @php
                                        $imageSrc = $item['product']->main_image;
                                        if ($imageSrc && !str_starts_with($imageSrc, 'http')) {
                                            if (str_starts_with($imageSrc, 'products/')) {
                                                $imageSrc = 'storage/' . $imageSrc;
                                            }
                                        }
                                    @endphp
                                    <img src="{{ $imageSrc ? asset($imageSrc) : 'https://via.placeholder.com/100' }}" 
                                         alt="{{ $item['product']->name }}" 
                                         style="width: 100%; height: 100%; object-fit: contain;">
                                </div>

                                <!-- Ürün Bilgileri -->
                                <div style="flex: 1;">
                                    <h3 style="font-size: 0.95rem; font-weight: 600; color: #2d3748; margin-bottom: 8px; line-height: 1.4;">
                                        {{ $item['product']->name }}
                                    </h3>
                                    
                                    @if($item['product']->vendor_id && $item['product']->vendor)
                                        <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 8px;">
                                            Satıcı: {{ $item['product']->vendor->name }}
                                        </div>
                                    @endif

                                    <!-- Miktar Kontrolü -->
                                    <div style="display: flex; align-items: center; gap: 15px; margin-top: 12px;">
                                        <div style="display: flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden;">
                                            <button onclick="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] - 1 }})" style="background: #f8f9fa; border: none; padding: 6px 12px; cursor: pointer; color: #64748b; font-weight: 600;">−</button>
                                            <input type="number" value="{{ $item['quantity'] }}" onchange="updateQuantity({{ $item['product']->id }}, this.value)" style="border: none; width: 50px; text-align: center; font-weight: 600; background: white;">
                                            <button onclick="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] + 1 }})" style="background: #f8f9fa; border: none; padding: 6px 12px; cursor: pointer; color: #64748b; font-weight: 600;">+</button>
                                        </div>

                                        <button onclick="removeItem({{ $item['product']->id }})" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 0.85rem; display: flex; align-items: center; gap: 5px;">
                                            <i class="bi bi-trash"></i> Sil
                                        </button>

                                        <button style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 0.85rem; display: flex; align-items: center; gap: 5px;">
                                            <i class="bi bi-heart"></i> Favorilere Ekle
                                        </button>
                                    </div>
                                </div>

                                <!-- Fiyat -->
                                <div style="text-align: right; flex-shrink: 0;">
                                    <div style="font-size: 1.25rem; font-weight: 700; color: var(--theme-primary); margin-bottom: 5px;">
                                        {{ number_format($item['subtotal'], 2) }} ₺
                                    </div>
                                    @if($item['quantity'] > 1)
                                        <div style="font-size: 0.8rem; color: #94a3b8;">
                                            {{ number_format($item['price'], 2) }} ₺ x {{ $item['quantity'] }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach

            @else
                <!-- Boş Sepet -->
                <div style="background: white; padding: 80px 40px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <div style="font-size: 5rem; color: #e2e8f0; margin-bottom: 20px;">
                        <i class="bi bi-cart-x"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; font-weight: 700; color: #2d3748; margin-bottom: 15px;">Sepetiniz Boş</h3>
                    <p style="color: #64748b; margin-bottom: 30px;">Alışverişe başlamak için ürünlere göz atın</p>
                    <a href="{{ route('home') }}" style="background: var(--theme-primary); color: white; padding: 12px 40px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">
                        <i class="bi bi-shop"></i> Alışverişe Başla
                    </a>
                </div>
            @endif
        </div>

        <!-- Sağ Taraf - Sepet Özeti -->
        @if(count($cartItems) > 0)
        <div class="col-lg-4">
            <div style="position: sticky; top: 100px;">
                <!-- Sipariş Özeti -->
                <div style="background: white; border-radius: 12px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <h3 style="font-size: 1.2rem; font-weight: 700; color: #2d3748; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f1f5f9;">
                        Sipariş Özeti
                    </h3>

                    @php
                        // KDV hesaplaması (%20 standart)
                        $vatRate = 20; // %20 KDV
                        $totalExcludingVat = $total / (1 + ($vatRate / 100));
                        $vatAmount = $total - $totalExcludingVat;
                    @endphp

                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px; color: #64748b;">
                            <span>Ürünlerin Toplamı (KDV Hariç):</span>
                            <span style="font-weight: 600; color: #2d3748;">{{ number_format($totalExcludingVat, 2) }} ₺</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px; color: #64748b;">
                            <span>KDV (%{{ $vatRate }}):</span>
                            <span style="font-weight: 600; color: #64748b;">{{ number_format($vatAmount, 2) }} ₺</span>
                        </div>

                        <div style="border-top: 1px solid #e2e8f0; margin-top: 12px; padding-top: 12px;"></div>
                    </div>

                    <div style="background: linear-gradient(135deg, #fef3c7, #fde68a); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 1.3rem; font-weight: 700; color: #78350f;">Ödenecek Tutar</span>
                            <div style="text-align: right;">
                                <div style="font-size: 1.5rem; font-weight: 700; color: #f59e0b;">{{ number_format($total, 2) }} ₺</div>
                                <div style="font-size: 0.75rem; color: #92400e;">KDV Dahil</div>
                            </div>
                        </div>
                    </div>

                    <button onclick="window.location.href='/odeme'" style="width: 100%; background: var(--theme-primary); color: white; border: none; padding: 15px; border-radius: 8px; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3); margin-bottom: 12px;">
                        <i class="bi bi-credit-card"></i> Sepeti Onayla
                    </button>

                    <div style="font-size: 0.75rem; color: #94a3b8; text-align: center;">
                        <i class="bi bi-shield-check"></i> Güvenli ödeme
                    </div>
                </div>

                <!-- Sepetinize Özel -->
                <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <h4 style="font-size: 1rem; font-weight: 700; color: #2d3748; margin-bottom: 15px;">
                        <i class="bi bi-stars" style="color: #f59e0b;"></i> Sepetinize Özel Öneriler
                    </h4>
                    
                    <div style="padding: 12px; background: #f8f9fa; border-radius: 8px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8f9fa'">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="https://via.placeholder.com/50" style="width: 50px; height: 50px; border-radius: 6px; object-fit: cover;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.85rem; font-weight: 600; color: #2d3748; margin-bottom: 4px;">Nexans CAT6 Kablo</div>
                                <div style="font-size: 0.9rem; font-weight: 700; color: var(--theme-primary);">555,90 ₺</div>
                            </div>
                            <button style="background: none; border: 1px solid var(--theme-primary); color: var(--theme-primary); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .cart-item-row:last-child {
        border-bottom: none !important;
    }

    .cart-item-row:hover {
        background: #f8f9fa;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #cbd5e1;
        font-size: 1.2rem;
    }

    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type="number"] {
        -moz-appearance: textfield;
    }

    @media (max-width: 991px) {
        .col-lg-4 > div {
            position: static !important;
        }
    }
</style>

<script>
function updateQuantity(productId, quantity) {
    if (quantity < 1) {
        removeItem(productId);
        return;
    }
    
    fetch('/cart/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Güncelleme başarısız: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
}

function removeItem(productId) {
    if (confirm('Bu ürünü sepetten kaldırmak istediğinizden emin misiniz?')) {
        fetch('/cart/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Kaldırma başarısız: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu');
        });
    }
}
</script>
@endsection
