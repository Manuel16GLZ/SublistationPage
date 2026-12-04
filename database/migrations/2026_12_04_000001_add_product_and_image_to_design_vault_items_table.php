<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('design_vault_items', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->string('product_name', 160)->nullable()->after('product_id');
            $table->string('product_sku', 40)->nullable()->after('product_name');
            $table->string('product_slug', 160)->nullable()->after('product_sku');
            $table->string('color_label', 60)->nullable()->after('product_slug');
            $table->string('image_path', 255)->nullable()->after('filename');
        });
    }

    public function down(): void
    {
        Schema::table('design_vault_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_id');
            $table->dropColumn(['product_name', 'product_sku', 'product_slug', 'color_label', 'image_path']);
        });
    }
};
