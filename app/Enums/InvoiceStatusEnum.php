<?php

namespace App\Enums;

enum InvoiceStatusEnum: string
{
    case CONCEPT = 'concept';
    case SENT = 'sent';
    case PAID = 'paid';
    case EXPIRED = 'expired';
        // case CANCELLED = 'cancelled';
    case WITH_BAILIFF = 'with_bailiff';
    case LAWSUIT = 'lawsuit';
    case CREATED = 'created';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case REVISED = 'revised';
    case WARRANTY = 'warranty';
    case CREDIT = 'credit';
    case PASS_DUE = 'pass_due';
    case WARRANTY_SOLVED = 'warranty_solved';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.invoice.status.' . $this->value);
    }
}
