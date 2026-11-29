<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * RF-002: login e logout.
 * RNF-005: após 5 tentativas seguidas sem sucesso para o mesmo e-mail, bloqueia por 15 minutos.
 */
class LoginController extends Controller
{
    public const MAX_TENTATIVAS = 5;

    public const BLOQUEIO_SEGUNDOS = 15 * 60;

    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $chave = 'login:' . $credenciais['email'];

        if (RateLimiter::tooManyAttempts($chave, self::MAX_TENTATIVAS)) {
            $minutos = (int) ceil(RateLimiter::availableIn($chave) / 60);
            throw ValidationException::withMessages([
                'login' => "Muitas tentativas sem sucesso. Tente novamente em {$minutos} "
                    . ($minutos === 1 ? 'minuto.' : 'minutos.'),
            ]);
        }

        if (! Auth::attempt($credenciais, $request->boolean('lembrar'))) {
            RateLimiter::hit($chave, self::BLOQUEIO_SEGUNDOS);

            // Mensagem genérica: não indica se o erro está no e-mail ou na senha (RF-002, CA-001.3).
            throw ValidationException::withMessages(['login' => 'E-mail ou senha inválidos.']);
        }

        RateLimiter::clear($chave);
        $request->session()->regenerate();

        return redirect()->intended(route('painel'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Você saiu da sua conta.');
    }
}
