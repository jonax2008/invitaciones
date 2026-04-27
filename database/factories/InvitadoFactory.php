<?php

namespace Database\Factories;

use App\Models\Evento;
use App\Models\Invitado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invitado>
 */
class InvitadoFactory extends Factory
{
    protected $model = Invitado::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->name(),
            'cantidad_adultos' => fake()->numberBetween(1, 4),
            'cantidad_ninos' => fake()->numberBetween(0, 3),
            'evento_id' => null,
        ];
    }
}
