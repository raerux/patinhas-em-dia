<?php

namespace App\Http\Controllers;

use App\Enums\TipoCuidado;
use App\Http\Requests\CuidadoRequest;
use App\Models\Cuidado;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * RF-006 e RF-007: registrar, editar e excluir cuidados.
 */
class CuidadoController extends Controller
{
    public function create(Request $request)
    {
        $pets = $request->user()->pets()->get();
        if ($pets->isEmpty()) {
            return redirect()->route('pets.create')->with('status', 'Cadastre um pet antes de registrar cuidados.');
        }

        return view('cuidados.form', [
            'cuidado' => new Cuidado([
                'pet_id' => $request->integer('pet') ?: $pets->first()->id,
                'tipo' => TipoCuidado::tryFrom((string) $request->query('tipo')),
                'realizado_em' => now(),
            ]),
            'pets' => $pets,
        ]);
    }

    public function store(CuidadoRequest $request)
    {
        $cuidado = Cuidado::create($request->dadosDoCuidado());
        $mensagem = "Cuidado registrado: {$cuidado->tipo->label()} de {$cuidado->pet->nome}.";

        if ($request->input('origem') === 'painel') {
            return redirect()->route('painel')->with('status', $mensagem);
        }

        return redirect()->route('pets.historico', $cuidado->pet_id)->with('status', $mensagem);
    }

    public function edit(Request $request, Cuidado $cuidado)
    {
        Gate::authorize('gerenciar', $cuidado);

        return view('cuidados.form', ['cuidado' => $cuidado, 'pets' => $request->user()->pets()->get()]);
    }

    public function update(CuidadoRequest $request, Cuidado $cuidado)
    {
        Gate::authorize('gerenciar', $cuidado);

        $cuidado->update($request->dadosDoCuidado());

        return redirect()->route('pets.historico', $cuidado->pet_id)->with('status', 'Registro atualizado.');
    }

    public function destroy(Cuidado $cuidado)
    {
        Gate::authorize('gerenciar', $cuidado);

        $petId = $cuidado->pet_id;
        $cuidado->delete();

        return redirect()->route('pets.historico', $petId)->with('status', 'Registro excluído.');
    }
}
