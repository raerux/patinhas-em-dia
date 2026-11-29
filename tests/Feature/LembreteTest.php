<?php

namespace Tests\Feature;

use App\Enums\Recorrencia;
use App\Enums\TipoCuidado;
use App\Models\Cuidado;
use App\Models\Lembrete;
use App\Models\Ocorrencia;
use App\Models\Pet;
use App\Notifications\LembreteNotification;
use App\Services\LembreteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * US-004 — Receber lembretes de medicação, vacina e vermífugo (RF-010, RF-011, RF-012, RNF-009, RN-004, RN-005).
 */
class LembreteTest extends TestCase
{
    use RefreshDatabase;

    private function criarLembrete(Pet $pet, string $primeira, array $extra = []): Lembrete
    {
        return Lembrete::factory()->for($pet)->create(array_merge([
            'primeira_ocorrencia' => $primeira,
            'proxima_ocorrencia' => $primeira,
        ], $extra));
    }

    public function test_rf_010_cria_lembrete_recorrente(): void
    {
        $this->travelTo('2026-10-14 08:00:00');
        $pet = Pet::factory()->create();

        $this->actingAs($pet->user)->post('/lembretes', [
            'pet_id' => $pet->id, 'titulo' => 'Antibiótico', 'tipo' => 'medicacao',
            'primeira_ocorrencia' => '2026-10-14 09:00', 'recorrencia' => 'horas', 'intervalo_horas' => 8,
            'termina_em' => '2026-10-20',
        ])->assertRedirect(route('lembretes.index'))->assertSessionHasNoErrors();

        $l = Lembrete::first();
        $this->assertSame('2026-10-14 09:00', $l->proxima_ocorrencia->format('Y-m-d H:i'));
        $this->assertSame(8, $l->intervalo_horas);
        $this->assertTrue($l->ativo);
    }

    public function test_rn_004_primeira_ocorrencia_no_passado_e_termino_anterior_sao_rejeitados(): void
    {
        $this->travelTo('2026-10-14 08:00:00');
        $pet = Pet::factory()->create();
        $base = ['pet_id' => $pet->id, 'titulo' => 'Vacina', 'tipo' => 'vacina', 'recorrencia' => 'diaria'];

        $this->actingAs($pet->user)->post('/lembretes', $base + ['primeira_ocorrencia' => '2026-10-14 07:59'])
            ->assertSessionHasErrors(['primeira_ocorrencia' => 'A primeira ocorrência deve ser depois do momento atual.']);

        $this->actingAs($pet->user)->post('/lembretes', $base + ['primeira_ocorrencia' => '2026-10-15 09:00', 'termina_em' => '2026-10-14'])
            ->assertSessionHasErrors('termina_em');

        $this->actingAs($pet->user)->post('/lembretes', array_merge($base, ['recorrencia' => 'horas', 'primeira_ocorrencia' => '2026-10-15 09:00']))
            ->assertSessionHasErrors('intervalo_horas');

        $this->assertSame(0, Lembrete::count());
    }

    public function test_ca_004_1_lembrete_do_dia_aparece_no_painel(): void
    {
        $this->travelTo('2026-10-14 08:00:00');
        $pet = Pet::factory()->create(['nome' => 'Thor']);
        $this->criarLembrete($pet, '2026-10-14 18:00', ['titulo' => 'Vermífugo mensal']);
        $this->criarLembrete($pet, '2026-10-15 08:00', ['titulo' => 'Lembrete de amanhã']);

        $this->actingAs($pet->user)->get('/painel')
            ->assertOk()
            ->assertSeeInOrder(['Para hoje', '18:00', 'Vermífugo mensal', 'Thor'])
            ->assertDontSee('Lembrete de amanhã');
    }

    public function test_ca_004_2_email_enviado_com_atraso_maximo_de_5_minutos(): void
    {
        Notification::fake();
        $this->travelTo('2026-10-14 08:00:00');
        $pet = Pet::factory()->create();
        $this->criarLembrete($pet, '2026-10-14 09:00');

        // O agendador roda a cada minuto: às 09:00:30 o e-mail já sai.
        $this->travelTo('2026-10-14 08:59:30');
        $this->artisan('lembretes:processar')->assertSuccessful();
        Notification::assertNothingSent();

        $this->travelTo('2026-10-14 09:00:30');
        $this->artisan('lembretes:processar')->assertSuccessful();
        Notification::assertSentTo($pet->user, LembreteNotification::class);

        // Não envia duas vezes.
        $this->travelTo('2026-10-14 09:01:30');
        $this->artisan('lembretes:processar');
        Notification::assertSentToTimes($pet->user, LembreteNotification::class, 1);
    }

    public function test_sem_email_quando_o_tutor_desativou_a_notificacao(): void
    {
        Notification::fake();
        $this->travelTo('2026-10-14 08:00:00');
        $pet = Pet::factory()->create();
        $pet->user->update(['notificar_email' => false]);
        $this->criarLembrete($pet, '2026-10-14 09:00');

        $this->travelTo('2026-10-14 09:00:30');
        $this->artisan('lembretes:processar');

        Notification::assertNothingSent();
        $this->assertSame(1, Ocorrencia::count());
    }

