<?php

namespace Tests\Feature;

use App\Models\Cuidado;
use App\Models\Lembrete;
use App\Models\Ocorrencia;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * US-006 — Somente o tutor acessa os dados dos seus pets (RNF-003, RN-001).
 */
class AcessoTest extends TestCase
{
    use RefreshDatabase;

    public function test_ca_006_1_tutor_nao_ve_nem_altera_dados_de_outro_tutor(): void
    {
        $petDeB = Pet::factory()->create(['nome' => 'PetSecreto']);
        $cuidado = Cuidado::factory()->for($petDeB)->create();
        $lembrete = Lembrete::factory()->for($petDeB)->create();
        $ocorrencia = Ocorrencia::create(['lembrete_id' => $lembrete->id, 'previsto_para' => now()]);
        $tutorA = User::factory()->create();

        $this->actingAs($tutorA);

        foreach ([
            "/pets/{$petDeB->id}",
            "/pets/{$petDeB->id}/editar",
            "/pets/{$petDeB->id}/historico",
            "/pets/{$petDeB->id}/resumo.pdf?de=2026-01-01&ate=2026-12-31",
            "/cuidados/{$cuidado->id}/editar",
            "/lembretes/{$lembrete->id}/editar",
        ] as $url) {
            $this->get($url)->assertNotFound()->assertDontSee('PetSecreto');
        }

        $this->put("/pets/{$petDeB->id}", ['nome' => 'Hackeado', 'especie' => 'Cão'])->assertNotFound();
        $this->delete("/pets/{$petDeB->id}", ['confirmar' => '1'])->assertNotFound();
        $this->delete("/cuidados/{$cuidado->id}")->assertNotFound();
        $this->delete("/lembretes/{$lembrete->id}")->assertNotFound();
        $this->post("/ocorrencias/{$ocorrencia->id}/concluir")->assertNotFound();
        $this->post("/lembretes/{$lembrete->id}/concluir")->assertNotFound();

        $this->assertSame('PetSecreto', $petDeB->fresh()->nome);
        $this->assertModelExists($cuidado);
        $this->assertModelExists($lembrete);
    }

    public function test_listas_mostram_somente_os_pets_do_proprio_tutor(): void
    {
        Pet::factory()->create(['nome' => 'PetDeOutro']);
        $meu = Pet::factory()->create(['nome' => 'MeuPet']);

        $this->actingAs($meu->user)->get('/pets')->assertSee('MeuPet')->assertDontSee('PetDeOutro');
        $this->actingAs($meu->user)->get('/painel')->assertDontSee('PetDeOutro');
    }

    public function test_ca_006_2_visitante_e_redirecionado_para_o_login(): void
    {
        $pet = Pet::factory()->create();

        foreach (['/painel', '/pets', "/pets/{$pet->id}", "/pets/{$pet->id}/historico", '/lembretes', '/cuidados/novo', '/conta'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_rnf_003_sessao_expira_apos_120_minutos_sem_atividade(): void
    {
        $this->assertSame(120, config('session.lifetime'));
        $this->assertFalse((bool) config('session.expire_on_close'));
    }
}
