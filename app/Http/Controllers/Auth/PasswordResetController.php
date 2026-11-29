<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as RegraSenha;

/**
 * RF-003: redefinição de senha por link enviado ao e-mail (válido por 60 minutos, uso único).
 */
class PasswordResetController extends Controller
{
    public function create()
    {
        return view('auth.esqueci-senha');
    }

    public function store(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $request->validate(['email' => ['required', 'email']]);

        Password::sendResetLink($request->only('email'));

        // Mesma resposta para e-mails cadastrados ou não, para não revelar quem tem conta.
        return back()->with('status',
            'Se este e-mail estiver cadastrado, você vai receber um link para criar uma nova senha. O link vale por 60 minutos.');
    }

    public function edit(Request $request, string $token)
    {
        return view('auth.redefinir-senha', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', RegraSenha::defaults(), 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Senha redefinida. Entre com a nova senha.');
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }
}
