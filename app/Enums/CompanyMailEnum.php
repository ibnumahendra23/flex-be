<?php

namespace App\Enums;

enum CompanyMailEnum: string
{
    case QUOTATION = 'quotation';
    case INVOICE = 'invoice';
    case AGREEMENT = 'agreement';
    case APPOINTMENT = 'appointment';
    case REVIEW = 'review';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.company.mail.' . $this->value);
    }
}
