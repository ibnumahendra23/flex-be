<?php

namespace App\Enums;

enum FaqStatusEnum: string
{
    case PUBLISHED = 'published';
    case CONCEPT = 'concept';
    
    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.admin.faq.status.' . $this->value);
    }
}
