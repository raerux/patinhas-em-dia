<?php

namespace App\Http\Controllers;

use App\Enums\Recorrencia;
use App\Enums\TipoCuidado;
use App\Http\Requests\LembreteRequest;
use App\Models\Lembrete;
use App\Models\Ocorrencia;
use App\Services\LembreteService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

/**
 * RF-010 (programar), RF-011 (exibir pendências) e RF-012 (concluir ocorrências).
 */
class LembreteController extends Controller
{
    public function __construct(private LembreteService $servico)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $pendencias = $this->servico->pendenciasDoPainel($user);

        $lembretes = $user->lembretes()->with('pet')
            ->orderByDesc('ativo')
            ->orderBy('proxima_ocorrencia')
            ->orderBy('titulo')
            ->get();

        return view('lembretes.index', [
            'vencidas' => $pendencias['vencidas'],
            'hoje' => $pendencias['hoje'],
            'ativos' => $lembretes->where('ativo', true),
            'encerrados' => $lembretes->where('ativo', false),
        ]);
    }

    public function create(Request $request)
    {
        $pets = $request->user()->pets()->get();
        if ($pets->isEmpty()) {
            return redirect()->route('pets.create')->with('status', 'Cadastre um pet antes de criar lembretes.');
        }

        return view('lembretes.form', [
            'lembrete' => new Lembrete([
                'pet_id' => $request->integer('pet') ?: $pets->first()->id,
                'tipo' => TipoCuidado::Medicacao,
                'recorrencia' => Recorrencia::Unica,
                'primeira_ocorrencia' => now()->addHour()->startOfHour(),
            ]),
            'pets' => $pets,
        ]);
    }

    public function store(LembreteRequest $request)
    {
        $dados = $request->dadosDoLembrete();
        $lembrete = Lembrete::create($dados + [
            'proxima_ocorrencia' => $dados['primeira_ocorrencia'],
            'ativo' => true,
        ]);

        return redirect()->route('lembretes.index')->with('status',
            'Lembrete criado. Primeiro aviso em ' . $lembrete->proxima_ocorrencia->format('d/m/Y \à\s H:i') . '.');
    }

    public function edit(Request $request, Lembrete $lembrete)
    {
        Gate::authorize('gerenciar', $lembrete);

        return view('lembretes.form', ['lembrete' => $lembrete, 'pets' => $request->user()->pets()->get()]);
    }

    public function update(LembreteRequest $request, Lembrete $lembrete)
    {
        Gate::authorize('gerenciar', $lembrete);

        $dados = $request->dadosDoLembrete();
        $novaPrimeira = Carbon::parse($dados['primeira_ocorrencia']);

        if ($novaPrimeira->format('Y-m-d H:i') !== $lembrete->primeira_ocorrencia->format('Y-m-d H:i')) {
            // Nova programação: recomeça a partir da nova primeira ocorrência.
            $dados['proxima_ocorrencia'] = $novaPrimeira;
            $dados['ativo'] = true;
        }

        $lembrete->fill($dados);

        // Se o novo término já passou da próxima ocorrência, o lembrete se encerra.
        if ($lembrete->proxima_ocorrencia && $lembrete->termina_em
            && $lembrete->proxima_ocorrencia->gt($lembrete->termina_em->copy()->endOfDay())) {
            $lembrete->proxima_ocorrencia = null;
            $lembrete->ativo = false;
        }

        $lembrete->save();

        return redirect()->route('lembretes.index')->with('status', 'Lembrete atualizado.');
    }

    public function destroy(Lembrete $lembrete)
    {
        Gate::authorize('gerenciar', $lembrete);
        $lembrete->delete();

        return redirect()->route('lembretes.index')->with('status', 'Lembrete excluído.');
    }

    public function concluirOcorrencia(Request $request, Ocorrencia $ocorrencia)
    {
        Gate::authorize('gerenciar', $ocorrencia);
        $cuidado = $this->servico->concluir($ocorrencia);

        return back()->with('status', "Feito: {$ocorrencia->lembrete->titulo}. Registro adicionado ao histórico de {$cuidado->pet->nome}.");
    }

    public function concluirProxima(Request $request, Lembrete $lembrete)
    {
        Gate::authorize('gerenciar', $lembrete);
        $cuidado = $this->servico->concluirProxima($lembrete);

        if (! $cuidado) {
            return back()->withErrors(['lembrete' => 'Este lembrete já foi encerrado.']);
        }

        return back()->with('status', "Feito: {$lembrete->titulo}. Registro adicionado ao histórico de {$cuidado->pet->nome}.");
    }
}
