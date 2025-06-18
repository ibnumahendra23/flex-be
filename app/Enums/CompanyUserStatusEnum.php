<?php

namespace App\Enums;

enum CompanyUserStatusEnum: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    /**
     * Get the status label.
     *
     * @return string
     */
    public function label(): string
    {
        return __('module.company.user.status.' . $this->value);
    }
}
