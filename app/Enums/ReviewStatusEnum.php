<?php

namespace App\Enums;

enum ReviewStatusEnum: string
{
    case SENT = 'sent';
    case REVIEWED = 'reviewed';
    case EXPIRED = 'expired';
    
    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.lead.review.status.' . $this->value);
    }
}
