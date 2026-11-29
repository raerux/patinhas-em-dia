<?php

namespace Database\Seeders;

use App\Enums\Recorrencia;
use App\Enums\TipoCuidado;
use App\Models\Cuidado;
use App\Models\Lembrete;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Dados de demonstração: php artisan db:seed
 * Login: tutor@exemplo.com / senha123
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tutor = User::create([
            'name' => 'Israel Siqueira Miranda',
            'email' => 'tutor@exemplo.com',
            'password' => 'senha123',
            'notificar_email' => true,
            'termos_aceitos_em' => now(),
        ]);

        $thor = Pet::create([
            'user_id' => $tutor->id, 'nome' => 'Thor', 'especie' => 'Cão', 'raca' => 'SRD', 'sexo' => 'macho',
            'data_nascimento' => now()->subYears(4)->subMonths(3)->toDateString(), 'peso_kg' => 14.2,
            'observacoes' => 'Alergia a frango. Usa ração hipoalergênica.',
        ]);
        $luna = Pet::create([
            'user_id' => $tutor->id, 'nome' => 'Luna', 'especie' => 'Gato', 'raca' => 'Siamês', 'sexo' => 'femea',
            'idade_aproximada' => '2 anos', 'peso_kg' => 3.85,
        ]);

        $registros = [
            [$thor, TipoCuidado::Alimentacao, 2, ['observacao' => 'Ração da manhã, 150 g.']],
            [$thor, TipoCuidado::Passeio, 5, ['observacao' => '40 minutos na praça.']],
            [$thor, TipoCuidado::Medicacao, 26, ['medicamento' => 'Apoquel 16 mg', 'dose' => '1/2 comprimido']],
            [$thor, TipoCuidado::Peso, 72, ['peso_kg' => 14.2]],
            [$thor, TipoCuidado::Vacina, 24 * 20, ['observacao' => 'V10, reforço anual.']],
            [$thor, TipoCuidado::Vermifugo, 24 * 35, ['observacao' => 'Drontal Plus.']],
            [$thor, TipoCuidado::Peso, 24 * 40, ['peso_kg' => 13.6]],
            [$thor, TipoCuidado::Observacao, 24 * 3, ['observacao' => 'Coçando a orelha esquerda à noite.']],
            [$luna, TipoCuidado::Higiene, 30, ['observacao' => 'Escovação.']],
            [$luna, TipoCuidado::Consulta, 24 * 12, ['observacao' => 'Check-up. Tudo normal.']],
        ];
        foreach ($registros as [$pet, $tipo, $horasAtras, $extra]) {
            Cuidado::create(['pet_id' => $pet->id, 'tipo' => $tipo, 'realizado_em' => now()->subHours($horasAtras)] + $extra);
        }

        $proximo8h = now()->addMinutes(40)->startOfMinute();
        Lembrete::create([
            'pet_id' => $thor->id, 'titulo' => 'Apoquel', 'tipo' => TipoCuidado::Medicacao,
            'primeira_ocorrencia' => $proximo8h, 'proxima_ocorrencia' => $proximo8h,
            'recorrencia' => Recorrencia::Horas, 'intervalo_horas' => 12,
            'termina_em' => now()->addDays(10)->toDateString(), 'ativo' => true,
        ]);
        $vencido = now()->subHours(2)->startOfMinute();
        Lembrete::create([
            'pet_id' => $luna->id, 'titulo' => 'Ração úmida', 'tipo' => TipoCuidado::Alimentacao,
            'primeira_ocorrencia' => $vencido, 'proxima_ocorrencia' => $vencido,
            'recorrencia' => Recorrencia::Diaria, 'ativo' => true,
        ]);
        $vermifugo = now()->addDays(25)->setTime(9, 0);
        Lembrete::create([
            'pet_id' => $thor->id, 'titulo' => 'Vermífugo', 'tipo' => TipoCuidado::Vermifugo,
            'primeira_ocorrencia' => $vermifugo, 'proxima_ocorrencia' => $vermifugo,
            'recorrencia' => Recorrencia::Mensal, 'ativo' => true,
        ]);
    }
}
