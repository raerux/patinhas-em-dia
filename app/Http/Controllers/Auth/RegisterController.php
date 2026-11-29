<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * RF-001: cadastro de conta de tutor, com aceite do termo de uso e da política de privacidade.
 */
class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.cadastro');
    }

    public function store(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $dados = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults(), 'confirmed'],
            'termos' => ['accepted'],
        ], [
            // CA-001.2
            'email.unique' => 'E-mail já cadastrado.',
        ]);

        $user = User::create([
            'name' => $dados['name'],
            'email' => $dados['email'],
            'password' => $dados['password'],
            'notificar_email' => true,
            'termos_aceitos_em' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('painel')
            ->with('status', 'Conta criada. Cadastre seu primeiro pet para começar.');
    }
}
