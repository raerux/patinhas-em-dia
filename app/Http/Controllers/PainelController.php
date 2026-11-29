<?php

namespace App\Http\Controllers;

use App\Enums\TipoCuidado;
use App\Services\LembreteService;
use Illuminate\Http\Request;

/**
 * Painel (DRS, Seção 5.1): pets do tutor, lembretes do dia e vencidos (RF-011)
 * e registro rápido de cuidado (RNF-006).
 */
class PainelController extends Controller
{
    public function __invoke(Request $request, LembreteService $lembretes)
    {
        $user = $request->user();
        $pendencias = $lembretes->pendenciasDoPainel($user);

        return view('painel', [
            'pets' => $user->pets()->get(),
            'vencidas' => $pendencias['vencidas'],
            'hoje' => $pendencias['hoje'],
            'recentes' => $user->cuidados()->with('pet')->orderByDesc('realizado_em')->orderByDesc('cuidados.id')->take(6)->get(),
            'tipos' => TipoCuidado::cases(),
        ]);
    }
}
