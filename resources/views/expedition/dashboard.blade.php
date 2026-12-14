@extends('layouts.expedition')

@push('styles')
<style>
    .expedition-container {
        max-width: 1240px;
        margin: 0 auto;
        padding-bottom: 4rem;
    }

    .stat-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 18px;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        display: flex;
        align-items: center;
        gap: 1.15rem;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .courier-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.15rem;
        border-radius: 12px;
        font-size: 0.82rem;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s;
        border: 1.5px solid transparent;
    }

    .courier-tab-btn.active {
        background: #0F172A;
        color: #FFFFFF;
        border-color: #0F172A;
        box-shadow: 0 4px 12px rgba(15,23,42,0.15);
    }

    .courier-tab-btn.inactive {
        background: #FFFFFF;
        color: #475569;
        border-color: #CBD5E1;
    }

    .courier-tab-btn.inactive:hover {
        background: #F8FAFC;
        border-color: #94A3B8;
        color: #0F172A;
    }

    .table-order-row:hover {
        background: #F8FAFC;
    }
</style>
@endpush

@section('content')
<div class="expedition-container">

    <!-- Top Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <div style="display: inline-flex; align-items: center; gap: 0.45rem; background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; font-size: 0.72rem; font-weight: 800; padding: 0.25rem 0.7rem; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.5rem;">
                <i class="fa-solid fa-truck-ramp-box"></i> Ekspedisi Partner Ruang Lemari
            </div>
            <h1 style="font-size: 2rem; font-weight: 900; color: #0F172A; margin: 0 0 0.35rem 0; letter-spacing: -0.5px;">
                Portal Ekspedisi & Manajemen Pengiriman
            </h1>
            <p style="font-size: 0.9rem; color: #64748B; margin: 0; font-weight: 500;">
                Kelola status paket, nomor resi pengiriman, serta konfirmasi paket selesai diantar atau dibatalkan.
            </p>
        </div>

        <!-- Active Officer Info & Fast Login -->
        <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 16px; padding: 0.85rem 1.25rem; display: flex; align-items: center; gap: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
            <div style="width: 42px; height: 42px; border-radius: 10px; background: #0F172A; color: #22C55E; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <div>
                <div style="font-size: 0.7rem; color: #64748B; font-weight: 700; text-transform: uppercase;">Petugas Ekspedisi Aktif</div>
                <div style="font-size: 0.9rem; font-weight: 800; color: #0F172A;">
                    {{ Auth::guard('expedition')->check() ? Auth::guard('expedition')->user()->name : 'Mode Pengawas Ekspedisi' }}
                </div>
                <div style="font-size: 0.75rem; color: #2563EB; font-weight: 600;">
                    {{ Auth::guard('expedition')->check() ? Auth::guard('expedition')->user()->email : 'Pilih Akun Kurir Mitra di Bawah' }}
                </div>
            </div>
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

    <!-- Brand Ekspedisi Aktif & Pencarian Resi -->
    <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 20px; padding: 1.25rem 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; align-items: center; gap: 0.85rem;">
            @if($selectedCourier)
                <div style="width: 46px; height: 46px; border-radius: 12px; background: #0F172A; color: #4ADE80; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                    <i class="fa-solid {{ $selectedCourier['icon'] }}"></i>
                </div>
                <div>
                    <div style="font-size: 0.72rem; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.5px;">Brand Ekspedisi Terkunci</div>
                    <div style="font-size: 1.05rem; font-weight: 900; color: #0F172A;">
                        {{ $selectedCourier['name'] }}
                        <span style="font-size: 0.72rem; font-weight: 700; background: #DCFCE7; color: #15803D; padding: 0.15rem 0.55rem; border-radius: 20px; margin-left: 0.35rem;">
                            <i class="fa-solid fa-lock"></i> Khusus Paket {{ $selectedCourier['name'] }}
                        </span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Form Cari Resi / No Pesanan / Penerima -->
        <form action="{{ route('expedition.dashboard') }}" method="GET" style="display: flex; align-items: center; gap: 0.5rem; flex: 1; max-width: 460px; min-width: 260px;">
            @if($status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div style="position: relative; flex: 1;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 0.85rem;"></i>
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       placeholder="Cari nomor resi, no. pesanan, atau penerima..."
                       style="width: 100%; background: #F8FAFC; border: 1.5px solid #CBD5E1; border-radius: 12px; padding: 0.62rem 1rem 0.62rem 2.4rem; font-size: 0.85rem; font-weight: 600; color: #0F172A; outline: none;">
            </div>
            <button type="submit" style="background: #0F172A; color: #FFFFFF; border: none; border-radius: 12px; padding: 0.65rem 1.1rem; font-size: 0.82rem; font-weight: 800; cursor: pointer; white-space: nowrap;">
                Cari Resi
            </button>
            @if(!empty($search))
                <a href="{{ route('expedition.dashboard', $status !== 'all' ? ['status' => $status] : []) }}" style="background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; border-radius: 12px; padding: 0.62rem 0.85rem; font-size: 0.82rem; font-weight: 700; text-decoration: none; white-space: nowrap;">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Statistics Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <!-- Total -->
        <div class="stat-card">
            <div class="stat-icon" style="background: #F1F5F9; color: #0F172A;">
                <i class="fa-solid fa-box-archive"></i>
            </div>
            <div>
                <div style="font-size: 1.45rem; font-weight: 900; color: #0F172A; line-height: 1;">{{ $totalShipments }}</div>
                <div style="font-size: 0.78rem; font-weight: 700; color: #64748B; margin-top: 0.25rem;">Total Paket Masuk</div>
            </div>
        </div>

        <!-- Siap Diantar / Diproses -->
        <div class="stat-card">
            <div class="stat-icon" style="background: #FEF3C7; color: #D97706;">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <div style="font-size: 1.45rem; font-weight: 900; color: #B45309; line-height: 1;">{{ $pendingPickup }}</div>
                <div style="font-size: 0.78rem; font-weight: 700; color: #64748B; margin-top: 0.25rem;">Menunggu Pickup / Proses</div>
            </div>
        </div>

        <!-- Dalam Perjalanan -->
        <div class="stat-card">
            <div class="stat-icon" style="background: #DBEAFE; color: #2563EB;">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
                <div style="font-size: 1.45rem; font-weight: 900; color: #1D4ED8; line-height: 1;">{{ $inTransit }}</div>
                <div style="font-size: 0.78rem; font-weight: 700; color: #64748B; margin-top: 0.25rem;">Sedang Dikirim (Transit)</div>
            </div>
        </div>

        <!-- Selesai Diantar -->
        <div class="stat-card">
            <div class="stat-icon" style="background: #DCFCE7; color: #16A34A;">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <div style="font-size: 1.45rem; font-weight: 900; color: #15803D; line-height: 1;">{{ $deliveredCount }}</div>
                <div style="font-size: 0.78rem; font-weight: 700; color: #64748B; margin-top: 0.25rem;">Selesai Terkirim</div>
            </div>
        </div>

        <!-- Dibatalkan -->
        <div class="stat-card">
            <div class="stat-icon" style="background: #FEE2E2; color: #EF4444;">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div>
                <div style="font-size: 1.45rem; font-weight: 900; color: #B91C1C; line-height: 1;">{{ $cancelledCount }}</div>
                <div style="font-size: 0.78rem; font-weight: 700; color: #64748B; margin-top: 0.25rem;">Dibatalkan / Retur</div>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 24px; padding: 1.75rem 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        
        <!-- Table Header & Status Filter Tabs -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 900; color: #0F172A; margin: 0 0 0.2rem 0;">Daftar Pengiriman Paket</h3>
                <p style="font-size: 0.82rem; color: #64748B; margin: 0;">Kelola update status kurir, konfirmasi penerimaan, atau batalkan kiriman.</p>
            </div>

            <!-- Filter Status -->
            <div style="display: flex; gap: 0.4rem; background: #F1F5F9; padding: 0.3rem; border-radius: 12px; font-size: 0.8rem; font-weight: 800;">
                <a href="{{ route('expedition.dashboard', array_merge(request()->query(), ['status' => 'all'])) }}" style="padding: 0.4rem 0.85rem; border-radius: 8px; text-decoration: none; color: {{ $status === 'all' ? '#0F172A' : '#64748B' }}; background: {{ $status === 'all' ? '#FFFFFF' : 'none' }}; box-shadow: {{ $status === 'all' ? '0 2px 6px rgba(0,0,0,0.06)' : 'none' }};">
                    Semua
                </a>
                <a href="{{ route('expedition.dashboard', array_merge(request()->query(), ['status' => 'in_progress'])) }}" style="padding: 0.4rem 0.85rem; border-radius: 8px; text-decoration: none; color: {{ $status === 'in_progress' ? '#1D4ED8' : '#64748B' }}; background: {{ $status === 'in_progress' ? '#FFFFFF' : 'none' }}; box-shadow: {{ $status === 'in_progress' ? '0 2px 6px rgba(0,0,0,0.06)' : 'none' }};">
                    Sedang Dikirim
                </a>
                <a href="{{ route('expedition.dashboard', array_merge(request()->query(), ['status' => 'done'])) }}" style="padding: 0.4rem 0.85rem; border-radius: 8px; text-decoration: none; color: {{ $status === 'done' ? '#15803D' : '#64748B' }}; background: {{ $status === 'done' ? '#FFFFFF' : 'none' }}; box-shadow: {{ $status === 'done' ? '0 2px 6px rgba(0,0,0,0.06)' : 'none' }};">
                    Selesai (Delivered)
                </a>
                <a href="{{ route('expedition.dashboard', array_merge(request()->query(), ['status' => 'cancelled'])) }}" style="padding: 0.4rem 0.85rem; border-radius: 8px; text-decoration: none; color: {{ $status === 'cancelled' ? '#B91C1C' : '#64748B' }}; background: {{ $status === 'cancelled' ? '#FFFFFF' : 'none' }}; box-shadow: {{ $status === 'cancelled' ? '0 2px 6px rgba(0,0,0,0.06)' : 'none' }};">
                    Batal
                </a>
            </div>
        </div>

        <!-- Orders Table -->
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.85rem;">
                <thead>
                    <tr style="border-bottom: 2px solid #E2E8F0; color: #475569; font-weight: 800; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th style="padding: 0.85rem 1rem;">No. Pesanan & Resi</th>
                        <th style="padding: 0.85rem 1rem;">Penerima & Alamat</th>
                        <th style="padding: 0.85rem 1rem;">Ekspedisi</th>
                        <th style="padding: 0.85rem 1rem;">Status Pengiriman</th>
                        <th style="padding: 0.85rem 1rem; text-align: right;">Aksi Kurir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $ord)
                        @php
                            $shipStatus = $ord->shipping_status ?? 'pending';
                            $badgeColor = match($shipStatus) {
                                'delivered', 'completed' => 'background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC;',
                                'shipped', 'in_transit', 'out_for_delivery' => 'background: #DBEAFE; color: #1D4ED8; border: 1px solid #93C5FD;',
                                'cancelled' => 'background: #FEE2E2; color: #B91C1C; border: 1px solid #FCA5A5;',
                                default => 'background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;',
                            };

                            $statusLabel = match($shipStatus) {
                                'pending' => 'Menunggu Pembayaran',
                                'processing' => 'Siap / Dikemas Penjual',
                                'shipped' => 'Diterima Ekspedisi',
                                'in_transit' => 'Dalam Perjalanan',
                                'out_for_delivery' => 'Sedang Diantar Kurir',
                                'delivered' => 'Terkirim (Selesai)',
                                'completed' => 'Selesai Dikonfirmasi',
                                'cancelled' => 'Dibatalkan / Retur',
                                default => ucfirst($shipStatus),
                            };
                        @endphp
                        <tr class="table-order-row" style="border-bottom: 1px solid #F1F5F9; transition: background 0.15s;">
                            <!-- No Pesanan & Resi -->
                            <td style="padding: 1.15rem 1rem; vertical-align: top;">
                                <div style="font-family: monospace; font-weight: 900; font-size: 0.92rem; color: #0F172A;">
                                    #{{ $ord->order_number }}
                                </div>
                                <div style="font-size: 0.72rem; color: #64748B; margin-top: 0.2rem;">
                                    {{ $ord->created_at->format('d/m/Y H:i') }} WIB
                                </div>
                                <div style="margin-top: 0.45rem;">
                                    <span style="font-size: 0.72rem; color: #475569; font-weight: 700;">Resi:</span>
                                    <span style="font-family: monospace; font-size: 0.8rem; font-weight: 800; color: #0F172A; background: #F1F5F9; padding: 0.15rem 0.4rem; border-radius: 4px;">
                                        {{ $ord->tracking_number ?: 'Belum Ada' }}
                                    </span>
                                </div>
                            </td>

                            <!-- Penerima & Alamat -->
                            <td style="padding: 1.15rem 1rem; vertical-align: top; max-width: 260px;">
                                <div style="font-weight: 800; font-size: 0.88rem; color: #0F172A;">
                                    {{ $ord->recipient_name ?: ($ord->user->name ?? 'Pembeli') }}
                                </div>
                                <div style="font-size: 0.78rem; color: #475569; margin-top: 0.25rem; line-height: 1.4;">
                                    {{ Str::limit($ord->shipping_address ?: 'Alamat belum diatur', 60) }}
                                </div>
                                <div style="font-size: 0.75rem; color: #64748B; margin-top: 0.2rem;">
                                    {{ $ord->items->count() }} jenis barang (Rp {{ number_format($ord->total_price, 0, ',', '.') }})
                                </div>
                            </td>

                            <!-- Ekspedisi -->
                            <td style="padding: 1.15rem 1rem; vertical-align: top;">
                                <div style="font-weight: 800; font-size: 0.88rem; color: #0F172A;">
                                    {{ $ord->shipping_courier ?: 'JNE Express' }}
                                </div>
                                <div style="font-size: 0.75rem; color: #64748B; margin-top: 0.15rem;">
                                    {{ $ord->shipping_service ?: 'Reguler' }}
                                </div>
                                <div style="font-size: 0.75rem; font-weight: 700; color: #16A34A; margin-top: 0.25rem;">
                                    Ongkir: Rp {{ number_format($ord->shipping_cost ?: 12000, 0, ',', '.') }}
                                </div>
                            </td>

                            <!-- Status -->
                            <td style="padding: 1.15rem 1rem; vertical-align: top;">
                                <span style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; font-weight: 800; padding: 0.3rem 0.75rem; border-radius: 20px; {{ $badgeColor }}">
                                    <i class="fa-solid fa-circle" style="font-size: 0.4rem;"></i>
                                    {{ $statusLabel }}
                                </span>
                                @if($ord->delivered_at)
                                    <div style="font-size: 0.7rem; color: #16A34A; margin-top: 0.35rem; font-weight: 600;">
                                        Tiba: {{ $ord->delivered_at->format('d/m/Y H:i') }}
                                    </div>
                                @endif
                            </td>

                            <!-- Aksi Kurir -->
                            <td style="padding: 1.15rem 1rem; vertical-align: top; text-align: right;">
                                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.45rem;">
                                    
                                    <!-- Live Tracking Link -->
                                    <a href="{{ route('orders.tracking', $ord->order_number) }}" target="_blank" style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.78rem; font-weight: 800; color: #2563EB; text-decoration: none;">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Tracking
                                    </a>

                                    @if(!in_array($shipStatus, ['delivered', 'completed', 'cancelled']))
                                        <!-- Update Status Dropdown / Form -->
                                        <div style="display: flex; gap: 0.35rem; flex-wrap: wrap; justify-content: flex-end;">
                                            <!-- Update to In Transit -->
                                            <form action="{{ route('expedition.update_status', $ord->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                <input type="hidden" name="status" value="in_transit">
                                                <input type="hidden" name="location" value="Hub Transit {{ $ord->shipping_courier }}">
                                                <button type="submit" style="background: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE; border-radius: 8px; padding: 0.35rem 0.65rem; font-size: 0.75rem; font-weight: 800; cursor: pointer;" title="Paket Dalam Perjalanan">
                                                    <i class="fa-solid fa-truck"></i> Transit
                                                </button>
                                            </form>

                                            <!-- Update to Out for Delivery -->
                                            <form action="{{ route('expedition.update_status', $ord->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                <input type="hidden" name="status" value="out_for_delivery">
                                                <input type="hidden" name="location" value="Cabang Terakhir Menuju Alamat">
                                                <button type="submit" style="background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.35rem 0.65rem; font-size: 0.75rem; font-weight: 800; cursor: pointer;" title="Paket Sedang Diantar Kurir">
                                                    <i class="fa-solid fa-motorcycle"></i> Antar
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Confirm Complete or Cancel -->
                                        <div style="display: flex; gap: 0.35rem; margin-top: 0.2rem;">
                                            <!-- 1-Click Selesai (Delivered) -->
                                            <form action="{{ route('expedition.complete', $ord->id) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa paket #{{ $ord->order_number }} berhasil sampai dan diserahkan ke penerima?')" style="margin: 0;">
                                                @csrf
                                                <button type="submit" style="background: #22C55E; color: #0F172A; border: none; border-radius: 8px; padding: 0.4rem 0.8rem; font-size: 0.78rem; font-weight: 900; cursor: pointer; display: inline-flex; align-items: center; gap: 0.3rem;" title="Konfirmasi Selesai / Terkirim">
                                                    <i class="fa-solid fa-circle-check"></i> Selesai
                                                </button>
                                            </form>

                                            <!-- 1-Click Batal / Retur -->
                                            <form action="{{ route('expedition.cancel', $ord->id) }}" method="POST" onsubmit="return confirm('Batalkan pengiriman paket #{{ $ord->order_number }} dan proses retur?')" style="margin: 0;">
                                                @csrf
                                                <button type="submit" style="background: #FEE2E2; color: #B91C1C; border: 1px solid #FCA5A5; border-radius: 8px; padding: 0.4rem 0.7rem; font-size: 0.78rem; font-weight: 800; cursor: pointer;" title="Konfirmasi Batal / Retur">
                                                    <i class="fa-solid fa-ban"></i> Batal
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span style="font-size: 0.75rem; color: #94A3B8; font-weight: 600;">Status Final (Tercatat)</span>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 3rem 1rem; text-align: center; color: #94A3B8;">
                                <i class="fa-solid fa-truck" style="font-size: 2rem; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                                <div style="font-weight: 700; font-size: 0.95rem; color: #475569;">Tidak Ada Paket Pengiriman</div>
                                <div style="font-size: 0.82rem; margin-top: 0.2rem;">Belum ada pesanan yang menggunakan kurir atau filter ini.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div style="margin-top: 1.5rem;">
            {{ $orders->withQueryString()->links() }}
        </div>

    </div>

</div>
@endsection
