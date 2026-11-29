<?php

namespace App\Notifications;

use App\Models\Ocorrencia;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * E-mail enviado no horário de cada ocorrência de lembrete (RF-011).
 * Dados enviados: nome do tutor, nome do pet, título e horário (DRS, Seção 5.2).
 */
class LembreteNotification extends Notification
{
    use Queueable;

    public function __construct(public Ocorrencia $ocorrencia)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $lembrete = $this->ocorrencia->lembrete;
        $pet = $lembrete->pet;

        return (new MailMessage)
            ->subject("Lembrete: {$lembrete->titulo} ({$pet->nome})")
            ->greeting('Olá, ' . $notifiable->primeiroNome() . '!')
            ->line("Está na hora de **{$lembrete->titulo}** para {$pet->nome}.")
            ->line('Tipo: ' . $lembrete->tipo->label() . '. Previsto para '
                . $this->ocorrencia->previsto_para->format('d/m/Y \à\s H:i') . '.')
            ->action('Abrir o painel', route('painel'))
            ->line('Para não receber mais estes e-mails, desative as notificações em Minha conta.');
    }
}
