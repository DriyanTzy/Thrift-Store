@extends('layouts.app')

@push('styles')
<style>
    .payment-container {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 3rem;
    }

    .payment-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 2rem;
        align-items: flex-start;
    }

    @media (max-width: 992px) {
        .payment-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Stepper Header */
    .checkout-step-badge {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 800;
    }

    .checkout-step-badge.active {
        background: #000000;
        color: #FFFFFF;
    }

    .checkout-step-badge.inactive {
        background: #E2E8F0;
        color: #94A3B8;
    }

    .checkout-step-badge.completed {
        background: #000000;
        color: #FFFFFF;
    }

    .checkout-step-line {
        width: 32px;
        height: 2px;
        background: #E2E8F0;
    }

    /* Payment Option Card Styles */
    .payment-option-card {
        border-radius: 16px;
        padding: 1rem 1.25rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        transition: all 0.2s;
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
    }

    .payment-option-card:hover {
        border-color: #94A3B8;
    }

    .payment-option-card.selected {
        background: #F8FAFC;
        border: 2px solid #0F172A;
    }

    .payment-radio-icon {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #CBD5E1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.2s;
    }

    .payment-option-card.selected .payment-radio-icon {
        border-color: #0F172A;
    }

    .payment-option-card.selected .payment-radio-icon::after {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #0F172A;
    }
</style>
@endpush

@section('content')
<div class="payment-container">

    <!-- Top Header & Step Indicator -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; margin: 0 0 0.25rem 0; letter-spacing: -0.5px;">Metode Pembayaran</h1>
            <p style="font-size: 0.9rem; color: #64748B; margin: 0; font-weight: 500;">Pilih cara pembayaran untuk seluruh pesananmu.</p>
        </div>

        <!-- 3-Step Wizard Indicator -->
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <!-- Step 1 (Completed) -->
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="checkout-step-badge completed">
                    <i class="fa-solid fa-check" style="font-size: 0.7rem;"></i>
                </span>
                <span style="font-size: 0.85rem; font-weight: 600; color: #0F172A;">Checkout</span>
            </div>
            <span class="checkout-step-line"></span>

            <!-- Step 2 (Active) -->
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="checkout-step-badge active">2</span>
                <span style="font-size: 0.85rem; font-weight: 800; color: #0F172A;">Pembayaran</span>
            </div>
            <span class="checkout-step-line"></span>

            <!-- Step 3 -->
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="checkout-step-badge inactive">3</span>
                <span style="font-size: 0.85rem; font-weight: 600; color: #94A3B8;">Selesai</span>
            </div>
        </div>
    </div>

    <!-- MAIN FORM WRAPPER -->
    <form action="{{ route('orders.store') }}" method="POST" id="paymentForm">
        @csrf
        <input type="hidden" name="items" value="{{ $itemsJson }}">
        <input type="hidden" name="player_tag" value="{{ $playerTag }}">
        <input type="hidden" name="address" value="{{ $address }}">
        <input type="hidden" name="recipient_name" value="{{ $recipientName }}">
        <input type="hidden" name="voucher_code" value="{{ $voucherCode }}">
        <input type="hidden" name="shipping_courier" value="{{ $shippingCourier }}">
        <input type="hidden" name="shipping_service" value="{{ $shippingService }}">
        <input type="hidden" name="shipping_cost" value="{{ $shippingFee }}">
        <input type="hidden" name="payment_method" id="selected-payment-input" value="bca_va">

        <div class="payment-grid">
            <!-- LEFT COLUMN -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">

                <!-- 1. Pilih Metode Pembayaran Card -->
                <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 20px; padding: 1.75rem; box-shadow: 0 2px 12px rgba(0,0,0,0.02);">
                    <h2 style="font-size: 1.15rem; font-weight: 800; color: #0F172A; margin: 0 0 0.5rem 0;">Pilih metode pembayaran</h2>
                    <p style="font-size: 0.82rem; color: #64748B; font-weight: 600; margin: 0 0 1rem 0;">Transfer bank / Virtual Account</p>

                    <!-- Option 1: BCA Virtual Account -->
                    <div class="payment-option-card selected" onclick="selectPaymentMethod('bca_va', 'BCA Virtual Account', this)" style="margin-bottom: 0.85rem;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 44px; height: 44px; border-radius: 12px; background: #F1F5F9; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fa-solid fa-building-columns" style="font-size: 1.15rem; color: #0F172A;"></i>
                            </div>
                            <div>
                                <div style="font-weight: 800; font-size: 0.95rem; color: #0F172A;">BCA Virtual Account</div>
                                <div style="font-size: 0.78rem; color: #64748B; margin-top: 0.15rem;">Verifikasi otomatis melalui virtual account</div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 0.6rem;">
                            <span class="selected-text" style="font-size: 0.8rem; font-weight: 800; color: #0F172A;">Dipilih</span>
                            <div class="payment-radio-icon"></div>
                        </div>
                    </div>

                    <!-- Option 2: Mandiri Virtual Account -->
                    <div class="payment-option-card" onclick="selectPaymentMethod('mandiri_va', 'Mandiri Virtual Account', this)" style="margin-bottom: 1.25rem;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 44px; height: 44px; border-radius: 12px; background: #F1F5F9; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fa-solid fa-building-columns" style="font-size: 1.15rem; color: #0F172A;"></i>
                            </div>
                            <div>
                                <div style="font-weight: 800; font-size: 0.95rem; color: #0F172A;">Mandiri Virtual Account</div>
                                <div style="font-size: 0.78rem; color: #64748B; margin-top: 0.15rem;">Bayar melalui ATM atau mobile banking</div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 0.6rem;">
                            <span class="selected-text" style="font-size: 0.8rem; font-weight: 800; color: #0F172A; display: none;">Dipilih</span>
                            <div class="payment-radio-icon"></div>
                        </div>
                    </div>

                    <!-- 2-Column Grid: Dompet Digital & QRIS -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem; margin-bottom: 1rem;">
                        <!-- Option 3: Dompet Digital -->
                        <div class="payment-option-card" onclick="selectPaymentMethod('dompet_digital', 'Dompet digital', this)" style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem; flex: 1; min-width: 0;">
                                <div style="width: 40px; height: 40px; border-radius: 12px; background: #F1F5F9; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa-solid fa-wallet" style="font-size: 1.1rem; color: #0F172A;"></i>
                                </div>
                                <div style="min-width: 0;">
                                    <div style="font-weight: 800; font-size: 0.9rem; color: #0F172A;">Dompet digital</div>
                                    <div style="font-size: 0.75rem; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">GoPay, OVO, atau DANA</div>
                                </div>
                            </div>

                            <div class="payment-radio-icon"></div>
                        </div>

                        <!-- Option 4: QRIS -->
                        <div class="payment-option-card" onclick="selectPaymentMethod('qris', 'QRIS', this)" style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem; flex: 1; min-width: 0;">
                                <div style="width: 40px; height: 40px; border-radius: 12px; background: #F1F5F9; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa-solid fa-qrcode" style="font-size: 1.15rem; color: #0F172A;"></i>
                                </div>
                                <div style="min-width: 0;">
                                    <div style="font-weight: 800; font-size: 0.9rem; color: #0F172A;">QRIS</div>
                                    <div style="font-size: 0.75rem; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Pindai dari aplikasi pembayaran</div>
                                </div>
                            </div>

                            <div class="payment-radio-icon"></div>
                        </div>
                    </div>

                    <p style="font-size: 0.78rem; color: #94A3B8; margin: 1rem 0 0 0; line-height: 1.4;">
                        Contoh pilihan saja. Nomor virtual account dan kode QR pembayaran tidak ditampilkan.
                    </p>
                </div>

                <!-- 2. Pesanan Kamu Card -->
                <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 20px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.02);">
                    <div style="padding: 1.5rem 1.75rem 1rem 1.75rem; display: flex; justify-content: space-between; align-items: center;">
                        <h2 style="font-size: 1.15rem; font-weight: 800; color: #0F172A; margin: 0;">Pesanan kamu</h2>
                        <span style="font-size: 0.85rem; color: #64748B; font-weight: 500;">{{ $totalItemsCount }} barang dari {{ $storeCount }} toko</span>
                    </div>

                    <!-- Stores & Items -->
                    @foreach($groupedProducts as $storeName => $items)
                        <!-- Store Header Bar -->
                        <div style="background: #E5E7EB; padding: 0.65rem 1.75rem; font-weight: 700; font-size: 0.9rem; color: #0F172A;">
                            {{ $storeName }}
                        </div>

                        <!-- Store Items -->
                        @foreach($items as $idx => $p)
                            @php
                                $photo = null;
                                if ($p->images && $p->images->count() > 0) {
                                    $photo = asset('storage/' . $p->images->first()->image_path);
                                } elseif ($p->image) {
                                    $photo = asset('storage/' . $p->image);
                                }
                                $borderBottom = ($idx === count($items) - 1) ? '' : 'border-bottom: 1px solid #E2E8F0;';
                            @endphp
                            <div style="padding: 1.25rem 1.75rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; {{ $borderBottom }}">
                                <div style="display: flex; align-items: center; gap: 1.25rem; flex: 1; min-width: 0;">
                                    <!-- Thumbnail -->
                                    <div style="width: 64px; height: 64px; border: 1.5px solid #E2E8F0; border-radius: 14px; background: #F8FAFC; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 4px; flex-shrink: 0;">
                                        @if($photo)
                                            <img src="{{ $photo }}" alt="{{ $p->name }}" style="width: 100%; height: 100%; object-fit: contain;">
                                        @else
                                            <i class="fa-solid fa-shirt" style="font-size: 1.4rem; color: #64748B;"></i>
                                        @endif
                                    </div>

                                    <!-- Info -->
                                    <div style="min-width: 0;">
                                        <div style="font-weight: 800; font-size: 0.95rem; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $p->name }}
                                        </div>
                                        <div style="font-size: 0.78rem; color: #C2410C; font-weight: 600; margin-top: 0.2rem;">
                                            {{ $p->category->name ?? 'Thrifting Apparel' }} / {{ $p->badge ?? 'Original' }}
                                        </div>
                                    </div>
                                </div>

                                <div style="display: flex; align-items: center; gap: 3rem; text-align: right;">
                                    <span style="font-size: 0.85rem; color: #64748B; font-weight: 500;">{{ $p->checkout_qty }} barang</span>
                                    <span style="font-size: 1.05rem; font-weight: 800; color: #0F172A; min-width: 120px; letter-spacing: -0.3px;">
                                        Rp {{ number_format($p->price * $p->checkout_qty, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>

            </div>

            <!-- RIGHT COLUMN -->
            <div style="display: flex; flex-direction: column; gap: 1.25rem;">

                <!-- Ringkasan Belanja Box -->
                <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 24px; padding: 2rem; box-shadow: 0 4px 25px rgba(0,0,0,0.02);">
                    <h2 style="font-size: 1.3rem; font-weight: 800; color: #0F172A; margin: 0 0 1.5rem 0; letter-spacing: -0.3px;">Ringkasan Belanja</h2>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.95rem;">
                        <span style="color: #64748B; font-weight: 500;">Subtotal ({{ $totalItemsCount }} barang)</span>
                        <span style="font-weight: 800; color: #0F172A;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.95rem;">
                        <div>
                            <span style="color: #64748B; font-weight: 500;">Ongkos kirim</span>
                            <div style="font-size: 0.75rem; color: #16A34A; font-weight: 700;">
                                {{ $shippingCourier }} ({{ $shippingService }})
                            </div>
                        </div>
                        <span style="font-weight: 800; color: #0F172A;">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; font-size: 0.95rem; padding-top: 0.65rem; border-top: 1px dashed #E2E8F0;">
                        <span style="color: #0F172A; font-weight: 700;">Subtotal + Ongkir</span>
                        <span style="font-weight: 800; color: #0F172A;">Rp {{ number_format(max(0, $subtotal - $discountAmount) + $shippingFee, 0, ',', '.') }}</span>
                    </div>

                    <!-- Promo Badge Box -->
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 0.75rem 1rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.6rem; font-size: 0.82rem;">
                        <i class="fa-solid fa-tag" style="color: {{ $discountAmount > 0 ? '#16A34A' : '#94A3B8' }};"></i>
                        @if($discountAmount > 0)
                            <span style="color: #16A34A; font-weight: 700;">Diskon ({{ $voucherCode }}): -Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                        @else
                            <span style="color: #64748B; font-weight: 500;">Tidak ada diskon aktif</span>
                        @endif
                    </div>

                    <div style="border-top: 1.5px solid #E2E8F0; padding-top: 1.25rem; margin-bottom: 1.25rem; display: flex; justify-content: space-between; align-items: baseline;">
                        <span style="font-size: 1.05rem; font-weight: 700; color: #0F172A;">Total</span>
                        <span style="font-size: 1.35rem; font-weight: 900; color: #0F172A; letter-spacing: -0.5px;">Rp {{ number_format($finalTotal, 0, ',', '.') }}</span>
                    </div>

                    <!-- Selected Method Preview -->
                    <div style="margin-bottom: 1.25rem;">
                        <div style="font-size: 0.8rem; color: #64748B; font-weight: 500; margin-bottom: 0.2rem;">Metode pembayaran</div>
                        <div id="selected-method-label" style="font-size: 0.95rem; font-weight: 800; color: #0F172A;">BCA Virtual Account</div>
                    </div>

                    <!-- Submit Pay Button -->
                    <button type="submit" 
                            style="width: 100%; background: #000000; color: #FFFFFF; font-weight: 800; font-size: 0.95rem; padding: 0.95rem 1rem; border-radius: 14px; border: none; cursor: pointer; text-align: center; transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.15);"
                            onmouseover="this.style.background='#1E293B'; this.style.transform='translateY(-1px)';"
                            onmouseout="this.style.background='#000000'; this.style.transform='translateY(0)';">
                        Bayar Rp {{ number_format($finalTotal, 0, ',', '.') }}
                    </button>

                    <p style="font-size: 0.75rem; color: #94A3B8; text-align: center; margin: 0.85rem 0 0 0; line-height: 1.4;">
                        Tampilan simulasi. Tidak ada dana yang ditagihkan atau dipindahkan.
                    </p>
                </div>

                <!-- Pengiriman Card -->
                <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 20px; padding: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
                    <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                        <i class="fa-solid fa-truck-fast" style="font-size: 1.1rem; color: #0F172A; margin-top: 0.15rem;"></i>
                        <div>
                            <h4 style="font-size: 0.9rem; font-weight: 800; color: #0F172A; margin: 0 0 0.25rem 0;">{{ $shippingCourier }} ({{ $shippingService }})</h4>
                            <p style="font-size: 0.78rem; color: #64748B; margin: 0; line-height: 1.4;">
                                Alamat: <strong>{{ Str::limit($address, 38) }}</strong>
                            </p>
                        </div>
                    </div>

                    @php
                        $checkoutBackUrl = route('orders.checkout') . '?items=' . urlencode($itemsJson);
                        if (!empty($voucherCode)) {
                            $checkoutBackUrl .= '&voucher_code=' . urlencode($voucherCode);
                        }
                        $checkoutBackUrl .= '&address=' . urlencode($address);
                        $checkoutBackUrl .= '&courier=' . urlencode($selectedCourier['code'] ?? 'jne');
                    @endphp

                    <div style="border-top: 1px solid #E2E8F0; padding-top: 0.75rem; margin-top: 0.25rem;">
                        <a href="{{ $checkoutBackUrl }}" style="font-size: 0.85rem; font-weight: 800; color: #0F172A; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; transition: color 0.2s;"
                           onmouseover="this.style.color='#22C55E';"
                           onmouseout="this.style.color='#0F172A';">
                            <i class="fa-solid fa-arrow-left"></i> Ubah pengiriman / item
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </form>

    <!-- Bottom Footnote -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2.5rem; font-size: 0.8rem; color: #94A3B8; font-weight: 500; flex-wrap: wrap; gap: 0.5rem;">
        <span>{{ $totalItemsCount }} barang · {{ $storeCount }} toko · Semua kuantitas 1</span>
        <span>Contoh tampilan checkout — bukan transaksi nyata</span>
    </div>

</div>

@push('scripts')
<script>
    function selectPaymentMethod(code, displayName, element) {
        document.getElementById('selected-payment-input').value = code;
        document.getElementById('selected-method-label').innerText = displayName;

        // Reset all card selections
        document.querySelectorAll('.payment-option-card').forEach(card => {
            card.classList.remove('selected');
            const txt = card.querySelector('.selected-text');
            if (txt) txt.style.display = 'none';
        });

        // Activate selected card
        element.classList.add('selected');
        const txt = element.querySelector('.selected-text');
        if (txt) txt.style.display = 'inline';
    }
</script>
@endpush
@endsection
