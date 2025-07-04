<?php

namespace App\Enums;

enum AgreementPaymentStatusEnum: string
{
    case BY_ORDER = 'by_order';
    case AT_THE_START = 'at_the_start';
    case DURING_WORK = 'during_work';
    case UPON_DELIVERY = 'upon_delivery';
    
    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.agreement.payment.status.' . $this->value);
    }
}
