<?php

namespace App\Enums;

enum FaqCategoryEnum: string
{
    case QUOTE = 'quote';
    case BILLING = 'billing';
    case PROJECT = 'project';
    case GENERAL = 'general';
    
    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.admin.faq.category.' . $this->value);
    }
}
