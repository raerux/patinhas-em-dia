<?php

namespace App\Console\Commands;

use App\Services\LembreteService;
use Illuminate\Console\Command;

/**
 * Executado a cada minuto pelo agendador (routes/console.php).
 * Gera as ocorrências que venceram e envia os e-mails (RNF-009: atraso máximo de 5 minutos).
 */
class ProcessarLembretes extends Command
{
    protected $signature = 'lembretes:processar';

    protected $description = 'Gera as ocorrências de lembretes vencidas e envia as notificações por e-mail';

    public function handle(LembreteService $servico): int
    {
        $criadas = $servico->gerarOcorrencias();
        $enviados = $servico->notificarPendentes();

        $this->info("Ocorrências geradas: {$criadas->count()}. E-mails enviados: {$enviados}.");

        return self::SUCCESS;
    }
}
