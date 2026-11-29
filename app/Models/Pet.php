<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Pet extends Model
{
    use HasFactory;

    public const ESPECIES = ['Cão', 'Gato', 'Ave', 'Roedor', 'Réptil', 'Peixe', 'Outro'];

    public const SEXOS = ['macho' => 'Macho', 'femea' => 'Fêmea'];

    protected $fillable = [
        'nome', 'especie', 'raca', 'sexo', 'data_nascimento',
        'idade_aproximada', 'peso_kg', 'foto_path', 'observacoes',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'peso_kg' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        // RN-006: ao excluir o pet, a foto também é removida
        // (registros e lembretes saem por cascata no banco).
        static::deleting(function (Pet $pet) {
            if ($pet->foto_path) {
                Storage::disk('public')->delete($pet->foto_path);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cuidados(): HasMany
    {
        return $this->hasMany(Cuidado::class);
    }

    public function lembretes(): HasMany
    {
        return $this->hasMany(Lembrete::class);
    }

    public function fotoUrl(): ?string
    {
        return $this->foto_path ? Storage::disk('public')->url($this->foto_path) : null;
    }

    public function inicial(): string
    {
        return mb_strtoupper(mb_substr($this->nome, 0, 1));
    }

    public function sexoTexto(): ?string
    {
        return self::SEXOS[$this->sexo] ?? null;
    }

    public function idadeTexto(): ?string
    {
        if ($this->data_nascimento) {
            $diff = $this->data_nascimento->diff(now());
            if ($diff->y > 0) {
                return $diff->y . ($diff->y === 1 ? ' ano' : ' anos')
                    . ($diff->m > 0 ? ' e ' . $diff->m . ($diff->m === 1 ? ' mês' : ' meses') : '');
            }

            return max($diff->m, 0) . ($diff->m === 1 ? ' mês' : ' meses');
        }

        return $this->idade_aproximada ? $this->idade_aproximada . ' (aprox.)' : null;
    }

    public function pesoTexto(): ?string
    {
        return $this->peso_kg !== null ? number_format((float) $this->peso_kg, 2, ',', '.') . ' kg' : null;
    }
}
