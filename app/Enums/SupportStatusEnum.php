<?php

namespace App\Enums;

enum SupportStatusEnum: string
{
    case OPEN = 'open';
    case CLOSED = 'closed';
    case IN_TREATMENT = 'in_treatment';
    case WAITING_CUSTOMER = 'waiting_customer';
    case DISSOLVED = 'dissolved';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.support.status.' . $this->value);
    }
}
