<?php

namespace App\Enums;

enum RoleEnum: string
{
    case Company = 'company';
    case Employee = 'employee';
    case Customer = 'customer';
    case Admin = 'admin';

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
