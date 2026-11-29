<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Uma data/hora gerada por um lembrete (DRS, Seção 1.3).
 */
class Ocorrencia extends Model
{
    protected $table = 'lembrete_ocorrencias';

    protected $fillable = ['lembrete_id', 'previsto_para', 'concluida_em', 'notificada_em', 'cuidado_id'];

    protected function casts(): array
    {
        return [
            'previsto_para' => 'datetime',
            'concluida_em' => 'datetime',
            'notificada_em' => 'datetime',
        ];
    }

    public function lembrete(): BelongsTo
    {
        return $this->belongsTo(Lembrete::class);
    }

    public function cuidado(): BelongsTo
    {
        return $this->belongsTo(Cuidado::class);
    }
}
