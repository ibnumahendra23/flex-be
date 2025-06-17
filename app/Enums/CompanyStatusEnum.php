<?php

namespace App\Enums;

enum CompanyStatusEnum: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case SUSPENDED = 'suspended';
    case INVITED = 'invited';
    case CANCELLED = 'cancelled';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.company.status.' . $this->value);
    }
}
