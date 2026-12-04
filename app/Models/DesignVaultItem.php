<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesignVaultItem extends Model
{
    protected $fillable = [
        'user_id', 'filename', 'dimension_tag', 'icc_profile', 'status', 'art', 'tone',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
