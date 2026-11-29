<?php

namespace Database\Factories;

use App\Enums\Recorrencia;
use App\Enums\TipoCuidado;
use App\Models\Lembrete;
use App\Models\Pet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lembrete>
 */
class LembreteFactory extends Factory
{
    public function definition(): array
    {
        $primeira = now()->addHour()->startOfMinute();

        return [
            'pet_id' => Pet::factory(),
            'titulo' => 'Antibiótico',
            'tipo' => TipoCuidado::Medicacao,
            'primeira_ocorrencia' => $primeira,
            'recorrencia' => Recorrencia::Unica,
            'intervalo_horas' => null,
            'termina_em' => null,
            'proxima_ocorrencia' => $primeira,
            'ativo' => true,
        ];
    }
}
