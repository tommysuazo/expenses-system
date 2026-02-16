<?php

namespace App\Enums;

enum ExpenseCategoryEnum: int
{
    case FOOD = 1;
    case TRANSPORT = 2;
    case LODGING = 3;
    case OTHER = 4;

    public function label(): string
    {
        return match ($this) {
            self::FOOD => 'Alimentación',
            self::TRANSPORT => 'Transporte',
            self::LODGING => 'Alojamiento',
            self::OTHER => 'Otros',
        };
    }

    public static function all(): array
    {
        return [
            self::FOOD->value => 'Alimentación',
            self::TRANSPORT->value => 'Transporte',
            self::LODGING->value => 'Alojamiento',
            self::OTHER->value => 'Otros',
        ];
    }
}
