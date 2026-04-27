<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@invitaciones.com',
            'password' => bcrypt('password'),
            'rol' => 'administrador',
            'evento_id' => null,
        ]);

        User::create([
            'name' => 'Admin Evento Demo',
            'email' => 'evento@invitaciones.com',
            'password' => bcrypt('password'),
            'rol' => 'administrador_evento',
            'evento_id' => null,
        ]);

        User::factory()->count(3)->administradorEvento()->create();
    }
}
