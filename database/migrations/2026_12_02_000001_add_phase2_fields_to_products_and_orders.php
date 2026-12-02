<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('gallery')->nullable()->after('image_path');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('idempotency_key', 64)->nullable()->unique()->after('order_number');
            $table->decimal('tax_rate', 5, 4)->default(0.2100)->after('subtotal');
            $table->decimal('tax_amount', 12, 2)->default(0)->after('tax_rate');
            $table->decimal('total', 12, 2)->default(0)->after('tax_amount');
            $table->text('internal_notes')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['idempotency_key']);
            $table->dropColumn(['idempotency_key', 'tax_rate', 'tax_amount', 'total', 'internal_notes']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('gallery');
        });
    }
};
