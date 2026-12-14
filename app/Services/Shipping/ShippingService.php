<?php

namespace App\Services\Shipping;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderTracking;
use Illuminate\Support\Str;

class ShippingService
{
    /**
     * Daftar opsi ekspedisi yang tersedia di platform Ruang Lemari.
     *
     * @return array<string, array{code: string, name: string, service: string, cost: int, etd: string, badge: string, icon: string, color: string}>
     */
    public static function getAvailableCouriers(): array
    {
        return [
            'jne' => [
                'code' => 'jne',
                'name' => 'JNE Express',
                'service' => 'REG (Reguler)',
                'cost' => 12000,
                'etd' => '1 - 2 Hari',
                'badge' => 'Populer',
                'icon' => 'fa-box',
                'color' => '#2563EB',
            ],
            'jnt' => [
                'code' => 'jnt',
                'name' => 'J&T Express',
                'service' => 'EZ (Standar)',
                'cost' => 10000,
                'etd' => '2 - 3 Hari',
                'badge' => 'Paling Hemat',
                'icon' => 'fa-truck-fast',
                'color' => '#DC2626',
            ],
            'sicepat' => [
                'code' => 'sicepat',
                'name' => 'SiCepat Ekspres',
                'service' => 'REG (Reguler)',
                'cost' => 11000,
                'etd' => '1 - 2 Hari',
                'badge' => 'Cepat & Aman',
                'icon' => 'fa-bolt',
                'color' => '#D97706',
            ],
            'ruanglemari_express' => [
                'code' => 'ruanglemari_express',
                'name' => 'Ruang Lemari Express',
                'service' => 'Instant / Sameday',
                'cost' => 20000,
                'etd' => 'Hari Ini / Besok',
                'badge' => 'Prioritas',
                'icon' => 'fa-motorcycle',
                'color' => '#16A34A',
            ],
        ];
    }

    /**
     * Dapatkan detail kurir berdasarkan kode atau nama.
     */
    public static function resolveCourier(?string $code): array
    {
        $couriers = self::getAvailableCouriers();
        $code = strtolower(trim((string) $code));

        if (isset($couriers[$code])) {
            return $couriers[$code];
        }

        // Search by name match
        foreach ($couriers as $courier) {
            if (str_contains(strtolower($courier['name']), $code)) {
                return $courier;
            }
        }

        return $couriers['jne'];
    }

    /**
     * Generate nomor resi pengiriman resmi.
     */
    public static function generateTrackingNumber(string $courierCode): string
    {
        $prefix = match (strtolower($courierCode)) {
            'jnt' => 'JNT',
            'sicepat' => 'SCP',
            'ruanglemari_express' => 'RLX',
            default => 'JNE',
        };

        return 'RL-'.$prefix.'-'.date('ymd').'-'.strtoupper(Str::random(5));
    }

    /**
     * Update status pengiriman oleh ekspedisi.
     */
    public function updateShippingStatus(
        Order $order,
        string $status,
        ?string $note = null,
        ?string $location = null,
        ?string $actor = null
    ): OrderTracking {
        $actor = $actor ?? $order->shipping_courier;
        $order->shipping_status = $status;

        if ($status === 'delivered' || $status === 'completed') {
            $order->delivered_at = now();
            $order->order_status = OrderStatus::Completed;
            if ($order->payment_status === PaymentStatus::Pending) {
                $order->payment_status = PaymentStatus::Paid;
            }
        } elseif ($status === 'cancelled') {
            $order->order_status = OrderStatus::Cancelled;
        }

        $order->save();

        $title = match ($status) {
            'shipped' => 'Paket Diserahkan ke Ekspedisi '.$order->shipping_courier,
            'in_transit' => 'Paket Dalam Perjalanan ke Kota Tujuan',
            'out_for_delivery' => 'Paket Sedang Dibawa Kurir Menuju Alamat',
            'delivered' => 'Paket Berhasil Diantar ke Penerima',
            'completed' => 'Pesanan Dikonfirmasi Diterima oleh Pembeli',
            'cancelled' => 'Pengiriman Dibatalkan / Gagal Kirim',
            default => 'Update Status Pengiriman ('.ucfirst($status).')',
        };

        $desc = $note ?: match ($status) {
            'shipped' => 'Paket telah diterima di hub operasional '.$order->shipping_courier.' dengan nomor resi '.$order->tracking_number.'.',
            'in_transit' => 'Paket sedang transit dan berpindah fasilitas logistik menuju alamat penerima.',
            'out_for_delivery' => 'Kurir sedang dalam perjalanan menuju alamat pengiriman: '.$order->shipping_address.'.',
            'delivered' => 'Paket telah diserahkan dan diterima dengan baik di alamat tujuan. Pengiriman selesai.',
            'completed' => 'Pembeli telah mengonfirmasi bahwa produk sampai dan pesanan selesai.',
            'cancelled' => 'Pengiriman mengalami kendala atau dibatalkan oleh pihak ekspedisi.',
            default => 'Status pengiriman diperbarui.',
        };

        return $order->addTrackingEvent(
            status: $status,
            title: $title,
            description: $desc,
            location: $location ?: ($order->shipping_courier.' Logistics Hub'),
            actor: $actor
        );
    }
}
