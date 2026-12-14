@extends('layouts.app')

@push('styles')
<style>
    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 3rem;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 2rem;
        align-items: flex-start;
    }

    @media (max-width: 992px) {
        .checkout-grid {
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
</style>
@endpush

@section('content')
<div class="checkout-container">

    <!-- Top Header & Step Indicator -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; margin: 0 0 0.25rem 0; letter-spacing: -0.5px;">Checkout</h1>
            <p style="font-size: 0.9rem; color: #64748B; margin: 0; font-weight: 500;">Periksa semua barang dan lengkapi alamat pengiriman.</p>
        </div>

        <!-- 3-Step Wizard Indicator -->
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <!-- Step 1 (Active) -->
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="checkout-step-badge active">1</span>
                <span style="font-size: 0.85rem; font-weight: 800; color: #0F172A;">Checkout</span>
            </div>
            <span class="checkout-step-line"></span>

            <!-- Step 2 -->
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="checkout-step-badge inactive">2</span>
                <span style="font-size: 0.85rem; font-weight: 600; color: #94A3B8;">Pembayaran</span>
            </div>
            <span class="checkout-step-line"></span>

            <!-- Step 3 -->
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="checkout-step-badge inactive">3</span>
                <span style="font-size: 0.85rem; font-weight: 600; color: #94A3B8;">Selesai</span>
            </div>
        </div>
    </div>

    <div class="checkout-grid">
        <!-- LEFT COLUMN -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">

            <!-- 1. Alamat Penerima Card -->
            <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 20px; padding: 1.5rem 1.75rem; box-shadow: 0 2px 12px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 0.75rem;">
                            <i class="fa-solid fa-location-dot" style="color: #0F172A; font-size: 1.1rem;"></i>
                            <h2 style="font-size: 1.15rem; font-weight: 800; color: #0F172A; margin: 0;">Alamat penerima</h2>
                        </div>
                        <div id="address-display-text" style="font-weight: 800; font-size: 0.95rem; color: #0F172A; margin-bottom: 0.25rem;">
                            {{ $address }}
                        </div>
                        <div style="font-size: 0.85rem; color: #64748B; font-weight: 500;">
                            nama penerima <span id="recipient-name-text">{{ $recipientName }}</span>
                        </div>
                    </div>

                    <button type="button" onclick="openAddressModal()" 
                            style="background: #FFFFFF; border: 1.5px solid #0F172A; border-radius: 50px; padding: 0.5rem 1.25rem; font-size: 0.82rem; font-weight: 700; color: #0F172A; cursor: pointer; white-space: nowrap; transition: all 0.2s;"
                            onmouseover="this.style.background='#0F172A'; this.style.color='#FFFFFF';"
                            onmouseout="this.style.background='#FFFFFF'; this.style.color='#0F172A';">
                        + Tambah alamat
                    </button>
                </div>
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

            <!-- 3. Pilihan Opsi Pengiriman (Ekspedisi) Card -->
            <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 20px; padding: 1.5rem 1.75rem; box-shadow: 0 2px 12px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                    <div style="display: flex; align-items: center; gap: 0.65rem;">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: #0F172A; color: #22C55E; display: flex; align-items: center; justify-content: center; font-size: 1rem;">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.1rem; font-weight: 800; color: #0F172A; margin: 0;">Pilih Opsi Pengiriman</h3>
                            <p style="font-size: 0.78rem; color: #64748B; margin: 0.15rem 0 0 0;">Pilih kurir ekspedisi mitra Ruang Lemari yang sesuai kebutuhanmu.</p>
                        </div>
                    </div>
                    <span style="font-size: 0.75rem; font-weight: 700; background: #DCFCE7; color: #15803D; padding: 0.2rem 0.65rem; border-radius: 20px;">
                        {{ count($availableCouriers) }} Ekspedisi Aktif
                    </span>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem;" id="courier-grid">
                    @foreach($availableCouriers as $cCode => $c)
                        @php
                            $isSelected = ($selectedCourier['code'] ?? 'jne') === $cCode;
                        @endphp
                        <div class="courier-choice-card {{ $isSelected ? 'selected' : '' }}"
                             id="card-courier-{{ $cCode }}"
                             onclick="selectCourier('{{ $cCode }}', '{{ $c['name'] }}', '{{ $c['service'] }}', {{ $c['cost'] }})"
                             style="display: flex; align-items: flex-start; gap: 0.75rem; padding: 1rem; border-radius: 14px; border: 2px solid {{ $isSelected ? '#0F172A' : '#E2E8F0' }}; background: {{ $isSelected ? '#F8FAFC' : '#FFFFFF' }}; cursor: pointer; transition: all 0.2s;">
                            <input type="radio" name="courier_radio" value="{{ $cCode }}" {{ $isSelected ? 'checked' : '' }} style="margin-top: 0.25rem; accent-color: #0F172A;">
                            <div style="flex: 1;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-weight: 800; font-size: 0.92rem; color: #0F172A;">{{ $c['name'] }}</span>
                                    <span style="font-size: 0.68rem; font-weight: 800; background: rgba(15,23,42,0.06); color: {{ $c['color'] }}; padding: 0.15rem 0.45rem; border-radius: 20px;">
                                        {{ $c['badge'] }}
                                    </span>
                                </div>
                                <div style="font-size: 0.78rem; color: #64748B; margin-top: 0.2rem; font-weight: 500;">
                                    {{ $c['service'] }} • Est. {{ $c['etd'] }}
                                </div>
                                <div style="font-size: 0.95rem; font-weight: 800; color: #0F172A; margin-top: 0.4rem;">
                                    Rp {{ number_format($c['cost'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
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

                <!-- Promo Badge Box + Input Voucher Langsung di Checkout -->
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 0.75rem 1rem; margin-bottom: 0.85rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fa-solid fa-tag" id="checkout-voucher-icon" style="color: {{ $discountAmount > 0 ? '#16A34A' : '#94A3B8' }};"></i>
                        <input type="text" id="checkout-voucher-input" value="{{ $voucherCode }}" placeholder="Masukkan kode voucher" style="flex: 1; border: none; background: transparent; font-size: 0.85rem; font-weight: 700; color: #0F172A; outline: none; text-transform: uppercase;">
                        <button type="button" onclick="applyCheckoutVoucher()" style="background: #0F172A; color: #FFFFFF; border: none; border-radius: 8px; padding: 0.35rem 0.75rem; font-size: 0.75rem; font-weight: 800; cursor: pointer;">
                            Pakai
                        </button>
                    </div>
                    <div id="checkout-voucher-status" style="font-size: 0.78rem; margin-top: 0.45rem; {{ $discountAmount > 0 ? 'color: #16A34A; font-weight: 700;' : 'color: #64748B; font-weight: 500;' }}">
                        @if($discountAmount > 0)
                            Diskon Barang ({{ $voucherCode }}): -Rp {{ number_format($discountAmount, 0, ',', '.') }}
                        @else
                            Tidak ada diskon aktif (khusus harga barang)
                        @endif
                    </div>
                </div>

                <div id="checkout-discounted-subtotal-row" style="display: {{ $discountAmount > 0 ? 'flex' : 'none' }}; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.92rem;">
                    <span style="color: #16A34A; font-weight: 700;">Subtotal Setelah Diskon</span>
                    <span id="summary-discounted-subtotal" style="font-weight: 800; color: #16A34A;">Rp {{ number_format(max(0, $subtotal - $discountAmount), 0, ',', '.') }}</span>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.95rem;">
                    <div>
                        <span style="color: #64748B; font-weight: 500;">Ongkos kirim</span>
                        <div id="summary-courier-name" style="font-size: 0.75rem; color: #16A34A; font-weight: 700;">
                            {{ $shippingCourier }} ({{ $shippingService }})
                        </div>
                    </div>
                    <span id="summary-shipping-fee" style="font-weight: 800; color: #0F172A;">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; font-size: 0.95rem; padding-top: 0.65rem; border-top: 1px dashed #E2E8F0;">
                    <span style="color: #0F172A; font-weight: 700;">Subtotal + Ongkir</span>
                    <span id="summary-subtotal-with-shipping" style="font-weight: 800; color: #0F172A;">Rp {{ number_format(max(0, $subtotal - $discountAmount) + $shippingFee, 0, ',', '.') }}</span>
                </div>

                <div style="border-top: 1.5px solid #E2E8F0; padding-top: 1.25rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: baseline;">
                    <span style="font-size: 1.05rem; font-weight: 700; color: #0F172A;">Total</span>
                    <span id="summary-final-total" style="font-size: 1.35rem; font-weight: 900; color: #0F172A; letter-spacing: -0.5px;">Rp {{ number_format($finalTotal, 0, ',', '.') }}</span>
                </div>

                @php
                    $paymentUrl = route('orders.payment') . '?items=' . urlencode($itemsJson);
                    if (!empty($voucherCode)) {
                        $paymentUrl .= '&voucher_code=' . urlencode($voucherCode);
                    }
                    $paymentUrl .= '&address=' . urlencode($address);
                    $paymentUrl .= '&courier=' . urlencode($selectedCourier['code'] ?? 'jne');
                @endphp

                <a href="{{ $paymentUrl }}" id="btn-proceed-payment" 
                   style="display: block; width: 100%; box-sizing: border-box; background: #000000; color: #FFFFFF; font-weight: 800; font-size: 0.95rem; padding: 0.95rem 1rem; border-radius: 14px; text-decoration: none; text-align: center; transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.15);"
                   onmouseover="this.style.background='#1E293B'; this.style.transform='translateY(-1px)';"
                   onmouseout="this.style.background='#000000'; this.style.transform='translateY(0)';">
                    Pilih metode pembayaran
                </a>

                <p style="font-size: 0.75rem; color: #94A3B8; text-align: center; margin: 0.85rem 0 0 0; line-height: 1.4;">
                    Tambahkan alamat penerima sebelum melanjutkan ke pembayaran.
                </p>
            </div>

            <!-- Pembayaran di Langkah Berikutnya Info Card -->
            <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 20px; padding: 1.25rem 1.5rem; display: flex; align-items: flex-start; gap: 0.85rem;">
                <i class="fa-regular fa-credit-card" style="font-size: 1.15rem; color: #0F172A; margin-top: 0.15rem;"></i>
                <div>
                    <h4 style="font-size: 0.9rem; font-weight: 800; color: #0F172A; margin: 0 0 0.2rem 0;">Pembayaran di langkah berikutnya</h4>
                    <p style="font-size: 0.78rem; color: #64748B; margin: 0; line-height: 1.4;">Pilih transfer bank, dompet digital, atau QRIS sesuai kebutuhanmu.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom Footnote -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2.5rem; font-size: 0.8rem; color: #94A3B8; font-weight: 500; flex-wrap: wrap; gap: 0.5rem;">
        <span>{{ $totalItemsCount }} barang · {{ $storeCount }} toko · Semua kuantitas 1</span>
        <span>Contoh tampilan checkout — bukan transaksi nyata</span>
    </div>

</div>

<!-- Modal Edit / Tambah Alamat -->
<div id="address-modal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 9999; align-items: center; justify-content: center; padding: 1rem;">
    <div style="background: #FFFFFF; border-radius: 20px; max-width: 500px; width: 100%; padding: 2rem; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.2rem; font-weight: 800; color: #0F172A; margin: 0;">Ubah Alamat Penerima</h3>
            <button type="button" onclick="closeAddressModal()" style="background: none; border: none; font-size: 1.25rem; color: #64748B; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #0F172A; margin-bottom: 0.4rem;">Nama Penerima</label>
            <input type="text" id="modal-recipient-input" value="{{ $recipientName }}" style="width: 100%; box-sizing: border-box; border: 1.5px solid #CBD5E1; border-radius: 10px; padding: 0.75rem 1rem; font-size: 0.9rem; font-weight: 600; outline: none;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #0F172A; margin-bottom: 0.4rem;">Alamat Lengkap</label>
            <textarea id="modal-address-input" rows="3" style="width: 100%; box-sizing: border-box; border: 1.5px solid #CBD5E1; border-radius: 10px; padding: 0.75rem 1rem; font-size: 0.9rem; font-weight: 600; outline: none; font-family: inherit;">{{ $address }}</textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
            <button type="button" onclick="closeAddressModal()" style="background: #F1F5F9; border: none; border-radius: 10px; padding: 0.7rem 1.25rem; font-weight: 700; font-size: 0.85rem; color: #475569; cursor: pointer;">Batal</button>
            <button type="button" onclick="saveAddressFromModal()" style="background: #000000; border: none; border-radius: 10px; padding: 0.7rem 1.5rem; font-weight: 800; font-size: 0.85rem; color: #FFFFFF; cursor: pointer;">Simpan Alamat</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openAddressModal() {
        document.getElementById('address-modal').style.display = 'flex';
    }

    function closeAddressModal() {
        document.getElementById('address-modal').style.display = 'none';
    }

    function saveAddressFromModal() {
        const newName = document.getElementById('modal-recipient-input').value.trim();
        const newAddress = document.getElementById('modal-address-input').value.trim();

        if (!newAddress) {
            alert('Alamat tidak boleh kosong.');
            return;
        }

        document.getElementById('address-display-text').innerText = newAddress;
        if (newName) {
            document.getElementById('recipient-name-text').innerText = newName;
        }

        // Update link to payment
        const btn = document.getElementById('btn-proceed-payment');
        let currentUrl = new URL(btn.href, window.location.origin);
        currentUrl.searchParams.set('address', newAddress);
        btn.href = currentUrl.toString();

        closeAddressModal();
    }

    let subtotalValue = {{ (float) $subtotal }};
    let discountValue = {{ (float) $discountAmount }};
    let currentShippingCost = {{ (float) $shippingFee }};
    let selectedCourierCode = '{{ $selectedCourier['code'] ?? 'jne' }}';
    const checkoutProductIds = @json(array_values(array_map(fn ($p) => $p->id, $products)));
    const checkoutSellerIds = @json(array_values(array_filter(array_unique(array_map(fn ($p) => $p->user_id, $products)))));

    function recalculateCheckoutSummary() {
        const effectiveDiscount = Math.min(discountValue, subtotalValue);
        const discountedSubtotal = Math.max(0, subtotalValue - effectiveDiscount);
        const newTotal = discountedSubtotal + currentShippingCost;

        const discountedRow = document.getElementById('checkout-discounted-subtotal-row');
        const discountedEl = document.getElementById('summary-discounted-subtotal');
        if (discountedRow && discountedEl) {
            if (effectiveDiscount > 0) {
                discountedRow.style.display = 'flex';
                discountedEl.innerText = 'Rp ' + discountedSubtotal.toLocaleString('id-ID');
            } else {
                discountedRow.style.display = 'none';
            }
        }

        const subtotalWithShippingEl = document.getElementById('summary-subtotal-with-shipping');
        if (subtotalWithShippingEl) {
            subtotalWithShippingEl.innerText = 'Rp ' + newTotal.toLocaleString('id-ID');
        }

        document.getElementById('summary-final-total').innerText = 'Rp ' + newTotal.toLocaleString('id-ID');
    }

    function applyCheckoutVoucher() {
        const input = document.getElementById('checkout-voucher-input');
        const statusEl = document.getElementById('checkout-voucher-status');
        const iconEl = document.getElementById('checkout-voucher-icon');
        const code = input ? input.value.trim() : '';

        if (!code) {
            discountValue = 0;
            statusEl.style.color = '#64748B';
            statusEl.innerText = 'Tidak ada diskon aktif (khusus harga barang)';
            if (iconEl) iconEl.style.color = '#94A3B8';
            recalculateCheckoutSummary();

            const btn = document.getElementById('btn-proceed-payment');
            let currentUrl = new URL(btn.href, window.location.origin);
            currentUrl.searchParams.delete('voucher_code');
            btn.href = currentUrl.toString();
            return;
        }

        fetch("{{ route('api.vouchers.check') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                code: code,
                subtotal: subtotalValue,
                seller_ids: checkoutSellerIds,
                product_ids: checkoutProductIds
            })
        })
        .then(r => r.json())
        .then(res => {
            const data = res.data || res;
            const btn = document.getElementById('btn-proceed-payment');
            let currentUrl = new URL(btn.href, window.location.origin);

            if (data.success) {
                discountValue = Math.min(Number(data.discount_amount || 0), subtotalValue);
                statusEl.style.color = '#16A34A';
                statusEl.style.fontWeight = '700';
                statusEl.innerText = 'Diskon Barang (' + data.code + '): -Rp ' + discountValue.toLocaleString('id-ID');
                if (iconEl) iconEl.style.color = '#16A34A';
                currentUrl.searchParams.set('voucher_code', data.code);
            } else {
                discountValue = 0;
                statusEl.style.color = '#EF4444';
                statusEl.style.fontWeight = '700';
                statusEl.innerText = data.message || 'Kode voucher tidak valid.';
                if (iconEl) iconEl.style.color = '#EF4444';
                currentUrl.searchParams.delete('voucher_code');
            }

            btn.href = currentUrl.toString();
            recalculateCheckoutSummary();
        })
        .catch(() => {
            statusEl.style.color = '#EF4444';
            statusEl.innerText = 'Gagal memverifikasi kode voucher.';
        });
    }

    function selectCourier(code, name, service, cost) {
        selectedCourierCode = code;
        currentShippingCost = Number(cost);

        // Update cards style
        document.querySelectorAll('.courier-choice-card').forEach(card => {
            card.style.borderColor = '#E2E8F0';
            card.style.background = '#FFFFFF';
            const radio = card.querySelector('input[type="radio"]');
            if (radio) radio.checked = false;
        });

        const activeCard = document.getElementById('card-courier-' + code);
        if (activeCard) {
            activeCard.style.borderColor = '#0F172A';
            activeCard.style.background = '#F8FAFC';
            const radio = activeCard.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }

        // Update display text
        document.getElementById('summary-courier-name').innerText = name + ' (' + service + ')';
        document.getElementById('summary-shipping-fee').innerText = 'Rp ' + currentShippingCost.toLocaleString('id-ID');

        recalculateCheckoutSummary();

        // Update button URL
        const btn = document.getElementById('btn-proceed-payment');
        let currentUrl = new URL(btn.href, window.location.origin);
        currentUrl.searchParams.set('courier', code);
        btn.href = currentUrl.toString();
    }
</script>
@endpush
@endsection
