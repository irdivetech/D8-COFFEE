<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name')->default('DNEIGHTT COFFEE');
            $table->string('store_tagline')->default('Specialty Coffee & Slow Bar');
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('wifi_info')->nullable();
            $table->string('receipt_footer')->default('Terima kasih atas kunjungan Anda!');
            $table->boolean('tax_enabled')->default(false);
            $table->string('tax_label')->default('PB1');
            $table->decimal('tax_rate', 5, 2)->default(10.00);
            $table->boolean('service_enabled')->default(false);
            $table->decimal('service_rate', 5, 2)->default(5.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
