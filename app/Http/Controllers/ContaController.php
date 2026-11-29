<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Minha conta: dados, preferência de e-mail, senha e exclusão (RF-013, RN-010).
 */
class ContaController extends Controller
{
    public function edit(Request $request)
    {
        return view('conta.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $dados = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], ['email.unique' => 'E-mail já cadastrado.']);

        $user->update($dados + ['notificar_email' => $request->boolean('notificar_email')]);

        return back()->with('status', 'Dados da conta atualizados.');
    }

    public function senha(Request $request)
    {
        $dados = $request->validateWithBag('senha', [
            'senha_atual' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update(['password' => $dados['password']]);

        return back()->with('status', 'Senha alterada.');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('exclusao', [
            'senha_exclusao' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Exclui pet a pet para apagar também as fotos; registros e lembretes saem em cascata.
        $user->pets()->get()->each->delete();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Sua conta e todos os dados foram excluídos.');
    }
}
