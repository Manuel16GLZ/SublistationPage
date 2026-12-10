<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * La columna del secreto pasa de varchar(255) a text: el secreto se
     * guarda cifrado con la llave de la app y el valor cifrado mide 256
     * caracteres, uno más que el límite de varchar(255). MySQL lo rechazaba
     * con "Data too long for column 'two_factor_secret'" al activar el
     * segundo factor. Los códigos de recuperación ya eran text.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('two_factor_secret')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('two_factor_secret')->nullable()->change();
        });
    }
};
