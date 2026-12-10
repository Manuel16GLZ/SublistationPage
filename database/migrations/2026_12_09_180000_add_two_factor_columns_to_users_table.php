<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Segundo factor de autenticación (TOTP con Google Authenticator):
     * el secreto se guarda cifrado, los códigos de recuperación también,
     * y la fecha de confirmación marca que el segundo factor quedó activo.
     * Todo opcional: sin confirmación, el inicio de sesión no cambia.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // text y no string: el secreto se guarda cifrado y el valor
            // cifrado mide 256 caracteres, más que el límite de varchar(255).
            $table->text('two_factor_secret')->nullable()->after('password');
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at']);
        });
    }
};
