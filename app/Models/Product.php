<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public const TECHNIQUES = [
        'sublimacion' => 'Sublimación Térmica Directa',
        'dtf' => 'DTF Textil HD',
        'vinil' => 'Vinil Textil & Reflectivo',
    ];

    /** slug => [etiqueta, color hexadecimal de muestra] */
    public const COLORS = [
        'blanco' => ['Blanco Brillante', '#FFFFFF'],
        'negro' => ['Negro Mate', '#0F172A'],
        'mix' => ['Blanco / Color Mix', '#DB2777'],
        'terracota' => ['Terracota Frozen', '#C2693F'],
    ];

    public const SORTS = [
        'popularidad' => 'Destacados',
        'precio_asc' => 'Precio: menor a mayor',
        'precio_desc' => 'Precio: mayor a menor',
        'rating' => 'Mejor calificados',
        'nuevos' => 'Más recientes',
    ];

    protected $fillable = [
        'category_id', 'sku', 'name', 'slug', 'subtitle', 'description',
        'technique', 'base_color', 'is_immediate', 'is_batch',
        'price', 'price_unit', 'stock', 'rating', 'reviews_count', 'popularity',
        'badge', 'badge_style', 'art', 'tone', 'image_path', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'rating' => 'decimal:1',
            'is_immediate' => 'boolean',
            'is_batch' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Precio sin decimales cuando es entero: $95 en lugar de $95.00 */
    public function getPriceLabelAttribute(): string
    {
        $price = (float) $this->price;

        return '$'.number_format($price, floor($price) == $price ? 0 : 2);
    }

    public function getTechniqueLabelAttribute(): string
    {
        return self::TECHNIQUES[$this->technique] ?? $this->technique;
    }
}
