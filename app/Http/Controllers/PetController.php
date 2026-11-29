<?php

namespace App\Http\Controllers;

use App\Http\Requests\PetRequest;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/**
 * RF-004 e RF-005: cadastro e gerenciamento dos pets do tutor.
 */
class PetController extends Controller
{
    public function index(Request $request)
    {
        return view('pets.index', ['pets' => $request->user()->pets()->withCount('cuidados')->get()]);
    }

    public function create()
    {
        return view('pets.form', ['pet' => new Pet()]);
    }

    public function store(PetRequest $request)
    {
        $dados = $request->safe()->except(['foto', 'remover_foto']);
        if ($request->hasFile('foto')) {
            $dados['foto_path'] = $request->file('foto')->store('pets', 'public');
        }

        $pet = $request->user()->pets()->create($dados);

        return redirect()->route('pets.show', $pet)->with('status', "{$pet->nome} foi cadastrado.");
    }

    public function show(Pet $pet)
    {
        Gate::authorize('gerenciar', $pet);

        return view('pets.show', [
            'pet' => $pet,
            'recentes' => $pet->cuidados()->orderByDesc('realizado_em')->orderByDesc('id')->take(5)->get(),
            'lembretes' => $pet->lembretes()->where('ativo', true)->orderBy('proxima_ocorrencia')->get(),
        ]);
    }

    public function edit(Pet $pet)
    {
        Gate::authorize('gerenciar', $pet);

        return view('pets.form', ['pet' => $pet]);
    }

    public function update(PetRequest $request, Pet $pet)
    {
        Gate::authorize('gerenciar', $pet);

        $dados = $request->safe()->except(['foto', 'remover_foto']);

        if ($request->hasFile('foto') || $request->boolean('remover_foto')) {
            if ($pet->foto_path) {
                Storage::disk('public')->delete($pet->foto_path);
            }
            $dados['foto_path'] = $request->hasFile('foto') ? $request->file('foto')->store('pets', 'public') : null;
        }

        $pet->update($dados);

        return redirect()->route('pets.show', $pet)->with('status', 'Dados atualizados.');
    }

    public function destroy(Request $request, Pet $pet)
    {
        Gate::authorize('gerenciar', $pet);

        // RF-005: exclusão exige confirmação explícita do tutor.
        $request->validate(['confirmar' => ['accepted']], [
            'confirmar.accepted' => 'Marque a caixa de confirmação para excluir o pet.',
        ]);

        $nome = $pet->nome;
        $pet->delete();

        return redirect()->route('pets.index')
            ->with('status', "{$nome} foi excluído, junto com os registros e lembretes.");
    }
}
