<?php

namespace App\Enums;

enum RoleEnum: int
{
    case ADMIN = 1;
    case EMPLOYEE = 2;

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrador',
            self::EMPLOYEE => 'Empleado',
        };
    }

    public static function all(): array
    {
        return [
            self::ADMIN->value => 'Administrador',
            self::EMPLOYEE->value => 'Empleado',
        ];
    }
}
