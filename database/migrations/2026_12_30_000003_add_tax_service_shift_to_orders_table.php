<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('tax_amount', 12, 2)->default(0)->after('subtotal');
            $table->decimal('service_amount', 12, 2)->default(0)->after('tax_amount');
            $table->foreignId('shift_id')->nullable()->after('order_status')->constrained('cashier_shifts')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['shift_id']);
            $table->dropColumn(['tax_amount', 'service_amount', 'shift_id']);
        });
    }
};
