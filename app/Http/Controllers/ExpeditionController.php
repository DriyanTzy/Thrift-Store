<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Shipping\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExpeditionController extends Controller
{
    public function __construct(
        private readonly ShippingService $shippingService
    ) {}

    /**
     * Dashboard Portal Ekspedisi / Kurir — Terkunci 1 Akun = 1 Brand Ekspedisi.
     */
    public function index(Request $request): View
    {
        $activeUser = Auth::guard('expedition')->user();
        $courierCode = strtolower(trim((string) ($activeUser?->courier_code ?? '')));
        $selectedCourier = $courierCode ? ShippingService::resolveCourier($courierCode) : null;

        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Order::with(['items.product.images', 'trackings', 'user'])->latest('created_at');

        // Kunci ketat: hanya tampilkan pesanan milik brand ekspedisi yang sedang login
        if ($selectedCourier) {
            $query->where('shipping_courier', 'like', '%'.$selectedCourier['name'].'%');
        } else {
            $query->whereRaw('1 = 0');
        }

        // Fitur pencarian resi, nomor pesanan, atau nama penerima
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', '%'.$search.'%')
                    ->orWhere('order_number', 'like', '%'.$search.'%')
                    ->orWhere('recipient_name', 'like', '%'.$search.'%');
            });
        }

        if ($status !== 'all') {
            if ($status === 'in_progress') {
                $query->whereIn('shipping_status', ['shipped', 'in_transit', 'out_for_delivery']);
            } elseif ($status === 'done') {
                $query->whereIn('shipping_status', ['delivered', 'completed']);
            } else {
                $query->where('shipping_status', $status);
            }
        }

        $orders = $query->paginate(15)->withQueryString();

        // Hitung statistik khusus brand ekspedisi ini
        $baseQuery = Order::query();
        if ($selectedCourier) {
            $baseQuery->where('shipping_courier', 'like', '%'.$selectedCourier['name'].'%');
        } else {
            $baseQuery->whereRaw('1 = 0');
        }

        $totalShipments = (clone $baseQuery)->count();
        $pendingPickup = (clone $baseQuery)->whereIn('shipping_status', ['pending', 'processing'])->count();
        $inTransit = (clone $baseQuery)->whereIn('shipping_status', ['shipped', 'in_transit', 'out_for_delivery'])->count();
        $deliveredCount = (clone $baseQuery)->whereIn('shipping_status', ['delivered', 'completed'])->count();
        $cancelledCount = (clone $baseQuery)->where('shipping_status', 'cancelled')->count();

        return view('expedition.dashboard', compact(
            'selectedCourier',
            'courierCode',
            'orders',
            'status',
            'search',
            'totalShipments',
            'pendingPickup',
            'inTransit',
            'deliveredCount',
            'cancelledCount'
        ));
    }

    /**
     * Update status tracking paket oleh ekspedisi.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeCourierOrder($order);

        $request->validate([
            'status' => 'required|string|in:processing,shipped,in_transit,out_for_delivery,delivered,cancelled',
            'note' => 'nullable|string|max:500',
            'location' => 'nullable|string|max:100',
            'tracking_number' => 'nullable|string|max:50',
        ]);

        if ($request->filled('tracking_number')) {
            $order->tracking_number = strtoupper(trim($request->tracking_number));
            $order->save();
        }

        $actor = Auth::guard('expedition')->check()
            ? Auth::guard('expedition')->user()->name
            : ($order->shipping_courier ?: 'Ekspedisi');

        $this->shippingService->updateShippingStatus(
            order: $order,
            status: $request->status,
            note: $request->note,
            location: $request->location,
            actor: $actor
        );

        return back()->with('success', 'Status pengiriman pesanan #'.$order->order_number.' berhasil diperbarui ke "'.strtoupper($request->status).'"!');
    }

    /**
     * Konfirmasi Pengiriman Selesai (Paket Diterima di Tujuan).
     */
    public function markDelivered(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeCourierOrder($order);

        $actor = Auth::guard('expedition')->check()
            ? Auth::guard('expedition')->user()->name
            : ($order->shipping_courier ?: 'Ekspedisi');

        $this->shippingService->updateShippingStatus(
            order: $order,
            status: 'delivered',
            note: 'Paket telah berhasil diantar dan diterima oleh penerima. Pengiriman selesai.',
            location: $order->shipping_address ?: 'Alamat Penerima',
            actor: $actor
        );

        return back()->with('success', 'Pengiriman pesanan #'.$order->order_number.' telah dikonfirmasi SELESAI (Paket Diterima)!');
    }

    /**
     * Konfirmasi Pengiriman Batal / Retur.
     */
    public function markCancelled(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeCourierOrder($order);

        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $actor = Auth::guard('expedition')->check()
            ? Auth::guard('expedition')->user()->name
            : ($order->shipping_courier ?: 'Ekspedisi');
        $reason = $request->input('reason', 'Alamat tidak ditemukan / penerima menolak paket. Paket diretur.');

        $this->shippingService->updateShippingStatus(
            order: $order,
            status: 'cancelled',
            note: 'Pengiriman dibatalkan/retur: '.$reason,
            location: 'Hub Retur '.$order->shipping_courier,
            actor: $actor
        );

        return back()->with('success', 'Pengiriman pesanan #'.$order->order_number.' telah dikonfirmasi DIBATALKAN / RETUR.');
    }

    /**
     * Update atau generate nomor resi ekspedisi.
     */
    public function updateResi(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeCourierOrder($order);

        $resi = trim((string) $request->input('tracking_number'));

        if (empty($resi)) {
            $courierInfo = ShippingService::resolveCourier($order->shipping_courier);
            $resi = ShippingService::generateTrackingNumber($courierInfo['code']);
        }

        $order->tracking_number = strtoupper($resi);
        $order->save();

        $order->addTrackingEvent(
            status: 'resi_updated',
            title: 'Nomor Resi Diperbarui',
            description: 'Nomor resi resmi '.$order->shipping_courier.': '.$order->tracking_number,
            location: 'Sistem Ekspedisi '.$order->shipping_courier,
            actor: Auth::guard('expedition')->check() ? Auth::guard('expedition')->user()->name : $order->shipping_courier
        );

        return back()->with('success', 'Nomor resi untuk pesanan #'.$order->order_number.' berhasil diperbarui: '.$order->tracking_number);
    }

    /**
     * Pastikan akun ekspedisi hanya dapat memodifikasi pesanan milik brand-nya sendiri.
     */
    private function authorizeCourierOrder(Order $order): void
    {
        $activeUser = Auth::guard('expedition')->user();
        $courierCode = strtolower(trim((string) ($activeUser?->courier_code ?? '')));
        $courierInfo = $courierCode ? ShippingService::resolveCourier($courierCode) : null;

        if (! $courierInfo || ! str_contains(strtolower((string) $order->shipping_courier), strtolower($courierInfo['name']))) {
            abort(403, 'Akses ditolak! Anda hanya dapat mengelola paket milik ekspedisi Anda sendiri.');
        }
    }
}
