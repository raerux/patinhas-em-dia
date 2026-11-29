<?php

namespace Tests\Feature;

use App\Enums\TipoCuidado;
use App\Models\Cuidado;
use App\Models\Pet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * US-005 — Consultar o histórico e gerar o resumo (RF-008, RF-009).
 */
class HistoricoTest extends TestCase
{
    use RefreshDatabase;

    private Pet $pet;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-10-14 12:00:00');
        $this->pet = Pet::factory()->create();

        $registros = [
            ['2026-10-01 08:00', TipoCuidado::Vacina, 'Vacina antiga'],
            ['2026-10-10 08:00', TipoCuidado::Medicacao, 'Remédio dia 10'],
            ['2026-10-11 08:00', TipoCuidado::Passeio, 'Passeio dia 11'],
            ['2026-10-12 08:00', TipoCuidado::Medicacao, 'Remédio dia 12'],
        ];
        foreach ($registros as [$quando, $tipo, $obs]) {
            Cuidado::factory()->for($this->pet)->create(['realizado_em' => $quando, 'tipo' => $tipo, 'observacao' => $obs]);
        }
    }

    public function test_ca_005_1_filtra_por_periodo_e_tipo_do_mais_recente_para_o_mais_antigo(): void
    {
        $this->actingAs($this->pet->user)
            ->get("/pets/{$this->pet->id}/historico?de=2026-10-05&ate=2026-10-14&tipos[]=medicacao")
            ->assertOk()
            ->assertSeeInOrder(['Remédio dia 12', 'Remédio dia 10'])
            ->assertDontSee('Passeio dia 11')
            ->assertDontSee('Vacina antiga');
    }

    public function test_ca_005_2_mensagem_quando_nenhum_registro_atende_ao_filtro(): void
    {
        $this->actingAs($this->pet->user)
            ->get("/pets/{$this->pet->id}/historico?tipos[]=higiene")
            ->assertOk()
            ->assertSee('Nenhum registro encontrado para os filtros selecionados.');
    }

    public function test_ca_005_3_gera_resumo_em_pdf_do_periodo(): void
    {
        $resposta = $this->actingAs($this->pet->user)
            ->get("/pets/{$this->pet->id}/resumo.pdf?de=2026-10-01&ate=2026-10-14");

        $resposta->assertOk();
        $this->assertSame('application/pdf', $resposta->headers->get('content-type'));
        $this->assertStringContainsString('.pdf', $resposta->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF', $resposta->getContent());
    }

    public function test_resumo_exige_periodo_valido(): void
    {
        $this->actingAs($this->pet->user)
            ->get("/pets/{$this->pet->id}/resumo.pdf?de=2026-10-14&ate=2026-10-01")
            ->assertSessionHasErrors('ate');
    }
}
