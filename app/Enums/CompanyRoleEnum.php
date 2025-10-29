<?php

namespace App\Enums;

enum CompanyRoleEnum: string
{
    case Sales = 'sales';
    case Administrator = 'administrator';
    case Owner = 'owner';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return match ($this) {
            self::Sales => 'Sales',
            self::Administrator => 'Administrator',
            self::Owner => 'Owner',
        };
    }
}
