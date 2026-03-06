<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->after('order_number');
            $table->boolean('invoice_printed')->default(false)->after('invoice_number');
            $table->text('order_notes')->nullable()->after('additional_notes');
            $table->text('item_comments')->nullable()->after('order_notes');
            $table->text('admin_comments')->nullable()->after('item_comments');
            $table->string('delivery_route')->nullable()->after('admin_comments');
            $table->string('source_channel')->nullable()->after('delivery_route');
            $table->string('confirmed_status')->nullable()->after('status');
            $table->string('packing_status')->nullable()->after('confirmed_status');
            $table->boolean('is_vip')->default(false)->after('is_favorite');
            $table->string('assigned_to')->nullable()->after('is_vip');

            $table->index('delivery_route');
            $table->index('confirmed_status');
            $table->index('packing_status');
        });
    }

    public function down(): void
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropIndex(['delivery_route']);
            $table->dropIndex(['confirmed_status']);
            $table->dropIndex(['packing_status']);

            $table->dropColumn([
                'invoice_number',
                'invoice_printed',
                'order_notes',
                'item_comments',
                'admin_comments',
                'delivery_route',
                'source_channel',
                'confirmed_status',
                'packing_status',
                'is_vip',
                'assigned_to',
            ]);
        });
    }
};
