<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShippingAndExpeditionTest extends TestCase
{
    use RefreshDatabase;

    private User $buyer;

    private User $seller;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seller = User::factory()->create([
            'name' => 'Seller Thrift',
            'store_name' => 'Vintage Hub',
        ]);

        $this->buyer = User::factory()->create([
            'name' => 'Buyer Test',
            'email' => 'buyer@test.com',
            'address' => 'Jl. Kebon Jeruk No. 10, Jakarta Barat',
        ]);

        $category = Category::create([
            'name' => 'Jaket Vintage',
            'slug' => 'jaket-vintage',
            'icon' => 'fa-vest',
            'banner_color' => '#0F172A',
        ]);

        $this->product = Product::create([
            'user_id' => $this->seller->id,
            'category_id' => $category->id,
            'name' => 'Vintage Bomber Jacket',
            'slug' => 'vintage-bomber-jacket',
            'price' => 150000,
            'stock' => 5,
            'condition' => 'Bekas - Seperti Baru',
            'description' => 'Jaket vintage authentic',
        ]);
    }

    public function test_checkout_page_renders_shipping_courier_options(): void
    {
        $response = $this->actingAs($this->buyer, 'web')->get(route('orders.checkout', [
            'product_id' => $this->product->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Pilih Opsi Pengiriman');
        $response->assertSee('JNE Express');
        $response->assertSee('J&T Express');
        $response->assertSee('SiCepat Ekspres');
        $response->assertSee('Ruang Lemari Express');
    }

    public function test_order_creation_stores_shipping_courier_and_creates_tracking(): void
    {
        $itemsData = json_encode([['id' => $this->product->id, 'qty' => 1]]);

        $response = $this->actingAs($this->buyer, 'web')->post(route('orders.store'), [
            'items' => $itemsData,
            'player_tag' => 'buyer@test.com',
            'payment_method' => 'bca_va',
            'shipping_courier' => 'J&T Express',
            'shipping_service' => 'EZ (Standar)',
            'shipping_cost' => 10000,
            'address' => 'Jl. Sudirman No 5, Jakarta',
            'recipient_name' => 'Buyer Test',
        ]);

        $response->assertSessionHasNoErrors();

        $order = Order::latest('id')->first();
        $this->assertNotNull($order);
        $this->assertEquals('J&T Express', $order->shipping_courier);
        $this->assertEquals(10000, (float) $order->shipping_cost);
        $this->assertEquals(160000, (float) $order->total_price);
        $this->assertNotNull($order->tracking_number);
        $this->assertStringContainsString('RL-JNT', $order->tracking_number);

        // Receipt harus mencantumkan ongkos kirim
        $receiptResponse = $this->actingAs($this->buyer, 'web')->get(route('orders.receipt', $order->order_number));
        $receiptResponse->assertStatus(200);
        $receiptResponse->assertSee('Ongkos Kirim');
        $receiptResponse->assertSee('Rp 10.000');

        // Tracking timeline awal harus ada
        $this->assertTrue($order->trackings()->where('status', 'order_created')->exists());
    }

    public function test_order_tracking_page_renders_correctly(): void
    {
        $order = Order::create([
            'order_number' => 'RP-20261126-TRACK1',
            'user_id' => $this->buyer->id,
            'player_tag' => 'buyer@test.com',
            'total_price' => 160000,
            'payment_method' => 'qris',
            'payment_status' => PaymentStatus::Pending->value,
            'order_status' => OrderStatus::Processing->value,
            'shipping_courier' => 'SiCepat Ekspres',
            'shipping_service' => 'REG (Reguler)',
            'shipping_cost' => 11000,
            'tracking_number' => 'RL-SCP-261126-99999',
            'shipping_status' => 'shipped',
            'shipping_address' => 'Jl. Thamrin No. 1, Jakarta Pusat',
            'recipient_name' => 'Buyer Test',
        ]);

        $order->addTrackingEvent(
            status: 'order_created',
            title: 'Pesanan Dibuat',
            description: 'Pesanan telah dibuat',
            location: 'Ruang Lemari Checkout',
            actor: 'Sistem'
        );

        $order->addTrackingEvent(
            status: 'shipped',
            title: 'Paket Diterima SiCepat Ekspres',
            description: 'Paket telah masuk ke loket SiCepat',
            location: 'Hub SiCepat Jakarta',
            actor: 'SiCepat Ekspres'
        );

        $response = $this->actingAs($this->buyer, 'web')->get(route('orders.tracking', $order->order_number));

        $response->assertStatus(200);
        $response->assertSee('Lacak Pesanan #'.$order->order_number);
        $response->assertSee('RL-SCP-261126-99999');
        $response->assertSee('Paket Diterima SiCepat Ekspres');
        $response->assertSee('Hub SiCepat Jakarta');
    }

    public function test_expedition_dashboard_renders_and_updates_status(): void
    {
        $expeditionUser = User::create([
            'name' => 'JNE Officer',
            'email' => 'jne_test@ruanglemari.com',
            'password' => bcrypt('password123'),
            'player_tag' => 'jne',
            'is_admin' => false,
            'is_expedition' => true,
            'courier_code' => 'jne',
        ]);

        $order = Order::create([
            'order_number' => 'RP-20261126-JNE001',
            'user_id' => $this->buyer->id,
            'player_tag' => 'buyer@test.com',
            'total_price' => 162000,
            'payment_method' => 'qris',
            'payment_status' => PaymentStatus::Paid->value,
            'order_status' => OrderStatus::Processing->value,
            'shipping_courier' => 'JNE Express',
            'shipping_service' => 'REG (Reguler)',
            'shipping_cost' => 12000,
            'tracking_number' => 'RL-JNE-261126-12345',
            'shipping_status' => 'processing',
            'shipping_address' => 'Jl. Merdeka No. 45, Jakarta',
            'recipient_name' => 'Buyer Test',
        ]);

        // 1. Expedition officer visits dashboard via expedition guard
        $response = $this->actingAs($expeditionUser, 'expedition')->get(route('expedition.dashboard', ['courier' => 'jne']));
        $response->assertStatus(200);
        $response->assertSee('Portal Ekspedisi');
        $response->assertSee('#'.$order->order_number);

        // 2. Expedition updates status to in_transit
        $updateResp = $this->actingAs($expeditionUser, 'expedition')->post(route('expedition.update_status', $order->id), [
            'status' => 'in_transit',
            'location' => 'Sorting Center JNE Tomang',
            'note' => 'Paket sedang diberangkatkan ke Hub tujuan',
        ]);

        $updateResp->assertRedirect();
        $order->refresh();
        $this->assertEquals('in_transit', $order->shipping_status);
        $this->assertTrue($order->trackings()->where('status', 'in_transit')->exists());

        // 3. Expedition marks delivered (completed)
        $deliveredResp = $this->actingAs($expeditionUser, 'expedition')->post(route('expedition.complete', $order->id));
        $deliveredResp->assertRedirect();
        $order->refresh();
        $this->assertEquals('delivered', $order->shipping_status);
        $this->assertNotNull($order->delivered_at);
        $this->assertEquals(OrderStatus::Completed, $order->order_status);
    }

    public function test_expedition_can_cancel_shipment(): void
    {
        $expeditionUser = User::create([
            'name' => 'JNE Cancel Officer',
            'email' => 'jne_cancel@ruanglemari.com',
            'password' => bcrypt('password123'),
            'player_tag' => 'jne_cancel',
            'is_admin' => false,
            'is_expedition' => true,
            'courier_code' => 'jne',
        ]);

        $order = Order::create([
            'order_number' => 'RP-20261126-CANCEL1',
            'user_id' => $this->buyer->id,
            'player_tag' => 'buyer@test.com',
            'total_price' => 162000,
            'payment_method' => 'qris',
            'payment_status' => PaymentStatus::Paid->value,
            'order_status' => OrderStatus::Processing->value,
            'shipping_courier' => 'JNE Express',
            'shipping_service' => 'REG (Reguler)',
            'shipping_cost' => 12000,
            'tracking_number' => 'RL-JNE-261126-99999',
            'shipping_status' => 'shipped',
            'shipping_address' => 'Alamat Salah, No 00',
            'recipient_name' => 'Buyer Test',
        ]);

        $response = $this->actingAs($expeditionUser, 'expedition')->post(route('expedition.cancel', $order->id), [
            'reason' => 'Alamat tidak ditemukan / penerima tidak ada di tempat',
        ]);

        $response->assertRedirect();
        $order->refresh();
        $this->assertEquals('cancelled', $order->shipping_status);
        $this->assertEquals(OrderStatus::Cancelled, $order->order_status);
        $this->assertTrue($order->trackings()->where('status', 'cancelled')->exists());
    }

    public function test_buyer_can_confirm_order_received(): void
    {
        $order = Order::create([
            'order_number' => 'RP-20261126-CONFIRM1',
            'user_id' => $this->buyer->id,
            'player_tag' => 'buyer@test.com',
            'total_price' => 162000,
            'payment_method' => 'qris',
            'payment_status' => PaymentStatus::Paid->value,
            'order_status' => OrderStatus::Processing->value,
            'shipping_courier' => 'JNE Express',
            'shipping_service' => 'REG (Reguler)',
            'shipping_cost' => 12000,
            'tracking_number' => 'RL-JNE-261126-11111',
            'shipping_status' => 'out_for_delivery',
            'shipping_address' => 'Jl. Kebon Jeruk No. 10',
            'recipient_name' => 'Buyer Test',
        ]);

        $response = $this->actingAs($this->buyer, 'web')->post(route('orders.confirm_received', $order->id));

        $response->assertRedirect();
        $order->refresh();
        $this->assertEquals('completed', $order->shipping_status);
        $this->assertEquals(OrderStatus::Completed, $order->order_status);
        $this->assertTrue($order->trackings()->where('status', 'completed')->exists());
    }

    /**
     * Test: Regular user TIDAK bisa akses dashboard ekspedisi — diredirect ke login ekspedisi
     */
    public function test_regular_user_cannot_access_expedition_dashboard(): void
    {
        // Acting as normal user via web guard — not expedition guard
        $response = $this->actingAs($this->buyer, 'web')->get(route('expedition.dashboard'));

        $response->assertRedirect(route('expedition.login'));
    }

    /**
     * Test: Expedition user TIDAK bisa akses admin panel — diredirect ke admin login
     */
    public function test_expedition_user_cannot_access_admin_panel(): void
    {
        $expeditionUser = User::create([
            'name' => 'JNE Guard Test',
            'email' => 'jne_guard@ruanglemari.com',
            'password' => bcrypt('password123'),
            'player_tag' => 'jne_guard',
            'is_admin' => false,
            'is_expedition' => true,
            'courier_code' => 'jne',
        ]);

        $response = $this->actingAs($expeditionUser, 'expedition')->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }

    /**
     * Test: Expedition login page renders correctly
     */
    public function test_expedition_login_page_renders(): void
    {
        $response = $this->get(route('expedition.login'));

        $response->assertStatus(200);
        $response->assertSee('Portal Ekspedisi');
        $response->assertSee('Masuk Portal Ekspedisi');
    }

    /**
     * Test: Halaman tracking user tidak menampilkan link Portal Ekspedisi
     */
    public function test_user_tracking_page_hides_expedition_portal_link(): void
    {
        $order = Order::create([
            'order_number' => 'RP-20261126-NOEXP',
            'user_id' => $this->buyer->id,
            'player_tag' => 'buyer@test.com',
            'total_price' => 162000,
            'payment_method' => 'qris',
            'payment_status' => PaymentStatus::Paid->value,
            'order_status' => OrderStatus::Processing->value,
            'shipping_courier' => 'JNE Express',
            'shipping_service' => 'REG (Reguler)',
            'shipping_cost' => 12000,
            'tracking_number' => 'RL-JNE-261126-88888',
            'shipping_status' => 'shipped',
            'shipping_address' => 'Jl. Sudirman No. 1',
            'recipient_name' => 'Buyer Test',
        ]);

        $response = $this->actingAs($this->buyer, 'web')->get(route('orders.tracking', $order->order_number));

        $response->assertStatus(200);
        $response->assertDontSee('Portal Ekspedisi');
        $response->assertDontSee(route('expedition.dashboard'));
    }

    /**
     * Test: 1 Brand ekspedisi hanya bisa melihat dan mengelola paket miliknya sendiri + bisa cari resi
     */
    public function test_expedition_is_locked_to_own_brand_and_supports_resi_search(): void
    {
        $jneUser = User::create([
            'name' => 'JNE Locked Officer',
            'email' => 'jne_locked@ruanglemari.com',
            'password' => bcrypt('password123'),
            'player_tag' => 'jne_locked',
            'is_admin' => false,
            'is_expedition' => true,
            'courier_code' => 'jne',
        ]);

        $jneOrder1 = Order::create([
            'order_number' => 'RP-20261126-JNE101',
            'user_id' => $this->buyer->id,
            'player_tag' => 'buyer@test.com',
            'total_price' => 162000,
            'payment_method' => 'qris',
            'payment_status' => PaymentStatus::Paid->value,
            'order_status' => OrderStatus::Processing->value,
            'shipping_courier' => 'JNE Express',
            'shipping_service' => 'REG (Reguler)',
            'shipping_cost' => 12000,
            'tracking_number' => 'RL-JNE-261126-AAA11',
            'shipping_status' => 'processing',
            'shipping_address' => 'Jl. Merdeka 1',
            'recipient_name' => 'Andi JNE',
        ]);

        $jneOrder2 = Order::create([
            'order_number' => 'RP-20261126-JNE102',
            'user_id' => $this->buyer->id,
            'player_tag' => 'buyer@test.com',
            'total_price' => 162000,
            'payment_method' => 'qris',
            'payment_status' => PaymentStatus::Paid->value,
            'order_status' => OrderStatus::Processing->value,
            'shipping_courier' => 'JNE Express',
            'shipping_service' => 'REG (Reguler)',
            'shipping_cost' => 12000,
            'tracking_number' => 'RL-JNE-261126-BBB22',
            'shipping_status' => 'processing',
            'shipping_address' => 'Jl. Merdeka 2',
            'recipient_name' => 'Budi JNE',
        ]);

        $jntOrder = Order::create([
            'order_number' => 'RP-20261126-JNT999',
            'user_id' => $this->buyer->id,
            'player_tag' => 'buyer@test.com',
            'total_price' => 160000,
            'payment_method' => 'qris',
            'payment_status' => PaymentStatus::Paid->value,
            'order_status' => OrderStatus::Processing->value,
            'shipping_courier' => 'J&T Express',
            'shipping_service' => 'EZ (Standar)',
            'shipping_cost' => 10000,
            'tracking_number' => 'RL-JNT-261126-ZZZ99',
            'shipping_status' => 'processing',
            'shipping_address' => 'Jl. Sudirman 99',
            'recipient_name' => 'Citra JNT',
        ]);

        // 1. JNE hanya lihat order JNE, tidak bisa lihat JNT meski coba query ?courier=jnt
        $resp = $this->actingAs($jneUser, 'expedition')->get(route('expedition.dashboard', ['courier' => 'jnt']));
        $resp->assertStatus(200);
        $resp->assertSee('RL-JNE-261126-AAA11');
        $resp->assertSee('RL-JNE-261126-BBB22');
        $resp->assertDontSee('RL-JNT-261126-ZZZ99');

        // 2. Cari resi spesifik di portal ekspedisi
        $searchResp = $this->actingAs($jneUser, 'expedition')->get(route('expedition.dashboard', ['q' => 'BBB22']));
        $searchResp->assertStatus(200);
        $searchResp->assertSee('RL-JNE-261126-BBB22');
        $searchResp->assertDontSee('RL-JNE-261126-AAA11');

        // 3. JNE tidak bisa mengubah status order milik J&T (403 Forbidden)
        $forbiddenResp = $this->actingAs($jneUser, 'expedition')->post(route('expedition.complete', $jntOrder->id));
        $forbiddenResp->assertStatus(403);
    }

    /**
     * Test: Admin dashboard, orders index, dan order show render tanpa error enum
     */
    public function test_admin_dashboard_and_orders_pages_render_without_error(): void
    {
        $admin = Admin::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin_view_test@ruanglemari.com',
        ]);

        $order = Order::create([
            'order_number' => 'RP-20261126-ADM1',
            'user_id' => $this->buyer->id,
            'player_tag' => 'buyer@test.com',
            'total_price' => 162000,
            'payment_method' => 'qris',
            'payment_status' => PaymentStatus::Paid->value,
            'order_status' => OrderStatus::Processing->value,
            'shipping_courier' => 'JNE Express',
            'shipping_service' => 'REG (Reguler)',
            'shipping_cost' => 12000,
            'tracking_number' => 'RL-JNE-261126-ADM01',
            'shipping_status' => 'processing',
        ]);

        $this->actingAs($admin, 'admin')->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin, 'admin')->get(route('admin.orders.index'))->assertStatus(200);
        $this->actingAs($admin, 'admin')->get(route('admin.orders.show', $order->id))->assertStatus(200);
    }
}
