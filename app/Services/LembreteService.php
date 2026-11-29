<?php

namespace App\Services;

use App\Enums\Recorrencia;
use App\Models\Cuidado;
use App\Models\Lembrete;
use App\Models\Ocorrencia;
use App\Models\User;
use App\Notifications\LembreteNotification;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Regras dos lembretes: geração das ocorrências (RF-011), conclusão (RF-012, RN-005)
 * e envio das notificações por e-mail (RNF-009).
 */
class LembreteService
{
    /** RN-005: ocorrências não concluídas aparecem como vencidas por até 7 dias. */
    public const DIAS_VENCIDAS = 7;

    /** E-mails de ocorrências muito antigas não são enviados (ex.: agendador parado). */
    public const MINUTOS_TOLERANCIA_EMAIL = 30;

    /** Calcula a ocorrência seguinte a $data, ou null quando o lembrete termina. */
    public function proximaApos(Lembrete $lembrete, CarbonInterface $data): ?Carbon
    {
        $data = Carbon::instance($data);

        $proxima = match ($lembrete->recorrencia) {
            Recorrencia::Unica => null,
            Recorrencia::Horas => $data->copy()->addHours(max(1, (int) $lembrete->intervalo_horas)),
            Recorrencia::Diaria => $data->copy()->addDay(),
            Recorrencia::Semanal => $data->copy()->addWeek(),
            Recorrencia::Mensal => $this->proximoMes($lembrete, $data),
        };

        if ($proxima && $lembrete->termina_em && $proxima->gt($lembrete->termina_em->copy()->endOfDay())) {
            return null;
        }

        return $proxima;
    }

    /** Mensal: conta os meses a partir da primeira ocorrência para não "escorregar" o dia (31 → 28 → 28...). */
    private function proximoMes(Lembrete $lembrete, Carbon $data): Carbon
    {
        $base = $lembrete->primeira_ocorrencia->copy();
        $meses = max(1, (int) $base->diffInMonths($data));
        $candidata = $base->copy()->addMonthsNoOverflow($meses);
        while ($candidata->lte($data)) {
            $meses++;
            $candidata = $base->copy()->addMonthsNoOverflow($meses);
        }

        return $candidata;
    }

    /**
     * Gera as ocorrências cujo horário já chegou e avança o ponteiro "próxima ocorrência".
     * Roda pelo agendador (a cada minuto) e também ao abrir o painel.
     *
     * @return Collection<int, Ocorrencia> ocorrências criadas nesta execução
     */
    public function gerarOcorrencias(?User $user = null, ?CarbonInterface $agora = null): Collection
    {
        $agora = Carbon::instance($agora ?? now());
        $limite = $agora->copy()->subDays(self::DIAS_VENCIDAS);
        $criadas = collect();

        $lembretes = Lembrete::query()
            ->where('ativo', true)
            ->whereNotNull('proxima_ocorrencia')
            ->where('proxima_ocorrencia', '<=', $agora)
            ->when($user, fn ($q) => $q->whereHas('pet', fn ($p) => $p->where('user_id', $user->id)))
            ->get();

        foreach ($lembretes as $lembrete) {
            DB::transaction(function () use ($lembrete, $agora, $limite, $criadas) {
                $proxima = $lembrete->proxima_ocorrencia->copy();
                $guarda = 0;

                while ($proxima && $proxima->lte($agora) && $guarda++ < 20000) {
                    if ($proxima->gte($limite)) {
                        $ocorrencia = Ocorrencia::firstOrCreate([
                            'lembrete_id' => $lembrete->id,
                            'previsto_para' => $proxima,
                        ]);
                        if ($ocorrencia->wasRecentlyCreated) {
                            $criadas->push($ocorrencia);
                        }
                    }
                    $proxima = $this->proximaApos($lembrete, $proxima);
                }

                $lembrete->forceFill([
                    'proxima_ocorrencia' => $proxima,
                    'ativo' => $proxima !== null,
                ])->save();
            });
        }

        return $criadas;
    }

