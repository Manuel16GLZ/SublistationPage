<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\AsEncryptedCollection;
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
        'two_factor_secret',
        'two_factor_recovery_codes',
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
            'two_factor_confirmed_at' => 'datetime',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => AsEncryptedCollection::class,
            'marketing_opt_in' => 'boolean',
            'wallet_balance' => 'decimal:2',
            'password' => 'hashed',
        ];
    }

    /**
     * El segundo factor está activo solo cuando el secreto existe y el
     * usuario lo confirmó con un código de su app. Sin confirmar, el
     * inicio de sesión no pide nada.
     */
    public function hasEnabledTwoFactorAuthentication(): bool
    {
        return $this->two_factor_secret !== null && $this->two_factor_confirmed_at !== null;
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
