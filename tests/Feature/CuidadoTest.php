<?php

namespace Tests\Feature;

use App\Enums\TipoCuidado;
use App\Models\Cuidado;
use App\Models\Pet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * US-003 — Registrar os cuidados do dia (RF-006, RF-007, RN-003, RN-007).
 */
class CuidadoTest extends TestCase
{
    use RefreshDatabase;

    public function test_ca_003_1_registro_rapido_usa_data_e_hora_atuais_e_aparece_no_topo_do_historico(): void
    {
        $this->travelTo('2026-10-14 08:30:00');
        $pet = Pet::factory()->create();
        Cuidado::factory()->for($pet)->create(['tipo' => TipoCuidado::Alimentacao, 'realizado_em' => '2026-10-13 20:00']);

        // Três interações: pet, tipo e salvar (RNF-006).
        $this->actingAs($pet->user)->post('/cuidados', [
            'origem' => 'painel', 'pet_id' => $pet->id, 'tipo' => 'passeio',
        ])->assertRedirect(route('painel'))->assertSessionHasNoErrors();

        $novo = Cuidado::latest('id')->first();
        $this->assertSame('2026-10-14 08:30', $novo->realizado_em->format('Y-m-d H:i'));

        $this->actingAs($pet->user)->get("/pets/{$pet->id}/historico")
            ->assertOk()
            ->assertSeeInOrder(['Passeio', '14/10/2026 às 08:30', 'Alimentação', '13/10/2026 às 20:00']);
    }

    public function test_ca_003_2_data_futura_e_rejeitada(): void
    {
        $this->travelTo('2026-10-14 08:30:00');
        $pet = Pet::factory()->create();

        $this->actingAs($pet->user)->post('/cuidados', [
            'pet_id' => $pet->id, 'tipo' => 'passeio', 'realizado_em' => '2026-10-14 09:00',
        ])->assertSessionHasErrors([
            'realizado_em' => 'Só é possível registrar cuidados já realizados: use uma data e hora até agora.',
        ]);

        $this->assertSame(0, Cuidado::count());
    }

    public function test_ca_003_3_peso_zero_negativo_ou_com_mais_de_2_casas_nao_e_salvo(): void
    {
        $pet = Pet::factory()->create();

        foreach (['0', '-2', '4.567', ''] as $peso) {
            $this->actingAs($pet->user)->post('/cuidados', ['pet_id' => $pet->id, 'tipo' => 'peso', 'peso_kg' => $peso])
                ->assertSessionHasErrors('peso_kg');
        }
        $this->assertSame(0, Cuidado::count());

        $this->actingAs($pet->user)->post('/cuidados', ['pet_id' => $pet->id, 'tipo' => 'peso', 'peso_kg' => '14,25'])
            ->assertSessionHasNoErrors();
        $this->assertSame('14.25', (string) Cuidado::first()->peso_kg);
    }

    public function test_rf_006_medicacao_exige_medicamento_e_dose(): void
    {
        $pet = Pet::factory()->create();

        $this->actingAs($pet->user)->post('/cuidados', ['pet_id' => $pet->id, 'tipo' => 'medicacao'])
            ->assertSessionHasErrors(['medicamento' => 'Informe o nome do medicamento.', 'dose' => 'Informe a dose administrada.']);

        $this->actingAs($pet->user)->post('/cuidados', [
            'pet_id' => $pet->id, 'tipo' => 'medicacao', 'medicamento' => 'Apoquel', 'dose' => '1/2 comprimido',
        ])->assertSessionHasNoErrors();

        $this->assertSame('Apoquel — 1/2 comprimido', Cuidado::first()->detalhe());
    }

    public function test_campos_de_outro_tipo_sao_descartados(): void
    {
        $pet = Pet::factory()->create();

        $this->actingAs($pet->user)->post('/cuidados', [
            'pet_id' => $pet->id, 'tipo' => 'passeio', 'peso_kg' => '10', 'medicamento' => 'X', 'dose' => 'Y',
        ])->assertSessionHasNoErrors();

        $c = Cuidado::first();
        $this->assertNull($c->peso_kg);
        $this->assertNull($c->medicamento);
    }

    public function test_rn_003_nao_registra_cuidado_em_pet_de_outro_tutor(): void
    {
        $meu = Pet::factory()->create();
        $alheio = Pet::factory()->create();

        $this->actingAs($meu->user)->post('/cuidados', ['pet_id' => $alheio->id, 'tipo' => 'passeio'])
            ->assertSessionHasErrors(['pet_id' => 'Escolha um dos seus pets.']);
        $this->assertSame(0, Cuidado::count());
    }

    public function test_rf_007_editar_mostra_data_da_alteracao_e_excluir_remove(): void
    {
        $this->travelTo('2026-10-14 08:00:00');
        $cuidado = Cuidado::factory()->create(['tipo' => TipoCuidado::Passeio, 'realizado_em' => '2026-10-14 07:00']);
        $user = $cuidado->pet->user;

        $this->travelTo('2026-10-14 10:15:00');
        $this->actingAs($user)->put("/cuidados/{$cuidado->id}", [
            'pet_id' => $cuidado->pet_id, 'tipo' => 'passeio', 'realizado_em' => '2026-10-14 07:00', 'observacao' => '30 minutos',
        ])->assertRedirect(route('pets.historico', $cuidado->pet_id));

        $this->actingAs($user)->get("/pets/{$cuidado->pet_id}/historico")
            ->assertSee('30 minutos')
            ->assertSee('Alterado em 14/10/2026 às 10:15');

        $this->actingAs($user)->delete("/cuidados/{$cuidado->id}")->assertRedirect();
        $this->assertModelMissing($cuidado);
    }
}
