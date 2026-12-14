<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\VoucherCheckResource;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderProcessingService;
use App\Services\Shipping\ShippingService;
use App\Services\VoucherValidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use InvalidArgumentException;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderProcessingService $orderProcessingService,
        private readonly VoucherValidationService $voucherValidationService
    ) {}

    /**
     * Tampilkan halaman checkout (Step 1)
     */
    public function checkout(Request $request): View|RedirectResponse
    {
        $data = $this->resolveCheckoutData($request);
        if ($data instanceof RedirectResponse) {
            return $data;
        }

        return view('orders.checkout', $data);
    }

    /**
     * Tampilkan halaman metode pembayaran (Step 2)
     */
    public function payment(Request $request): View|RedirectResponse
    {
        $data = $this->resolveCheckoutData($request);
        if ($data instanceof RedirectResponse) {
            return $data;
        }

        return view('orders.payment', $data);
    }

    /**
     * Helper untuk menyelesaikan data checkout & payment
     */
    private function resolveCheckoutData(Request $request): array|RedirectResponse
    {
        $playerTag = $request->query('player_tag') ?? (auth()->check() ? auth()->user()->player_tag ?? auth()->user()->email : 'user@gmail.com');
        $address = $request->query('address') ?? (auth()->check() ? auth()->user()->address ?? 'Jalan nangka-Gang Haji solehNO12' : 'Jalan nangka-Gang Haji solehNO12');
        $recipientName = auth()->check() ? auth()->user()->name : 'adly zaky ammar';

        // Single product fallback or multiple items from cart
        $productId = $request->query('product_id');
        $cartData = $request->query('items');

        $products = [];
        $subtotal = 0;

        if ($productId) {
            $product = Product::with(['user', 'images', 'category'])->findOrFail($productId);
            if (! $product->isAvailable()) {
                return redirect()->route('products.show', $product->slug)->with('error', 'Maaf, stok barang "'.$product->name.'" sedang habis dan tidak dapat dipesan.');
            }
            $product->checkout_qty = 1;
            $products[] = $product;
            $subtotal = $product->price;
        } elseif ($cartData) {
            $items = json_decode($cartData, true) ?? [];
            foreach ($items as $item) {
                if (isset($item['id'])) {
                    $p = Product::with(['user', 'images', 'category'])->find($item['id']);
                    if ($p && $p->isAvailable()) {
                        $desiredQty = max(1, intval($item['qty'] ?? 1));
                        $p->checkout_qty = min($desiredQty, $p->stock);
                        $products[] = $p;
                        $subtotal += ($p->price * $p->checkout_qty);
                    }
                }
            }
        }

        if (empty($products)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong atau item yang dipilih sedang kehabisan stok.');
        }

        // Group by store
        $groupedProducts = [];
        foreach ($products as $p) {
            $storeName = $p->user->store_name ?? $p->user->name ?? 'Ruang Lemari Store';
            if (! isset($groupedProducts[$storeName])) {
                $groupedProducts[$storeName] = [];
            }
            $groupedProducts[$storeName][] = $p;
        }

        // Opsi Ekspedisi & Ongkir
        $availableCouriers = ShippingService::getAvailableCouriers();
        $courierParam = $request->query('courier', 'jne');
        $selectedCourier = ShippingService::resolveCourier($courierParam);
        $shippingFee = (float) $selectedCourier['cost'];
        $shippingCourier = $selectedCourier['name'];
        $shippingService = $selectedCourier['service'];

        $totalItemsCount = array_sum(array_map(fn ($p) => $p->checkout_qty, $products));
        $storeCount = count($groupedProducts);

        // Voucher discount calculation (hanya memotong harga barang, tidak memotong ongkir)
        $voucherCode = trim($request->query('voucher_code', ''));
        $discountAmount = 0;
        if (! empty($voucherCode)) {
            $sellerIds = array_values(array_filter(array_unique(array_map(fn ($p) => $p->user_id, $products))));
            $checkRes = $this->voucherValidationService->check($voucherCode, $subtotal, $sellerIds);
            if ($checkRes['success']) {
                $discountAmount = min((float) $checkRes['discount_amount'], (float) $subtotal);
            }
        }

        $finalTotal = max(0, $subtotal - $discountAmount) + $shippingFee;
        $itemsJson = json_encode(array_map(fn ($p) => ['id' => $p->id, 'qty' => $p->checkout_qty], $products));

        return compact(
            'products',
            'groupedProducts',
            'storeCount',
            'totalItemsCount',
            'subtotal',
            'shippingFee',
            'availableCouriers',
            'selectedCourier',
            'shippingCourier',
            'shippingService',
            'voucherCode',
            'discountAmount',
            'finalTotal',
            'playerTag',
            'address',
            'recipientName',
            'itemsJson'
        );
    }

    /**
     * Validasi kode voucher promo via AJAX / API
     */
    public function checkVoucher(Request $request): JsonResponse
    {
        $code = trim($request->input('code', ''));
        $subtotal = floatval($request->input('subtotal', 0));
        $sellerIds = array_values(array_filter((array) $request->input('seller_ids', [])));
        $productIds = array_values(array_filter((array) $request->input('product_ids', [])));

        if (! empty($productIds)) {
            $dbSellerIds = Product::whereIn('id', $productIds)
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->unique()
                ->values()
                ->all();
            $sellerIds = array_values(array_unique(array_merge($sellerIds, $dbSellerIds)));
        }

        if (empty($code)) {
            return response()->json(['success' => false, 'message' => 'Masukkan kode voucher terlebih dahulu.']);
        }

        $result = $this->voucherValidationService->check($code, $subtotal, $sellerIds);

        return (new VoucherCheckResource($result))->response();
    }

    /**
     * Proses transaksi: Order masuk ke tahap Pending / Processing melalui Domain Service
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $itemsData = json_decode($request->items, true) ?? [];

        if (empty($itemsData)) {
            return back()->with('error', 'Tidak ada item yang dipilih untuk diproses.');
        }

        try {
            $order = $this->orderProcessingService->createOrder(
                buyer: auth()->user(),
                itemsData: $itemsData,
                playerTag: $request->player_tag,
                paymentMethod: $request->payment_method,
                voucherCode: $request->voucher_code,
                shippingCourier: $request->shipping_courier,
                shippingService: $request->shipping_service,
                shippingCost: $request->filled('shipping_cost') ? (float) $request->shipping_cost : null,
                shippingAddress: $request->address,
                recipientName: $request->recipient_name,
                recipientPhone: $request->recipient_phone,
            );

            if (! auth()->check()) {
                session()->push('guest_order_ids', $order->id);
            }

            // Simpan alamat ke user profile jika ada
            if (auth()->check() && $request->filled('address')) {
                auth()->user()->update(['address' => $request->address]);
            }

            return redirect()->route('orders.success', $order->order_number)
                ->with('clear_cart', true)
                ->with('success', 'Pesanan #'.$order->order_number.' berhasil dibuat!');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Tampilkan halaman pembayaran berhasil (Step 3: Selesai)
     */
    public function success(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product.images', 'items.product.category', 'items.product.user', 'user'])
            ->firstOrFail();

        // Group items by store
        $groupedItems = [];
        foreach ($order->items as $item) {
            $storeName = $item->product?->user?->store_name ?? $item->product?->user?->name ?? 'Ruang Lemari Store';
            if (! isset($groupedItems[$storeName])) {
                $groupedItems[$storeName] = [];
            }
            $groupedItems[$storeName][] = $item;
        }

        $storeCount = count($groupedItems);
        $totalItemsCount = $order->items->sum('quantity');
        $shippingFee = (float) ($order->shipping_cost ?? 12000);
        $subtotal = $order->items->sum('subtotal');

        $paymentMethodNames = [
            'bca_va' => 'BCA Virtual Account',
            'bca' => 'BCA Virtual Account',
            'mandiri_va' => 'Mandiri Virtual Account',
            'mandiri' => 'Mandiri Virtual Account',
            'dompet_digital' => 'Dompet digital',
            'ewallet' => 'Dompet digital',
            'dana' => 'Dompet digital (DANA)',
            'gopay' => 'Dompet digital (GoPay)',
            'ovo' => 'Dompet digital (OVO)',
            'qris' => 'QRIS',
            'shopeepay' => 'ShopeePay',
            'bank_transfer' => 'Bank Transfer',
            'credit_card' => 'Kartu Kredit / Debit',
        ];

        $paymentMethodName = $paymentMethodNames[strtolower($order->payment_method)] ?? strtoupper($order->payment_method);

        return view('orders.success', compact(
            'order',
            'groupedItems',
            'storeCount',
            'totalItemsCount',
            'shippingFee',
            'subtotal',
            'paymentMethodName'
        ));
    }

    /**
     * Konfirmasi / Selesaikan Pembayaran Pesanan (Finish Transfer)
     */
    public function pay(Order $order): RedirectResponse
    {
        if (auth()->check()) {
            Gate::authorize('pay', $order);
        }

        try {
            $this->orderProcessingService->completePayment($order);

            return redirect()->route('orders.history')
                ->with('success', 'Pembayaran pesanan #'.$order->order_number.' berhasil diverifikasi! Pesanan telah selesai.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Pembatalan Pesanan oleh Pengguna (Pulihkan Stok Barang)
     */
    public function cancel(Order $order): RedirectResponse
    {
        if (auth()->check()) {
            Gate::authorize('cancel', $order);
        }

        try {
            $this->orderProcessingService->cancelOrder($order, auth()->id());

            return redirect()->route('orders.history')
                ->with('success', 'Pesanan #'.$order->order_number.' berhasil dibatalkan. Stok barang telah dikembalikan ke inventaris.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Riwayat pesanan user dengan tab filter status
     */
    public function history(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Order::with(['items.product.category', 'items.product.images', 'items.product.user', 'reviews'])
            ->orderBy('created_at', 'desc');

        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $guestOrderIds = session('guest_order_ids', []);
            $query->whereIn('id', $guestOrderIds);
        }

        if ($status !== 'all') {
            if ($status === OrderStatus::Processing->value) {
                $query->where('payment_status', PaymentStatus::Pending->value)
                    ->where('order_status', '!=', OrderStatus::Cancelled->value);
            } else {
                $query->where('order_status', $status);
            }
        }

        $orders = $query->get();

        // Hitung count untuk tab badges
        $baseQuery = auth()->check()
            ? Order::where('user_id', auth()->id())
            : Order::whereIn('id', session('guest_order_ids', []));

        $countAll = (clone $baseQuery)->count();
        $countProcessing = (clone $baseQuery)
            ->where('payment_status', PaymentStatus::Pending->value)
            ->where('order_status', '!=', OrderStatus::Cancelled->value)
            ->count();
        $countCompleted = (clone $baseQuery)->where('order_status', OrderStatus::Completed->value)->count();
        $countCancelled = (clone $baseQuery)->where('order_status', OrderStatus::Cancelled->value)->count();

        $unpaidTotal = (float) (clone $baseQuery)
            ->where('payment_status', PaymentStatus::Pending->value)
            ->where('order_status', '!=', OrderStatus::Cancelled->value)
            ->sum('total_price');

        $pendingOrders = (clone $baseQuery)
            ->where('payment_status', PaymentStatus::Pending->value)
            ->where('order_status', '!=', OrderStatus::Cancelled->value)
            ->with(['items.product'])
            ->latest('created_at')
            ->get();

        return view('orders.history', compact(
            'orders',
            'status',
            'countAll',
            'countProcessing',
            'countCompleted',
            'countCancelled',
            'unpaidTotal',
            'pendingOrders'
        ));
    }

    /**
     * Tampilkan halaman Tanda Terima resmi
     */
    public function receipt(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product.category', 'items.product.user', 'items.product.images', 'user'])
            ->firstOrFail();

        return view('orders.receipt', compact('order'));
    }

    /**
     * Tampilkan halaman Pelacakan Pengiriman (Live Tracking)
     */
    public function tracking(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product.images', 'items.product.category', 'trackings', 'user'])
            ->firstOrFail();

        return view('orders.tracking', compact('order'));
    }

    /**
     * Konfirmasi penerimaan paket oleh pembeli (Selesai Diterima)
     */
    public function confirmReceived(Order $order): RedirectResponse
    {
        if (auth()->check() && $order->user_id && $order->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki hak untuk mengonfirmasi pesanan ini.');
        }

        app(ShippingService::class)->updateShippingStatus(
            order: $order,
            status: 'completed',
            note: 'Pembeli telah mengonfirmasi bahwa seluruh barang telah sampai dan diterima dalam kondisi baik.',
            location: $order->shipping_address ?: 'Alamat Penerima',
            actor: auth()->check() ? auth()->user()->name : 'Pembeli'
        );

        return back()->with('success', 'Terima kasih! Pesanan #'.$order->order_number.' telah Anda konfirmasi selesai.');
    }
}
