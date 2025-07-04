<?php

namespace App\Enums;

enum AgreementPaymentMethodEnum: string
{
    case BANK_TRANSFER = 'bank_transfer';
    case CASH = 'cash';
    case BANK_CASH = 'bank_cash';
    
    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.agreement.payment_method.status.' . $this->value);
    }
}
