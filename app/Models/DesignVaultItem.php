<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesignVaultItem extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'product_name',
        'product_sku',
        'product_slug',
        'color_label',
        'filename',
        'image_path',
        'dimension_tag',
        'icc_profile',
        'status',
        'art',
        'tone',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
