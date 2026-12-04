<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'author_name',
        'rating',
        'comment',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Recalcula el promedio y total de reseñas aprobadas de un producto.
     */
    public static function syncProductStats(Product $product): void
    {
        $approved = $product->reviews()->where('is_approved', true);
        $count = $approved->count();
        $avg = $count > 0 ? round((float) $approved->avg('rating'), 1) : 0;

        $product->update([
            'reviews_count' => $count,
            'rating' => $avg,
        ]);
    }
}
