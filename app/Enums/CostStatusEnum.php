<?php

namespace App\Enums;

enum CostStatusEnum: string
{
    case CONCEPT = 'concept';
    case INTREATMENT = 'intreatment';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case INCORPORATED = 'incorporated';
    
    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.agreement.payment_method.status.' . $this->value);
    }
}
