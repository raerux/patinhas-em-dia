<?php

namespace App\Models;

use App\Enums\TipoCuidado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cuidado extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_id', 'lembrete_id', 'tipo', 'realizado_em',
        'observacao', 'peso_kg', 'medicamento', 'dose',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => TipoCuidado::class,
            'realizado_em' => 'datetime',
            'peso_kg' => 'decimal:2',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function lembrete(): BelongsTo
    {
        return $this->belongsTo(Lembrete::class);
    }

    /** Texto curto com os campos específicos do tipo. */
    public function detalhe(): ?string
    {
        return match ($this->tipo) {
            TipoCuidado::Peso => $this->peso_kg !== null
                ? number_format((float) $this->peso_kg, 2, ',', '.') . ' kg' : null,
            TipoCuidado::Medicacao => trim(($this->medicamento ?? '') . ($this->dose ? ' — ' . $this->dose : '')) ?: null,
            default => null,
        };
    }

    /** RF-007: indica se o registro foi alterado depois de criado. */
    public function foiAlterado(): bool
    {
        return $this->updated_at && $this->created_at
            && $this->updated_at->gt($this->created_at->copy()->addSecond());
    }
}
