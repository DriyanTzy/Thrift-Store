@extends('layouts.app')

@push('styles')
<style>
    .tracking-container {
        max-width: 900px;
        margin: 0 auto;
        padding-bottom: 4rem;
    }

    /* Stepper */
    .tracking-stepper {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin: 2.5rem 0;
    }

    .tracking-stepper::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 20px;
        right: 20px;
        height: 3px;
        background: #E2E8F0;
        z-index: 1;
    }

    .stepper-step {
        position: relative;
        z-index: 2;
        text-align: center;
        flex: 1;
    }

    .stepper-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 3px solid #CBD5E1;
        color: #94A3B8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        margin-bottom: 0.6rem;
        transition: all 0.3s;
    }

    .stepper-step.completed .stepper-icon {
        background: #0F172A;
        border-color: #0F172A;
        color: #22C55E;
    }

    .stepper-step.active .stepper-icon {
        background: #22C55E;
        border-color: #0F172A;
        color: #0F172A;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.25);
    }

    .stepper-step.cancelled .stepper-icon {
        background: #EF4444;
        border-color: #EF4444;
        color: #FFFFFF;
    }

    .stepper-title {
        font-size: 0.78rem;
        font-weight: 700;
        color: #64748B;
        line-height: 1.3;
    }

    .stepper-step.active .stepper-title,
    .stepper-step.completed .stepper-title {
        color: #0F172A;
        font-weight: 800;
    }

    /* Timeline */
    .timeline-item {
        display: flex;
        gap: 1.5rem;
        position: relative;
        padding-bottom: 2rem;
    }

    .timeline-item:not(:last-child)::before {
        content: '';
        position: absolute;
        left: 17px;
        top: 36px;
        bottom: 0;
        width: 2px;
        background: #E2E8F0;
    }

    .timeline-badge {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #F1F5F9;
        border: 2px solid #CBD5E1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        color: #64748B;
        flex-shrink: 0;
        z-index: 2;
    }

    .timeline-item.active .timeline-badge {
        background: #DCFCE7;
        border-color: #22C55E;
        color: #166534;
    }

    .timeline-card {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 1.15rem 1.35rem;
        flex: 1;
    }
</style>
@endpush

