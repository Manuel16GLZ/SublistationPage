<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('company_name', 120)->nullable()->after('state');
            $table->string('rfc', 20)->nullable()->after('company_name');
            $table->string('razon_social', 160)->nullable()->after('rfc');
            $table->string('regimen_fiscal', 100)->nullable()->after('razon_social');
            $table->string('uso_cfdi', 80)->nullable()->after('regimen_fiscal');
            $table->string('address', 255)->nullable()->after('uso_cfdi');
            $table->decimal('wallet_balance', 10, 2)->default(0)->after('address');
            $table->unsignedTinyInteger('discount_rate')->default(10)->after('wallet_balance');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('folio', 32)->unique();
            $table->string('status', 30)->default('en_prensa')->index();
            $table->unsignedTinyInteger('step')->default(3); // 1..5
            $table->string('shipping_method', 30)->default('recoleccion');
            $table->decimal('shipping_cost', 8, 2)->default(0);
            $table->string('recipient_name', 120);
            $table->string('recipient_phone', 25);
            $table->string('shipping_address', 255)->nullable();
            $table->boolean('requires_invoice')->default(false);
            $table->string('rfc', 20)->nullable();
            $table->string('razon_social', 160)->nullable();
            $table->string('regimen_fiscal', 100)->nullable();
            $table->string('uso_cfdi', 80)->nullable();
            $table->string('payment_method', 30)->default('tarjeta');
            $table->string('coupon_code', 30)->nullable();
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->string('notes', 500)->nullable();
            $table->string('tracking_code', 40)->nullable();
            $table->string('estimated_delivery', 80)->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sku', 40);
            $table->string('name');
            $table->string('technique_label', 120)->nullable();
            $table->string('art', 20)->default('mug');
            $table->string('base_color', 20)->default('blanco');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('line_total', 10, 2);
            $table->string('stage_label', 60)->default('En Mesa Pre-Prensa');
            $table->timestamps();
        });

        Schema::create('design_vault_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('filename', 140);
            $table->string('dimension_tag', 60);
            $table->string('icc_profile', 100);
            $table->string('status', 60)->default('Aprobado 300 DPI');
            $table->string('art', 20)->default('mug');
            $table->string('tone', 20)->default('blue');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_vault_items');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'company_name', 'rfc', 'razon_social', 'regimen_fiscal',
                'uso_cfdi', 'address', 'wallet_balance', 'discount_rate',
            ]);
        });
    }
};
