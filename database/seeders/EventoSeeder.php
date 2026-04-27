<?php

namespace Database\Seeders;

use App\Models\Evento;
use Illuminate\Database\Seeder;

class EventoSeeder extends Seeder
{
    public function run(): void
    {
        $eventos = [
            [
                'nombre' => 'Cumpleaños de Sofía',
                'fecha' => '2026-05-15',
                'hora' => '18:00:00',
                'link_maps' => 'https://maps.google.com/?q=Parque+Central+CDMX',
            ],
            [
                'nombre' => 'Cumpleaños de Lucas',
                'fecha' => '2026-06-20',
                'hora' => '17:30:00',
                'link_maps' => 'https://maps.google.com/?q=Sala+de+Fiestas+Guadalajara',
            ],
            [
                'nombre' => 'Bautizo de Emma',
                'fecha' => '2026-07-10',
                'hora' => '12:00:00',
                'link_maps' => 'https://maps.google.com/?q=Iglesia+San+Miguel+Monterrey',
            ],
        ];

        foreach ($eventos as $evento) {
            Evento::create($evento);
        }

        Evento::factory()->count(7)->create();
    }
}
