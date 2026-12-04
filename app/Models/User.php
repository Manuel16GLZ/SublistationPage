<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_CLIENTE = 'cliente';
    public const ROLE_OPERADOR = 'operador';
    public const ROLE_ADMIN = 'admin';

    public const TYPE_PERSONAL = 'personal';
    public const TYPE_NEGOCIO = 'negocio';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'avatar_path',
        'email',
        'phone',
        'state',
        'company_name',
        'rfc',
        'razon_social',
        'regimen_fiscal',
        'uso_cfdi',
        'address',
        'wallet_balance',
        'discount_rate',
        'account_type',
        'role',
        'password',
        'terms_accepted_at',
        'marketing_opt_in',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'last_login_at' => 'datetime',
            'marketing_opt_in' => 'boolean',
            'wallet_balance' => 'decimal:2',
            'password' => 'hashed',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->latest();
    }

    public function designVaultItems(): HasMany
    {
        return $this->hasMany(DesignVaultItem::class)->latest();
    }

    public function isOperador(): bool
    {
        return $this->role === self::ROLE_OPERADOR;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isNegocio(): bool
    {
        return $this->account_type === self::TYPE_NEGOCIO;
    }
}
