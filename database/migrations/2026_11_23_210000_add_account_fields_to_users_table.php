<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Campos de cuenta de Sublistation (registro e inicio de sesión).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Datos capturados en el registro
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('state', 60)->nullable()->after('phone');

            // personal = independiente | negocio = tienda / taller / agencia
            $table->string('account_type', 20)->default('personal')->after('state');

            // cliente = comprador | operador = personal POS del taller
            $table->string('role', 20)->default('cliente')->after('account_type')->index();

            // Consentimientos y trazabilidad
            $table->timestamp('terms_accepted_at')->nullable()->after('password');
            $table->boolean('marketing_opt_in')->default(false)->after('terms_accepted_at');
            $table->timestamp('last_login_at')->nullable()->after('marketing_opt_in');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn([
                'phone',
                'state',
                'account_type',
                'role',
                'terms_accepted_at',
                'marketing_opt_in',
                'last_login_at',
            ]);
        });
    }
};
