<?php

namespace Database\Seeders;

use App\Models\Invitado;
use App\Models\Invitacion;
use Illuminate\Database\Seeder;

class InvitacionSeeder extends Seeder
{
    public function run(): void
    {
        $invitados = Invitado::all();

        foreach ($invitados as $invitado) {
            Invitacion::factory()->create([
                'evento_id' => $invitado->evento_id,
                'invitado_id' => $invitado->id,
            ]);
        }
    }
}
