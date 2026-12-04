<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('sku', 40)->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('subtitle', 80);          // ej. "Sublimación Directa • 11oz"
            $table->text('description');

            // Filtros del catálogo
            $table->string('technique', 20)->index();   // sublimacion | dtf | vinil
            $table->string('base_color', 20)->index();  // blanco | negro | mix | terracota
            $table->boolean('is_immediate')->default(true);  // stock físico
            $table->boolean('is_batch')->default(false);     // producción por lote / maquila

            // Precio y existencias
            $table->decimal('price', 8, 2)->index();
            $table->string('price_unit', 20)->default('pieza');
            $table->unsignedInteger('stock')->default(0);

            // Reputación
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedInteger('popularity')->default(0)->index();

            // Presentación (distintivo de la tarjeta e ilustración del producto)
            $table->string('badge', 30)->nullable();
            $table->string('badge_style', 20)->default('primary'); // primary | secondary | tertiary
            $table->string('art', 20)->default('mug');
            $table->string('tone', 20)->default('blue');

            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
