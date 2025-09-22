<?php

namespace App\Enums;

enum QuoteStatusEnum: string
{
    case DRAFT = 'draft';
    case SENT = 'sent';
    case VIEWED = 'viewed';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case REVISED = 'revised';
    case EXPIRED = 'expired';
    case CONVERTED = 'converted';
    case CONCEPT = 'concept';
    case UPDATED = 'updated';
    case CREATED = 'created';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.quote.status.' . $this->value);
    }
}