    public function test_ca_004_3_concluir_cria_registro_e_mostra_a_proxima_ocorrencia(): void
    {
        $this->travelTo('2026-10-14 08:00:00');
        $pet = Pet::factory()->create();
        $lembrete = $this->criarLembrete($pet, '2026-10-14 09:00', [
            'titulo' => 'Antibiótico', 'recorrencia' => Recorrencia::Horas, 'intervalo_horas' => 8,
        ]);

        $this->travelTo('2026-10-14 09:05:00');
        $this->actingAs($pet->user)->get('/painel')->assertSee('Antibiótico');
        $ocorrencia = Ocorrencia::firstOrFail();

        $this->actingAs($pet->user)->post("/ocorrencias/{$ocorrencia->id}/concluir")->assertRedirect();

        $cuidado = Cuidado::firstOrFail();
        $this->assertSame(TipoCuidado::Medicacao, $cuidado->tipo);
        $this->assertSame($lembrete->id, $cuidado->lembrete_id);
        $this->assertSame('2026-10-14 09:05', $cuidado->realizado_em->format('Y-m-d H:i'));
        $this->assertNotNull($ocorrencia->fresh()->concluida_em);

        $this->assertSame('2026-10-14 17:00', $lembrete->fresh()->proxima_ocorrencia->format('Y-m-d H:i'));
        $this->actingAs($pet->user)->get('/painel')->assertSeeInOrder(['17:00', 'Antibiótico']);
    }

    public function test_concluir_antes_do_horario_avanca_para_a_proxima(): void
    {
        $this->travelTo('2026-10-14 08:50:00');
        $pet = Pet::factory()->create();
        $lembrete = $this->criarLembrete($pet, '2026-10-14 09:00', ['recorrencia' => Recorrencia::Diaria]);

        $this->actingAs($pet->user)->post("/lembretes/{$lembrete->id}/concluir")->assertRedirect();

        $this->assertSame(1, Cuidado::count());
        $this->assertSame('2026-10-15 09:00', $lembrete->fresh()->proxima_ocorrencia->format('Y-m-d H:i'));
    }

    public function test_rn_005_ocorrencia_nao_concluida_fica_vencida_por_ate_7_dias(): void
    {
        $this->travelTo('2026-10-01 08:00:00');
        $pet = Pet::factory()->create();
        $this->criarLembrete($pet, '2026-10-01 09:00', ['titulo' => 'Colírio']);

        $this->travelTo('2026-10-07 10:00:00');
        $this->actingAs($pet->user)->get('/painel')->assertSee('Colírio');

        $this->travelTo('2026-10-08 10:00:00');
        $this->actingAs($pet->user)->get('/painel')->assertDontSee('Colírio');
    }

    public function test_calculo_das_recorrencias_e_do_termino(): void
    {
        $servico = app(LembreteService::class);
        $pet = Pet::factory()->create();

        $mensal = $this->criarLembrete($pet, '2026-01-31 10:00', ['recorrencia' => Recorrencia::Mensal]);
        $fev = $servico->proximaApos($mensal, Carbon::parse('2026-01-31 10:00'));
        $this->assertSame('2026-02-28 10:00', $fev->format('Y-m-d H:i'));
        $this->assertSame('2026-03-31 10:00', $servico->proximaApos($mensal, $fev)->format('Y-m-d H:i'));

        $semanal = $this->criarLembrete($pet, '2026-10-14 10:00', ['recorrencia' => Recorrencia::Semanal]);
        $this->assertSame('2026-10-21 10:00', $servico->proximaApos($semanal, Carbon::parse('2026-10-14 10:00'))->format('Y-m-d H:i'));

        $comFim = $this->criarLembrete($pet, '2026-10-14 10:00', ['recorrencia' => Recorrencia::Diaria, 'termina_em' => '2026-10-15']);
        $this->assertNotNull($servico->proximaApos($comFim, Carbon::parse('2026-10-14 10:00')));
        $this->assertNull($servico->proximaApos($comFim, Carbon::parse('2026-10-15 10:00')));

        $unica = $this->criarLembrete($pet, '2026-10-14 10:00');
        $this->assertNull($servico->proximaApos($unica, Carbon::parse('2026-10-14 10:00')));
    }

    public function test_lembrete_unico_encerra_depois_da_ocorrencia(): void
    {
        $this->travelTo('2026-10-14 08:00:00');
        $pet = Pet::factory()->create();
        $lembrete = $this->criarLembrete($pet, '2026-10-14 09:00');

        $this->travelTo('2026-10-14 09:01:00');
        app(LembreteService::class)->gerarOcorrencias();

        $lembrete->refresh();
        $this->assertFalse($lembrete->ativo);
        $this->assertNull($lembrete->proxima_ocorrencia);
        $this->assertSame(1, Ocorrencia::count());
    }
}
