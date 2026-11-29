<?php

namespace App\Enums;

/**
 * Tipos de cuidado (DRS, Seção 1.3).
 */
enum TipoCuidado: string
{
    case Alimentacao = 'alimentacao';
    case Medicacao = 'medicacao';
    case Passeio = 'passeio';
    case Higiene = 'higiene';
    case Peso = 'peso';
    case Vacina = 'vacina';
    case Vermifugo = 'vermifugo';
    case Consulta = 'consulta';
    case Observacao = 'observacao';

    public function label(): string
    {
        return match ($this) {
            self::Alimentacao => 'Alimentação',
            self::Medicacao => 'Medicação',
            self::Passeio => 'Passeio',
            self::Higiene => 'Higiene',
            self::Peso => 'Peso',
            self::Vacina => 'Vacina',
            self::Vermifugo => 'Vermífugo',
            self::Consulta => 'Consulta veterinária',
            self::Observacao => 'Observação de saúde',
        };
    }

    /** Tipos que entram no resumo para consulta veterinária (RF-009). */
    public static function doResumo(): array
    {
        return [self::Medicacao, self::Vacina, self::Vermifugo, self::Peso, self::Observacao];
    }

    public static function valores(): array
    {
        return array_column(self::cases(), 'value');
    }
}