@section('content')
<div class="tracking-container">

    <!-- Top Breadcrumb & Navigation -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <a href="{{ route('orders.history') }}" style="display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.88rem; font-weight: 700; color: #64748B; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#0F172A'" onmouseout="this.style.color='#64748B'">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Riwayat Pesanan
        </a>
        <div style="display: flex; gap: 0.6rem;">
            <a href="{{ route('orders.receipt', $order->order_number) }}" target="_blank" style="display: inline-flex; align-items: center; gap: 0.4rem; background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #0F172A; font-size: 0.82rem; font-weight: 800; padding: 0.5rem 1rem; border-radius: 10px; text-decoration: none;">
                <i class="fa-solid fa-file-invoice"></i> Nota Resmi
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #DCFCE7; border: 1.5px solid #86EFAC; color: #166534; padding: 1rem 1.25rem; border-radius: 14px; font-size: 0.9rem; font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.65rem;">
            <i class="fa-solid fa-circle-check" style="font-size: 1.2rem;"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div style="background: #FEE2E2; border: 1.5px solid #FCA5A5; color: #991B1B; padding: 1rem 1.25rem; border-radius: 14px; font-size: 0.9rem; font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.65rem;">
            <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.2rem;"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Main Tracking Info Card -->
    <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 24px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 1.75rem;">
        
        <!-- Order Header Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1.25rem; padding-bottom: 1.5rem; border-bottom: 1.5px solid #E2E8F0;">
            <div>
                <div style="display: inline-flex; align-items: center; gap: 0.45rem; background: #0F172A; color: #4ADE80; font-size: 0.72rem; font-weight: 800; padding: 0.25rem 0.7rem; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.5rem;">
                    <i class="fa-solid fa-truck-fast"></i> {{ $order->shipping_courier ?: 'JNE Express' }}
                </div>
                <h1 style="font-size: 1.5rem; font-weight: 900; color: #0F172A; margin: 0 0 0.35rem 0; letter-spacing: -0.3px;">
                    Lacak Pesanan #{{ $order->order_number }}
                </h1>
                <p style="font-size: 0.85rem; color: #64748B; margin: 0; font-weight: 500;">
                    Layanan: <strong>{{ $order->shipping_service ?: 'Reguler' }}</strong> • Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB
                </p>
            </div>

            <!-- Resi Display Box -->
            <div style="background: #F8FAFC; border: 1.5px solid #CBD5E1; border-radius: 14px; padding: 0.85rem 1.25rem; text-align: right; min-width: 240px;">
                <div style="font-size: 0.72rem; color: #64748B; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Nomor Resi Pengiriman</div>
                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem; margin-top: 0.25rem;">
                    <span id="trackingNumberText" style="font-family: monospace; font-size: 1.05rem; font-weight: 900; color: #0F172A;">
                        {{ $order->tracking_number ?: 'Menunggu Penugasan' }}
                    </span>
                    @if($order->tracking_number)
                        <button type="button" onclick="copyResi()" title="Salin nomor resi" style="background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0.25rem 0.5rem; font-size: 0.75rem; cursor: pointer; color: #475569; transition: all 0.2s;">
                            <i class="fa-regular fa-copy"></i>
                        </button>
                    @endif
                </div>
                <div id="copiedNotice" style="display: none; font-size: 0.68rem; color: #16A34A; font-weight: 700; margin-top: 0.2rem;">Resi tersalin ke clipboard!</div>
            </div>
        </div>

        @php
            $shipSt = $order->shipping_status ?? 'pending';
            $isPaid = $order->payment_status === \App\Enums\PaymentStatus::Paid || $order->order_status === \App\Enums\OrderStatus::Completed;
            $isCancelled = $order->order_status === \App\Enums\OrderStatus::Cancelled || $shipSt === 'cancelled';

            $stepIndex = match($shipSt) {
                'cancelled' => -1,
                'pending' => $isPaid ? 2 : 1,
                'processing' => 3,
                'shipped' => 4,
                'in_transit' => 5,
                'out_for_delivery' => 6,
                'delivered', 'completed' => 7,
                default => 2,
            };
        @endphp

        <!-- 7-Step Progress Stepper -->
        @if($isCancelled)
            <div style="margin: 2rem 0; background: #FEF2F2; border: 1.5px solid #FCA5A5; border-radius: 16px; padding: 1.25rem; display: flex; align-items: center; gap: 1rem;">
                <div style="width: 48px; height: 48px; border-radius: 50%; background: #EF4444; color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 1.35rem; flex-shrink: 0;">
                    <i class="fa-solid fa-xmark"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.05rem; font-weight: 800; color: #991B1B; margin: 0 0 0.2rem 0;">Pesanan / Pengiriman Dibatalkan</h3>
                    <p style="font-size: 0.82rem; color: #B91C1C; margin: 0;">Pesanan ini telah dibatalkan. Pengiriman dihentikan dan stok barang telah dikembalikan.</p>
                </div>
            </div>
        @else
            <div class="tracking-stepper">
                <!-- 1. Dibuat -->
                <div class="stepper-step {{ $stepIndex >= 1 ? ($stepIndex === 1 ? 'active' : 'completed') : '' }}">
                    <div class="stepper-icon"><i class="fa-solid fa-receipt"></i></div>
                    <div class="stepper-title">Pesanan Dibuat</div>
                </div>

                <!-- 2. Dibayar -->
                <div class="stepper-step {{ $stepIndex >= 2 ? ($stepIndex === 2 ? 'active' : 'completed') : '' }}">
                    <div class="stepper-icon"><i class="fa-solid fa-credit-card"></i></div>
                    <div class="stepper-title">Pembayaran Lunas</div>
                </div>

                <!-- 3. Dikemas -->
                <div class="stepper-step {{ $stepIndex >= 3 ? ($stepIndex === 3 ? 'active' : 'completed') : '' }}">
                    <div class="stepper-icon"><i class="fa-solid fa-box-open"></i></div>
                    <div class="stepper-title">Dikemas Penjual</div>
                </div>

                <!-- 4. Diserahkan -->
                <div class="stepper-step {{ $stepIndex >= 4 ? ($stepIndex === 4 ? 'active' : 'completed') : '' }}">
                    <div class="stepper-icon"><i class="fa-solid fa-handshake"></i></div>
                    <div class="stepper-title">Diterima Ekspedisi</div>
                </div>

                <!-- 5. Transit -->
                <div class="stepper-step {{ $stepIndex >= 5 ? ($stepIndex === 5 ? 'active' : 'completed') : '' }}">
                    <div class="stepper-icon"><i class="fa-solid fa-truck"></i></div>
                    <div class="stepper-title">Dalam Perjalanan</div>
                </div>

                <!-- 6. Diantar -->
                <div class="stepper-step {{ $stepIndex >= 6 ? ($stepIndex === 6 ? 'active' : 'completed') : '' }}">
                    <div class="stepper-icon"><i class="fa-solid fa-motorcycle"></i></div>
                    <div class="stepper-title">Sedang Diantar</div>
                </div>

                <!-- 7. Selesai -->
                <div class="stepper-step {{ $stepIndex >= 7 ? 'completed' : '' }}">
                    <div class="stepper-icon"><i class="fa-solid fa-house-circle-check"></i></div>
                    <div class="stepper-title">Selesai / Diterima</div>
                </div>
            </div>
        @endif

        <!-- Delivery Destination Banner -->
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 16px; padding: 1.25rem 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: flex-start; gap: 0.85rem;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #0F172A; color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: #64748B; font-weight: 700; text-transform: uppercase;">Tujuan Pengiriman</div>
                    <div style="font-size: 0.95rem; font-weight: 800; color: #0F172A; margin-top: 0.15rem;">
                        {{ $order->recipient_name ?: ($order->user->name ?? 'Pembeli') }}
                    </div>
                    <div style="font-size: 0.82rem; color: #475569; margin-top: 0.2rem; line-height: 1.4;">
                        {{ $order->shipping_address ?: 'Alamat tidak dicantumkan' }}
                    </div>
                </div>
            </div>

            <!-- Customer Confirm Actions -->
            <div style="display: flex; gap: 0.65rem; align-items: center;">
                @if(in_array($shipSt, ['shipped', 'in_transit', 'out_for_delivery', 'delivered']) && $order->order_status !== \App\Enums\OrderStatus::Completed)
                    <form action="{{ route('orders.confirm_received', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin paket telah diterima dengan baik? Transaksi akan diselesaikan.')" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: #22C55E; color: #0F172A; font-weight: 800; font-size: 0.85rem; padding: 0.75rem 1.25rem; border: none; border-radius: 12px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; box-shadow: 0 4px 12px rgba(34,197,94,0.25); transition: all 0.2s;" onmouseover="this.style.background='#16A34A'; this.style.color='#FFFFFF'" onmouseout="this.style.background='#22C55E'; this.style.color='#0F172A'">
                            <i class="fa-solid fa-circle-check"></i> Konfirmasi Pesanan Diterima
                        </button>
                    </form>
                @elseif($order->canBeCancelled())
                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan ke toko.')" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: #FEE2E2; color: #B91C1C; font-weight: 800; font-size: 0.82rem; padding: 0.65rem 1.15rem; border: 1px solid #FCA5A5; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem;">
                            <i class="fa-solid fa-ban"></i> Batalkan Pesanan
                        </button>
                    </form>
                @endif
            </div>
        </div>

    </div>

    <!-- Live Tracking Timeline Section -->
    <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 24px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 900; color: #0F172A; margin: 0 0 0.25rem 0;">Riwayat & Laporan Ekspedisi</h2>
                <p style="font-size: 0.82rem; color: #64748B; margin: 0;">Catatan perjalanan paket dari loket asal hingga penerima.</p>
            </div>
            <span style="font-size: 0.75rem; font-weight: 800; background: #F1F5F9; color: #475569; padding: 0.3rem 0.75rem; border-radius: 20px;">
                {{ $order->trackings->count() }} Peristiwa Tercatat
            </span>
        </div>

        @if($order->trackings->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem; color: #94A3B8;">
                <i class="fa-solid fa-truck-ramp-box" style="font-size: 2.5rem; margin-bottom: 0.75rem; color: #CBD5E1;"></i>
                <h4 style="font-size: 1rem; font-weight: 700; color: #475569; margin: 0 0 0.25rem 0;">Belum Ada Riwayat Pelacakan</h4>
                <p style="font-size: 0.82rem; margin: 0;">Informasi perjalanan kurir akan muncul di sini segera setelah pesanan diproses.</p>
            </div>
        @else
            <div style="padding-left: 0.5rem;">
                @foreach($order->trackings->sortByDesc('created_at') as $idx => $event)
                    @php
                        $isLatest = ($idx === 0);
                        $iconClass = match($event->status) {
                            'order_created' => 'fa-receipt',
                            'payment_confirmed' => 'fa-credit-card',
                            'processing' => 'fa-box',
                            'shipped', 'picked_up' => 'fa-handshake',
                            'in_transit' => 'fa-truck',
                            'out_for_delivery' => 'fa-motorcycle',
                            'delivered', 'completed' => 'fa-circle-check',
                            'cancelled' => 'fa-ban',
                            default => 'fa-location-dot',
                        };
                    @endphp
                    <div class="timeline-item {{ $isLatest ? 'active' : '' }}">
                        <div class="timeline-badge">
                            <i class="fa-solid {{ $iconClass }}"></i>
                        </div>
                        <div class="timeline-card" style="{{ $isLatest ? 'border-color: #86EFAC; background: #F0FDF4;' : '' }}">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 0.5rem;">
                                <div>
                                    <h4 style="font-size: 0.95rem; font-weight: 800; color: {{ $isLatest ? '#15803D' : '#0F172A' }}; margin: 0 0 0.2rem 0;">
                                        {{ $event->title }}
                                    </h4>
                                    <div style="font-size: 0.78rem; font-weight: 600; color: #64748B; display: flex; align-items: center; gap: 0.4rem;">
                                        <span><i class="fa-solid fa-building"></i> {{ $event->location ?: ($order->shipping_courier . ' Hub') }}</span>
                                        <span>•</span>
                                        <span>Petugas: <strong>{{ $event->actor ?: 'Ekspedisi' }}</strong></span>
                                    </div>
                                </div>
                                <div style="font-size: 0.75rem; font-weight: 700; color: #64748B;">
                                    {{ $event->created_at->format('d M Y, H:i') }} WIB
                                </div>
                            </div>

                            @if($event->description)
                                <p style="font-size: 0.85rem; color: #334155; margin: 0.65rem 0 0 0; line-height: 1.45;">
                                    {{ $event->description }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

@push('scripts')
<script>
    function copyResi() {
        const text = document.getElementById('trackingNumberText').innerText.trim();
        navigator.clipboard.writeText(text).then(() => {
            const notice = document.getElementById('copiedNotice');
            if (notice) {
                notice.style.display = 'block';
                setTimeout(() => {
                    notice.style.display = 'none';
                }, 3000);
            }
        });
    }
</script>
@endpush
@endsection
