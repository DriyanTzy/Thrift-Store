<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_courier')->default('JNE Express')->after('payment_method');
            $table->string('shipping_service')->default('Reguler')->after('shipping_courier');
            $table->decimal('shipping_cost', 12, 2)->default(12000)->after('shipping_service');
            $table->string('tracking_number')->nullable()->after('shipping_cost');
            $table->string('shipping_status')->default('pending')->after('tracking_number');
            $table->text('shipping_address')->nullable()->after('shipping_status');
            $table->string('recipient_name')->nullable()->after('shipping_address');
            $table->string('recipient_phone')->nullable()->after('recipient_name');
            $table->timestamp('delivered_at')->nullable()->after('recipient_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_courier',
                'shipping_service',
                'shipping_cost',
                'tracking_number',
                'shipping_status',
                'shipping_address',
                'recipient_name',
                'recipient_phone',
                'delivered_at',
            ]);
        });
    }
};
