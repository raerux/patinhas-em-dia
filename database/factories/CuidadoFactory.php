<?php

namespace Database\Factories;

use App\Enums\TipoCuidado;
use App\Models\Cuidado;
use App\Models\Pet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cuidado>
 */
class CuidadoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pet_id' => Pet::factory(),
            'tipo' => TipoCuidado::Passeio,
            'realizado_em' => now()->subHours(fake()->numberBetween(1, 200)),
            'observacao' => null,
        ];
    }
}
