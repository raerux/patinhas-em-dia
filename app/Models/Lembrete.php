<?php

namespace App\Models;

use App\Enums\Recorrencia;
use App\Enums\TipoCuidado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lembrete extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_id', 'titulo', 'tipo', 'primeira_ocorrencia', 'recorrencia',
        'intervalo_horas', 'termina_em', 'proxima_ocorrencia', 'ativo',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => TipoCuidado::class,
            'recorrencia' => Recorrencia::class,
            'primeira_ocorrencia' => 'datetime',
            'proxima_ocorrencia' => 'datetime',
            'termina_em' => 'date',
            'intervalo_horas' => 'integer',
            'ativo' => 'boolean',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function ocorrencias(): HasMany
    {
        return $this->hasMany(Ocorrencia::class);
    }

    public function descricaoRecorrencia(): string
    {
        $texto = match ($this->recorrencia) {
            Recorrencia::Horas => 'A cada ' . $this->intervalo_horas . ($this->intervalo_horas === 1 ? ' hora' : ' horas'),
            default => $this->recorrencia->label(),
        };

        if ($this->termina_em && $this->recorrencia !== Recorrencia::Unica) {
            $texto .= ', até ' . $this->termina_em->format('d/m/Y');
        }

        return $texto;
    }
}
