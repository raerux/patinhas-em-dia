<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Datas por extenso em português (ex.: "terça-feira, 14 de outubro").
        Carbon::setLocale(config('app.locale'));

        // RNF-004: links gerados sempre em HTTPS no ambiente de produção.
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // RNF-002: no mínimo 8 caracteres, com pelo menos uma letra e um número.
        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        Paginator::defaultView('partials.paginacao');

        // URLs em português: /pets/novo e /pets/{pet}/editar.
        Route::resourceVerbs(['create' => 'novo', 'edit' => 'editar']);

        // RF-003: e-mail de redefinição de senha em português (link válido por 60 minutos, uso único).
        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()]);

            return (new MailMessage)
                ->subject('Redefinição de senha — Patinhas em Dia')
                ->greeting('Olá!')
                ->line('Recebemos um pedido para redefinir a senha da sua conta no Patinhas em Dia.')
                ->action('Redefinir senha', $url)
                ->line('O link vale por 60 minutos e só pode ser usado uma vez.')
                ->line('Se você não pediu a redefinição, ignore este e-mail: sua senha continua a mesma.');
        });
    }
}
