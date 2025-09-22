<?php

namespace App\Enums;

enum SupportCategoryEnum: string
{
    case TECHNICAL = 'technical';
    case BILLING = 'billing';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.support.category.' . $this->value);
    }
}
