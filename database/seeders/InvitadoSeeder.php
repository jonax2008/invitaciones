<?php

namespace Database\Seeders;

use App\Models\Evento;
use App\Models\Invitado;
use Illuminate\Database\Seeder;

class InvitadoSeeder extends Seeder
{
    public function run(): void
    {
        $eventos = Evento::all();

        foreach ($eventos as $evento) {
            Invitado::factory()->count(rand(5, 15))->create([
                'evento_id' => $evento->id,
            ]);
        }
    }
}
