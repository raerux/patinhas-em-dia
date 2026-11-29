<?php

namespace Database\Factories;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pet>
 */
class PetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nome' => fake()->randomElement(['Thor', 'Luna', 'Mel', 'Bob', 'Nina', 'Pipoca', 'Fred', 'Amora']),
            'especie' => fake()->randomElement(['Cão', 'Gato']),
            'raca' => fake()->randomElement([null, 'SRD', 'Poodle', 'Siamês', 'Shih-tzu']),
            'sexo' => fake()->randomElement(['macho', 'femea']),
            'data_nascimento' => fake()->dateTimeBetween('-12 years', '-3 months')->format('Y-m-d'),
            'peso_kg' => fake()->randomFloat(2, 2, 35),
        ];
    }
}
