<?php

namespace App\Enums;

/**
 * Recorrência de um lembrete (RF-010).
 */
enum Recorrencia: string
{
    case Unica = 'unica';
    case Horas = 'horas';
    case Diaria = 'diaria';
    case Semanal = 'semanal';
    case Mensal = 'mensal';

    public function label(): string
    {
        return match ($this) {
            self::Unica => 'Uma vez',
            self::Horas => 'A cada N horas',
            self::Diaria => 'Todo dia',
            self::Semanal => 'Toda semana',
            self::Mensal => 'Todo mês',
        };
    }

    public static function valores(): array
    {
        return array_column(self::cases(), 'value');
    }
}
