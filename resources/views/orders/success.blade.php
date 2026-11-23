@extends('layouts.app')

@push('styles')
<style>
    .success-container {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 3rem;
    }

    .success-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 2rem;
        align-items: flex-start;
    }

    @media (max-width: 992px) {
        .success-grid {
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
<div class="success-container">

    <!-- Top Header & Step Indicator -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; margin: 0 0 0.25rem 0; letter-spacing: -0.5px;">Pembayaran Berhasil</h1>
            <p style="font-size: 0.9rem; color: #64748B; margin: 0; font-weight: 500;">Konfirmasi pembayaran untuk seluruh pesananmu.</p>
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

            <!-- Step 2 (Completed) -->
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="checkout-step-badge completed">
                    <i class="fa-solid fa-check" style="font-size: 0.7rem;"></i>
                </span>
                <span style="font-size: 0.85rem; font-weight: 600; color: #0F172A;">Pembayaran</span>
            </div>
            <span class="checkout-step-line"></span>

            <!-- Step 3 (Active) -->
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="checkout-step-badge active">3</span>
                <span style="font-size: 0.85rem; font-weight: 800; color: #0F172A;">Selesai</span>
            </div>
        </div>
    </div>

    <div class="success-grid">
        <!-- LEFT COLUMN -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">

            <!-- 1. Top Confirmation Card -->
            <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 20px; padding: 1.75rem; box-shadow: 0 2px 12px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 46px; height: 46px; border-radius: 50%; background: #000000; color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0;">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0 0 0.2rem 0;">Pembayaran berhasil dikonfirmasi</h2>
                            <p style="font-size: 0.85rem; color: #64748B; margin: 0; font-weight: 500;">
                                {{ $totalItemsCount }} barang dari {{ $storeCount }} toko tercantum dalam pesanan ini.
                            </p>
                        </div>
                    </div>

                    <span style="border: 1px solid #CBD5E1; background: #F8FAFC; border-radius: 8px; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 700; color: #475569; white-space: nowrap;">
                        Simulasi
                    </span>
                </div>

                <div style="border-top: 1px solid #E2E8F0; margin: 1.5rem 0 1.25rem 0;"></div>

                <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <div style="font-size: 0.8rem; color: #64748B; font-weight: 500; margin-bottom: 0.25rem;">Total pembayaran</div>
                        <div style="font-size: 1.75rem; font-weight: 900; color: #0F172A; letter-spacing: -0.5px;">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div style="text-align: right;">
                        <div style="font-size: 0.8rem; color: #64748B; font-weight: 500; margin-bottom: 0.25rem;">Dibayar dengan</div>
                        <div style="font-size: 1.05rem; font-weight: 800; color: #0F172A;">
                            {{ $paymentMethodName }}
                        </div>
                    </div>
                </div>

                <p style="font-size: 0.78rem; color: #94A3B8; margin: 1.25rem 0 0 0; line-height: 1.4;">
                    Ini adalah contoh keadaan pembayaran berhasil, bukan bukti transaksi nyata. Tidak ada dana yang dipindahkan.
                </p>
            </div>

            <!-- 2. Pesanan Kamu Card -->
            <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 20px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.02);">
                <div style="padding: 1.5rem 1.75rem 1rem 1.75rem; display: flex; justify-content: space-between; align-items: center;">
                    <h2 style="font-size: 1.15rem; font-weight: 800; color: #0F172A; margin: 0;">Pesanan kamu</h2>
                    <span style="font-size: 0.85rem; color: #64748B; font-weight: 500;">{{ $totalItemsCount }} barang dari {{ $storeCount }} toko</span>
                </div>

                <!-- Stores & Items -->
                @foreach($groupedItems as $storeName => $items)
                    <!-- Store Header Bar -->
                    <div style="background: #E5E7EB; padding: 0.65rem 1.75rem; font-weight: 700; font-size: 0.9rem; color: #0F172A;">
                        {{ $storeName }}
                    </div>

                    <!-- Store Items -->
                    @foreach($items as $idx => $it)
                        @php
                            $p = $it->product;
                            $photo = null;
                            if ($p) {
                                if ($p->images && $p->images->count() > 0) {
                                    $photo = asset('storage/' . $p->images->first()->image_path);
                                } elseif ($p->image) {
                                    $photo = asset('storage/' . $p->image);
                                }
                            }
                            $borderBottom = ($idx === count($items) - 1) ? '' : 'border-bottom: 1px solid #E2E8F0;';
                        @endphp
                        <div style="padding: 1.25rem 1.75rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; {{ $borderBottom }}">
                            <div style="display: flex; align-items: center; gap: 1.25rem; flex: 1; min-width: 0;">
                                <!-- Thumbnail -->
                                <div style="width: 64px; height: 64px; border: 1.5px solid #E2E8F0; border-radius: 14px; background: #F8FAFC; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 4px; flex-shrink: 0;">
                                    @if($photo)
                                        <img src="{{ $photo }}" alt="{{ $it->product_name }}" style="width: 100%; height: 100%; object-fit: contain;">
                                    @else
                                        <i class="fa-solid fa-shirt" style="font-size: 1.4rem; color: #64748B;"></i>
                                    @endif
                                </div>

                                <!-- Info -->
                                <div style="min-width: 0;">
                                    <div style="font-weight: 800; font-size: 0.95rem; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $it->product_name }}
                                    </div>
                                    <div style="font-size: 0.78rem; color: #C2410C; font-weight: 600; margin-top: 0.2rem;">
                                        {{ $p->category->name ?? 'Thrifting Apparel' }} / {{ $p->badge ?? 'Original' }}
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 3rem; text-align: right;">
                                <span style="font-size: 0.85rem; color: #64748B; font-weight: 500;">{{ $it->quantity }} barang</span>
                                <span style="font-size: 1.05rem; font-weight: 800; color: #0F172A; min-width: 120px; letter-spacing: -0.3px;">
                                    Rp {{ number_format($it->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>

            <!-- Package Info Note -->
            <div style="display: flex; align-items: center; gap: 0.6rem; font-size: 0.85rem; color: #64748B; font-weight: 500;">
                <i class="fa-solid fa-box-open" style="color: #0F172A;"></i>
                <span>Rincian barang dan pengiriman dapat dilihat di halaman pesanan.</span>
            </div>

        </div>

        <!-- RIGHT COLUMN: Rincian Pembayaran Card -->
        <div style="display: flex; flex-direction: column; gap: 1.25rem;">

            <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 24px; padding: 2rem; box-shadow: 0 4px 25px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 1.5rem;">
                    <i class="fa-regular fa-file-lines" style="font-size: 1.15rem; color: #0F172A;"></i>
                    <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.3px;">Rincian Pembayaran</h2>
                </div>

                <!-- Status Pembayaran -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; font-size: 0.9rem;">
                    <span style="color: #64748B; font-weight: 500;">Status pembayaran</span>
                    <span style="background: #F1F5F9; color: #0F172A; font-weight: 800; padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.82rem;">Berhasil</span>
                </div>

                <!-- Nomor Pesanan -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.9rem;">
                    <span style="color: #64748B; font-weight: 500;">Nomor pesanan</span>
                    <span style="font-weight: 800; color: #0F172A; font-family: monospace;">[{{ $order->order_number }}]</span>
                </div>

                <!-- Waktu Pembayaran -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.9rem;">
                    <span style="color: #64748B; font-weight: 500;">Waktu pembayaran</span>
                    <span style="font-weight: 800; color: #0F172A;">[{{ $order->created_at->format('H:i') }}]</span>
                </div>

                <!-- Metode Pembayaran -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; font-size: 0.9rem;">
                    <span style="color: #64748B; font-weight: 500;">Metode pembayaran</span>
                    <span style="font-weight: 800; color: #0F172A;">{{ $paymentMethodName }}</span>
                </div>

                <div style="border-top: 1px solid #E2E8F0; margin: 1.25rem 0;"></div>

                <!-- Subtotal -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.9rem;">
                    <span style="color: #64748B; font-weight: 500;">Subtotal ({{ $totalItemsCount }} barang)</span>
                    <span style="font-weight: 800; color: #0F172A;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <!-- Ongkos kirim -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.9rem;">
                    <span style="color: #64748B; font-weight: 500;">Ongkos kirim</span>
                    <span style="font-weight: 800; color: #0F172A;">Rp {{ number_format($shippingFee, 0, ',', '.') }}</span>
                </div>

                <!-- Diskon -->
                <div style="margin-bottom: 1.25rem; font-size: 0.85rem;">
                    @if($order->discount_amount > 0)
                        <div style="display: flex; justify-content: space-between; align-items: center; color: #16A34A; font-weight: 700;">
                            <span>Diskon ({{ $order->voucher_code }})</span>
                            <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @else
                        <span style="color: #64748B; font-weight: 500;">Tidak ada diskon aktif</span>
                    @endif
                </div>

                <div style="border-top: 1.5px solid #E2E8F0; padding-top: 1.25rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: baseline;">
                    <span style="font-size: 1.05rem; font-weight: 700; color: #0F172A;">Total</span>
                    <span style="font-size: 1.35rem; font-weight: 900; color: #0F172A; letter-spacing: -0.5px;">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <a href="{{ route('orders.receipt', $order->order_number) }}" 
                       style="display: block; width: 100%; box-sizing: border-box; background: #000000; color: #FFFFFF; font-weight: 800; font-size: 0.95rem; padding: 0.85rem 1rem; border-radius: 12px; text-decoration: none; text-align: center; transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.15);"
                       onmouseover="this.style.background='#1E293B'; this.style.transform='translateY(-1px)';"
                       onmouseout="this.style.background='#000000'; this.style.transform='translateY(0)';">
                        Lihat pesanan
                    </a>

                    <a href="{{ route('products.index') }}" 
                       style="display: block; width: 100%; box-sizing: border-box; background: #FFFFFF; color: #0F172A; border: 1.5px solid #E2E8F0; font-weight: 800; font-size: 0.95rem; padding: 0.85rem 1rem; border-radius: 12px; text-decoration: none; text-align: center; transition: all 0.2s;"
                       onmouseover="this.style.background='#F8FAFC'; this.style.borderColor='#0F172A';"
                       onmouseout="this.style.background='#FFFFFF'; this.style.borderColor='#E2E8F0';">
                        Kembali belanja
                    </a>
                </div>

                <p style="font-size: 0.75rem; color: #94A3B8; text-align: center; margin: 1rem 0 0 0; line-height: 1.4;">
                    Tanda terima contoh untuk kebutuhan desain. Tidak berlaku sebagai bukti pembayaran.
                </p>
            </div>

        </div>
    </div>

    <!-- Bottom Footnote -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2.5rem; font-size: 0.8rem; color: #94A3B8; font-weight: 500; flex-wrap: wrap; gap: 0.5rem;">
        <span>{{ $totalItemsCount }} barang · {{ $storeCount }} toko · Semua kuantitas 1</span>
        <span>Contoh tampilan checkout — bukan transaksi nyata</span>
    </div>

</div>
@endsection
