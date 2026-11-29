<?php

use Illuminate\Support\Facades\Schedule;

// RF-011 / RNF-009: verifica os lembretes a cada minuto.
// Em desenvolvimento, rode "php artisan schedule:work" em um terminal separado.
Schedule::command('lembretes:processar')->everyMinute()->withoutOverlapping();
