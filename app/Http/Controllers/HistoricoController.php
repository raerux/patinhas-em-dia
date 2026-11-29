<?php

namespace App\Http\Controllers;

use App\Enums\TipoCuidado;
use App\Models\Pet;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * RF-008: histórico com filtros por período e tipo.
 * RF-009: resumo em PDF para a consulta veterinária.
 */
class HistoricoController extends Controller
{
    public function index(Request $request, Pet $pet)
    {
        Gate::authorize('gerenciar', $pet);

        $filtros = $request->validate([
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date', 'after_or_equal:de'],
            'tipos' => ['nullable', 'array'],
            'tipos.*' => [Rule::enum(TipoCuidado::class)],
        ], ['ate.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.']);

        $registros = $pet->cuidados()
            ->when($filtros['de'] ?? null, fn ($q, $de) => $q->where('realizado_em', '>=', Carbon::parse($de)->startOfDay()))
            ->when($filtros['ate'] ?? null, fn ($q, $ate) => $q->where('realizado_em', '<=', Carbon::parse($ate)->endOfDay()))
            ->when($filtros['tipos'] ?? null, fn ($q, $tipos) => $q->whereIn('tipo', $tipos))
            ->orderByDesc('realizado_em')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('historico.index', [
            'pet' => $pet,
            'registros' => $registros,
            'filtros' => $filtros,
            'tipos' => TipoCuidado::cases(),
            'filtrado' => filled($filtros['de'] ?? null) || filled($filtros['ate'] ?? null) || filled($filtros['tipos'] ?? null),
        ]);
    }

    public function resumo(Request $request, Pet $pet)
    {
        Gate::authorize('gerenciar', $pet);

        $dados = $request->validate([
            'de' => ['required', 'date'],
            'ate' => ['required', 'date', 'after_or_equal:de'],
        ], ['ate.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.']);

        $de = Carbon::parse($dados['de'])->startOfDay();
        $ate = Carbon::parse($dados['ate'])->endOfDay();
        $tipos = TipoCuidado::doResumo();

        $registros = $pet->cuidados()
            ->whereBetween('realizado_em', [$de, $ate])
            ->whereIn('tipo', array_map(fn ($t) => $t->value, $tipos))
            ->orderBy('realizado_em')
            ->get()
            ->groupBy(fn ($c) => $c->tipo->value);

        $pdf = Pdf::loadView('historico.resumo-pdf', [
            'pet' => $pet,
            'tutor' => $request->user(),
            'de' => $de,
            'ate' => $ate,
            'tipos' => $tipos,
            'registros' => $registros,
            'geradoEm' => now(),
        ])->setPaper('a4');

        $arquivo = 'resumo-' . Str::slug($pet->nome) . '-' . $de->format('Y-m-d') . '-a-' . $ate->format('Y-m-d') . '.pdf';

        return $pdf->download($arquivo);
    }
}
