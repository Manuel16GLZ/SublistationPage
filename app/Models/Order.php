<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'folio', 'status', 'step', 'shipping_method', 'shipping_cost',
        'recipient_name', 'recipient_phone', 'shipping_address',
        'requires_invoice', 'rfc', 'razon_social', 'regimen_fiscal', 'uso_cfdi',
        'payment_method', 'coupon_code', 'discount_amount', 'subtotal', 'tax_amount',
        'total', 'notes', 'tracking_code', 'estimated_delivery',
        'stripe_session_id', 'payment_status', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'requires_invoice' => 'boolean',
            'shipping_cost' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