    /** Envia o e-mail de cada ocorrência ainda não notificada (RF-011, RNF-009). */
    public function notificarPendentes(?CarbonInterface $agora = null): int
    {
        $agora = Carbon::instance($agora ?? now());
        $enviados = 0;

        $pendentes = Ocorrencia::with('lembrete.pet.user')
            ->whereNull('notificada_em')
            ->whereNull('concluida_em')
            ->where('previsto_para', '<=', $agora)
            ->orderBy('id')
            ->get();

        foreach ($pendentes as $ocorrencia) {
            $user = $ocorrencia->lembrete->pet->user;
            $recente = $ocorrencia->previsto_para->gte($agora->copy()->subMinutes(self::MINUTOS_TOLERANCIA_EMAIL));

            if ($user->notificar_email && $recente) {
                $user->notify(new LembreteNotification($ocorrencia));
                $enviados++;
            }

            $ocorrencia->forceFill(['notificada_em' => $agora])->save();
        }

        return $enviados;
    }

    /** RF-012 / RN-005: concluir uma ocorrência cria o registro de cuidado correspondente. */
    public function concluir(Ocorrencia $ocorrencia, ?CarbonInterface $agora = null): Cuidado
    {
        $agora = Carbon::instance($agora ?? now());

        return DB::transaction(function () use ($ocorrencia, $agora) {
            if ($ocorrencia->concluida_em && $ocorrencia->cuidado) {
                return $ocorrencia->cuidado;
            }

            $lembrete = $ocorrencia->lembrete;
            $cuidado = Cuidado::create([
                'pet_id' => $lembrete->pet_id,
                'lembrete_id' => $lembrete->id,
                'tipo' => $lembrete->tipo,
                'realizado_em' => $agora,
                'observacao' => 'Registrado pelo lembrete "' . $lembrete->titulo . '" (previsto para '
                    . $ocorrencia->previsto_para->format('d/m/Y H:i') . ').',
            ]);

            $ocorrencia->forceFill([
                'concluida_em' => $agora,
                'notificada_em' => $ocorrencia->notificada_em ?? $agora,
                'cuidado_id' => $cuidado->id,
            ])->save();

            return $cuidado;
        });
    }

    /** Concluir antes do horário uma ocorrência prevista para hoje (ex.: remédio dado 10 min antes). */
    public function concluirProxima(Lembrete $lembrete, ?CarbonInterface $agora = null): ?Cuidado
    {
        $agora = Carbon::instance($agora ?? now());

        if (! $lembrete->ativo || ! $lembrete->proxima_ocorrencia) {
            return null;
        }

        return DB::transaction(function () use ($lembrete, $agora) {
            $prevista = $lembrete->proxima_ocorrencia->copy();
            $ocorrencia = Ocorrencia::firstOrCreate([
                'lembrete_id' => $lembrete->id,
                'previsto_para' => $prevista,
            ]);

            $proxima = $this->proximaApos($lembrete, $prevista);
            $lembrete->forceFill(['proxima_ocorrencia' => $proxima, 'ativo' => $proxima !== null])->save();

            return $this->concluir($ocorrencia->setRelation('lembrete', $lembrete), $agora);
        });
    }

    /**
     * Dados do painel: ocorrências vencidas não concluídas e lembretes que ainda vencem hoje.
     *
     * @return array{vencidas: Collection, hoje: Collection}
     */
    public function pendenciasDoPainel(User $user, ?CarbonInterface $agora = null): array
    {
        $agora = Carbon::instance($agora ?? now());
        $this->gerarOcorrencias($user, $agora);

        $vencidas = Ocorrencia::with('lembrete.pet')
            ->whereNull('concluida_em')
            ->whereBetween('previsto_para', [$agora->copy()->subDays(self::DIAS_VENCIDAS), $agora])
            ->whereHas('lembrete.pet', fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('previsto_para')
            ->get();

        $hoje = Lembrete::with('pet')
            ->where('ativo', true)
            ->whereBetween('proxima_ocorrencia', [$agora, $agora->copy()->endOfDay()])
            ->whereHas('pet', fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('proxima_ocorrencia')
            ->get();

        return ['vencidas' => $vencidas, 'hoje' => $hoje];
    }
}
