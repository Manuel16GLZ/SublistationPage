<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class NpcAccountSeeder extends Seeder
{
    public function run(): void
    {
        // Cuenta de prueba solicitada: nombre "npc", correo y contraseña iguales ("npc@npc.com")
        User::updateOrCreate(
            ['email' => 'npc@npc.com'],
            [
                'name' => 'npc',
                'phone' => '5512345678',
                'state' => 'Coahuila',
                'company_name' => 'Estudio Creativo NPC',
                'rfc' => 'NPCE950101H10',
                'razon_social' => 'ESTUDIO CREATIVO NPC',
                'regimen_fiscal' => '626 - Régimen Simplificado de Confianza (RESICO)',
                'uso_cfdi' => 'G03 - Gastos en general',
                'address' => 'Blvd. Independencia #1240, Col. Centro, Torreón, Coahuila',
                'wallet_balance' => 0.00,
                'discount_rate' => 10,
                'account_type' => User::TYPE_NEGOCIO,
                'role' => User::ROLE_CLIENTE,
                'password' => 'npc@npc.com',
                'terms_accepted_at' => now(),
                'marketing_opt_in' => true,
            ]
        );
    }
}
