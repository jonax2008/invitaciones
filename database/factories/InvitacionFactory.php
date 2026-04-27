<?php

namespace Database\Factories;

use App\Models\Evento;
use App\Models\Invitacion;
use App\Models\Invitado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invitacion>
 */
class InvitacionFactory extends Factory
{
    protected $model = Invitacion::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evento_id' => null,
            'invitado_id' => null,
            'texto_portada' => '¡Estás cordialmente invitado a mi fiesta de cumpleaños!',
            'mensaje_invitados' => 'Nos encantaría que nos acompañaras en este día especial. Habrá comida, música y mucha diversión.',
            'nombre_cumpleanero' => fake()->name(),
            'url_foto_cumpleanero' => fake()->optional()->imageUrl(400, 400, 'birthday'),
            'estado' => fake()->randomElement(['confirmada', 'pendiente']),
            'fecha_confirmacion' => fake()->optional()->dateTimeBetween('now', '+1 month'),
        ];
    }
}
