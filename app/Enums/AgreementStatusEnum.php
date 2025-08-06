<?php

namespace App\Enums;

enum AgreementStatusEnum: string
{
    case CONCEPT = 'concept';
    case SENT = 'sent';
    // case REVISION = 'revision';
    case SIGNED = 'signed';
    case REFUSED = 'refused';
    case EXPIRED = 'expired';
    // case COMPLETED = 'completed';
    // case CANCELLED = 'cancelled';
    case CREATED = 'created';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case REVISED = 'revised';
    
    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.agreement.status.' . $this->value);
    }
}
