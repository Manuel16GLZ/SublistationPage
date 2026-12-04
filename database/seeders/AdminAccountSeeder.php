<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminAccountSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'locomotora@sublistation.mx'],
            [
                'name' => 'locomotora',
                'phone' => '5500000000',
                'state' => 'Ciudad de México',
                'company_name' => 'Sublistation Administración',
                'account_type' => User::TYPE_NEGOCIO,
                'role' => User::ROLE_ADMIN,
                'password' => 'locomotora',
                'terms_accepted_at' => now(),
                'marketing_opt_in' => false,
            ]
        );
    }
}
