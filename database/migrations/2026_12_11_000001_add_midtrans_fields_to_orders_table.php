<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('midtrans_order_id')->nullable()->unique()->after('pickup_code');
            $table->string('snap_token')->nullable()->after('midtrans_order_id');
            $table->text('snap_redirect_url')->nullable()->after('snap_token');
            $table->string('payment_status')->nullable()->after('snap_redirect_url');
            $table->string('payment_type')->nullable()->after('payment_status');
            $table->string('midtrans_transaction_id')->nullable()->after('payment_type');
            $table->timestamp('paid_at')->nullable()->after('midtrans_transaction_id');
            $table->json('midtrans_payload')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['midtrans_order_id']);
            $table->dropColumn([
                'midtrans_order_id', 'snap_token', 'snap_redirect_url', 'payment_status',
                'payment_type', 'midtrans_transaction_id', 'paid_at', 'midtrans_payload',
            ]);
        });
    }
};
