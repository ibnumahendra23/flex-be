<?php

namespace App\Enums;

enum CostStatusEnum: string
{
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case PROCESSED = 'processed';
    case CONCEPT = 'concept';
    case INCORPORATED = 'incorporated';
    case INTREATMENT = 'intreatment';
    case DRAFT = 'draft';
    
    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.agreement.payment_method.status.' . $this->value);
    }
}
