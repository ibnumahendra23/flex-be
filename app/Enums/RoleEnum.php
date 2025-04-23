<?php

namespace App\Enums;

enum RoleEnum: string
{
    case Company = 'Company';
    case Employee = 'Employee';
    case Customer = 'Customer';
    case Admin = 'Admin';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return match ($this) {
            self::Company => 'Company',
            self::Employee => 'Employee',
            self::Customer => 'Customer',
            self::Admin => 'Admin',
        };
    }
}
